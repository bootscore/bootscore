<?php

/**
 * WooCommerce AJAX login
 *
 * Loads the login form or account menu into the account drawer and logs in without page reload.
 *
 * @package Bootscore
 * @version 7.0.0
 */


// Exit if accessed directly
defined('ABSPATH') || exit;


/**
 * Account form or menu for the account drawer
 */
add_action('wp_ajax_bootscore_load_account', 'bootscore_load_account');
add_action('wp_ajax_nopriv_bootscore_load_account', 'bootscore_load_account');
function bootscore_load_account() {
  $response = [];
  $response['menu_html'] = bootscore_wc_account_drawer_content();
  // Check if the user is logged in
  if (is_user_logged_in()) {
    $response['isLoggedIn'] = true;
  } else {
    $response['isLoggedIn'] = false;
  }

  wp_send_json_success($response);
}

/**
 * Client IP address for the AJAX login rate limit
 *
 * Uses REMOTE_ADDR only. Headers like Client-IP or X-Forwarded-For are set by the client
 * and can be spoofed to bypass the rate limit.
 *
 * Sites behind a reverse proxy or CDN can return the real client IP with the filter, e.g.
 * add_filter('bootscore/wc_ajax_login/user_ip', fn() => $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '');
 * Only do this if the proxy overwrites that header, otherwise it can be spoofed again.
 *
 * @return string The IP address of the client, or an empty string if it cannot be determined.
 */
function bootscore_get_user_ip() {
  $remote_addr = isset($_SERVER['REMOTE_ADDR']) ? wp_unslash($_SERVER['REMOTE_ADDR']) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- validated below
  $user_ip     = apply_filters('bootscore/wc_ajax_login/user_ip', $remote_addr);

  return (string) filter_var($user_ip, FILTER_VALIDATE_IP);
}


/**
 * Transient keys for the AJAX login rate limit
 *
 * Failed attempts are counted per IP and per username. The username key also slows down
 * attacks that use many IPs against one account.
 *
 * @param string $username Entered username or email.
 * @return string[]
 */
function bootscore_ajax_login_rate_limit_keys($username) {
  $keys = ['bootscore_login_ip_' . md5(bootscore_get_user_ip())];

  if ($username !== '') {
    $keys[] = 'bootscore_login_user_' . md5(strtolower($username));
  }

  return $keys;
}


/**
 * Handles AJAX login for non-logged-in users.
 */
add_action('wp_ajax_nopriv_bootscore_ajax_login', 'bootscore_ajax_login');
function bootscore_ajax_login() {

  $response = [
    'isLoggedIn' => false,
    'errorMessage' => ''
  ];

  // Check if there is no IP address, just die
  if (bootscore_get_user_ip() === '') {
    die();
  }

  // If the nonce is not the right one, output: 'Login form expired, please refresh page.'
  // Checked first, so requests with an invalid nonce don't write anything to the database
  if (!isset($_POST['woocommerceLoginNonce']) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST['woocommerceLoginNonce'])), 'woocommerce-login')) {
    $response['message'] = '<strong>' . __('Error:', 'woocommerce') . '</strong> ' . __('Login form expired, please refresh page.', 'bootscore');
    wp_send_json_error($response, 400);
  }

  // Like wp_signon(): the password is used as entered, sanitize_text_field() would change passwords with
  // characters like < or % and those users couldn't log in
  $username = trim(wp_unslash($_POST['username'] ?? '')); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- checked by wp_signon()
  $password = wp_unslash($_POST['password'] ?? ''); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- passwords are not sanitized
  $remember = filter_var(sanitize_text_field(wp_unslash($_POST['rememberMe'] ?? '')), FILTER_VALIDATE_BOOLEAN);

  // Standard Error Handling in Frontend, this is just for bots
  if ($username === '' || $password === '') {
    wp_send_json_error($response, 400);
  }

  // Rate limit: max failed attempts per IP and per username in a time window
  $max_attempts = (int) apply_filters('bootscore/wc_ajax_login/max_attempts', 5);
  $lockout_time = (int) apply_filters('bootscore/wc_ajax_login/lockout_time', 15 * MINUTE_IN_SECONDS);
  $keys         = bootscore_ajax_login_rate_limit_keys($username);

  foreach ($keys as $key) {
    if ((int) get_transient($key) >= $max_attempts) {
      $response['message'] = '<strong>' . __('Error:', 'woocommerce') . '</strong> ' . __('Too many failed login attempts. Please try again later.', 'bootscore');
      wp_send_json_error($response, 429);
    }
  }

  // Same hooks as the WooCommerce login form (WC_Form_Handler::process_login()),
  // so CAPTCHA and anti-bot plugins can validate this login too
  $validation_error = new WP_Error();
  $validation_error = apply_filters('woocommerce_process_login_errors', $validation_error, $username, $password);

  if (is_wp_error($validation_error) && $validation_error->get_error_code()) {
    $response['message'] = '<strong>' . __('Error:', 'woocommerce') . '</strong> ' . wp_kses_post($validation_error->get_error_message());
    wp_send_json_error($response, 401);
  }

  $credentials = apply_filters('woocommerce_login_credentials', [
    'user_login'    => $username,
    'user_password' => $password,
    'remember'      => $remember,
  ]);

  // wp_signon() runs the core authenticate filters, sets the auth cookie and fires wp_login
  $user = wp_signon($credentials, is_ssl());

  // If the user do not exist, output: 'This combination of access data was not found in our database.'
  if (is_wp_error($user)) {
    foreach ($keys as $key) {
      set_transient($key, (int) get_transient($key) + 1, $lockout_time);
    }

    $response['message'] = '<strong>' . __('Error:', 'woocommerce') . '</strong> ' . __('This combination of access data was not found in our database.', 'bootscore');
    wp_send_json_error($response, 401);
  }

  // Successful login resets the counters
  foreach ($keys as $key) {
    delete_transient($key);
  }

  wp_set_current_user($user->ID);

  $response['message'] = sprintf(
    __('Welcome', 'bootscore') . '<strong> %s</strong>!',
    esc_html($username)
  );
  $response['isLoggedIn'] = true;
  // If everything is ok till here the user logged in successfully
  wp_send_json_success($response, 200);
}


/**
 * Loader in the account drawer
 *
 * Hidden by default, shown and hidden by ajax-login.js with the hidden attribute.
 * [hidden] has display: none !important in the reboot layer, which beats the d-flex utility.
 */
function bootscore_add_loader_to_login() {
  echo '<div class="ajax-login-loader position-absolute top-0 end-0 bottom-0 start-0 z-1 d-flex align-items-center justify-content-center bg-body" hidden>
          <div class="spinner-border fg-primary fs-2xl" role="status">
            <span class="visually-hidden">' . esc_html__('Loading...', 'bootscore') . '</span>
          </div>
        </div>';
}
add_action('bootscore_before_drawer_account', 'bootscore_add_loader_to_login');
