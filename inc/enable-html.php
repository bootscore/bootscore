<?php

/**
 * Enable HTML
 *
 * @package Bootscore 
 * @version 6.5.4
 */


// Exit if accessed directly
defined('ABSPATH') || exit;


/**
 * Enable HTML in terms (category, tag) descriptions
 */
foreach (array('pre_term_description') as $filter) {
  remove_filter($filter, 'wp_filter_kses');
  if (!current_user_can('unfiltered_html')) {
    add_filter($filter, 'wp_filter_post_kses');
  }
}

foreach (array('term_description') as $filter) {
  remove_filter($filter, 'wp_kses_data');
}


/**
 * Enable HTML in author bio
 *
 * Only users who can publish posts get the post content HTML (wp_filter_post_kses) in their bio,
 * they can already publish the same HTML in posts. All other users (subscribers, contributors,
 * customers) keep the WordPress default (wp_filter_kses), because the bio is shown on the
 * public author archive.
 */
remove_filter('pre_user_description', 'wp_filter_kses');
add_filter('pre_user_description', 'bootscore_filter_user_description');
function bootscore_filter_user_description($description) {
  if (current_user_can('publish_posts')) {
    return wp_filter_post_kses($description);
  }

  return wp_filter_kses($description);
}


/**
 * Filter the author bio on output
 *
 * Applies the same rule to bios that were saved before, based on the author's capabilities.
 */
add_filter('get_the_author_description', 'bootscore_kses_author_description', 10, 2);
function bootscore_kses_author_description($description, $user_id) {
  if ($user_id && user_can($user_id, 'publish_posts')) {
    return wp_kses_post($description);
  }

  return wp_kses_data($description);
}
