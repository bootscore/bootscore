<?php

/**
 * Entry footer
 *
 * All templates output their entry footer via the action bootscore_entry_footer_content.
 * The theme hooks its defaults in with these priorities:
 *
 * 10  Tags                    single posts
 * 20  (free, used by bs Swiper for related posts)
 * 30  Post navigation         single posts
 * 30  Pagination              index, archive and search
 * 40  Comments                single posts and pages
 *
 * Remove or move a default in the child theme, for example:
 * remove_action('bootscore_entry_footer_content', 'bootscore_entry_footer_comments', 40);
 *
 * @package Bootscore
 * @version 7.0.0
 */


// Exit if accessed directly
defined('ABSPATH') || exit;


/**
 * Tags
 */
if (!function_exists('bootscore_entry_footer_tags')) :
  function bootscore_entry_footer_tags($context = '') {
    if (!is_single()) {
      return;
    }

    // Only output the wrapper if the post has tags
    ob_start();
    bootscore_tags();
    $tags = ob_get_clean();

    if (trim($tags) === '') {
      return;
    }

    echo '<div class="mb-4">' . $tags . '</div>';
  }
endif;
add_action('bootscore_entry_footer_content', 'bootscore_entry_footer_tags', 10);


/**
 * Post navigation
 */
if (!function_exists('bootscore_entry_footer_single_pagination')) :
  function bootscore_entry_footer_single_pagination($context = '') {
    if (!is_single()) {
      return;
    }
    bootscore_single_pagination();
  }
endif;
add_action('bootscore_entry_footer_content', 'bootscore_entry_footer_single_pagination', 30);


/**
 * Loop pagination
 */
if (!function_exists('bootscore_entry_footer_loop_pagination')) :
  function bootscore_entry_footer_loop_pagination($context = '') {
    if (!is_home() && !is_archive() && !is_search()) {
      return;
    }
    bootscore_pagination_render();
  }
endif;
add_action('bootscore_entry_footer_content', 'bootscore_entry_footer_loop_pagination', 30);


/**
 * Comments
 */
if (!function_exists('bootscore_entry_footer_comments')) :
  function bootscore_entry_footer_comments($context = '') {
    if (!is_singular()) {
      return;
    }
    comments_template();
  }
endif;
add_action('bootscore_entry_footer_content', 'bootscore_entry_footer_comments', 40);
