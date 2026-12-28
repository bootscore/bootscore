<?php

/**
 * WooCommerce Skip Cart Page
 *
 * @package Bootscore 
 * @version 6.5.4
 */


// Exit if accessed directly
defined('ABSPATH') || exit;



/**
 * Mini cart widget buttons
 */
remove_action('woocommerce_widget_shopping_cart_buttons', 'woocommerce_widget_shopping_cart_proceed_to_checkout', 20);
add_action('woocommerce_widget_shopping_cart_buttons', 'bootscore_widget_shopping_cart_proceed_to_checkout', 20);

function bootscore_widget_shopping_cart_proceed_to_checkout() {
  echo '<a href="' . esc_url(wc_get_checkout_url()) . '" class="btn btn-primary btn-lg d-block">' . esc_html__('Checkout', 'woocommerce') . '</a>';
}


/**
 * Hide WooCommerce Mini-Cart "View Cart" Button
 */
remove_action('woocommerce_widget_shopping_cart_buttons', 'woocommerce_widget_shopping_cart_button_view_cart', 10);


/**
 * Skip cart page and redirect to checkout only if the cart has items.
 *
 * The cart is shown instead if one of the checks that checkout runs fails (out of stock,
 * plugin checks like minimum order amount, etc.). Otherwise "Return to cart" on the checkout
 * error page would redirect to checkout again in an endless loop.
 */
function bootscore_skip_cart_page_redirection_to_checkout() {
  // Only redirect on the cart page if the cart has items.
  if (!is_cart() || WC()->cart->get_cart_contents_count() === 0) {
    return;
  }

  // Run the same checks as the checkout. If any fails, show the cart so the shopper can fix it.
  $notices = wc_get_notices();
  $errors  = wc_notice_count('error');

  do_action('woocommerce_check_cart_items');

  $has_errors = wc_notice_count('error') > $errors;

  // Restore the notices, the cart page runs the checks again and shows them.
  wc_set_notices($notices);

  if ($has_errors) {
    return;
  }

  wp_redirect(wc_get_checkout_url());
  exit; // Ensure that the script stops executing after redirect.
}
add_action('template_redirect', 'bootscore_skip_cart_page_redirection_to_checkout');
