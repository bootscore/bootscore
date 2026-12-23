<?php

/**
 * Bootscore functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Bootscore
 * @version 7.0.0
 */


// Exit if accessed directly
defined('ABSPATH') || exit;


/**
 * Load required files
 */
require_once get_template_directory() . '/inc/theme-setup.php';             // Theme setup and custom theme supports
require_once get_template_directory() . '/inc/body.php';                    // Required WP body classes
require_once get_template_directory() . '/inc/breadcrumb.php';              // Breadcrumb
require_once get_template_directory() . '/inc/columns.php';                 // Main/sidebar column width and breakpoints
require_once get_template_directory() . '/inc/comments.php';                // Comments
require_once get_template_directory() . '/inc/enable-html.php';             // Enable HTML in category and author description
require_once get_template_directory() . '/inc/enqueue.php';                 // Enqueue scripts and styles
require_once get_template_directory() . '/inc/entry-footer.php';            // Entry footer: tags, post navigation, pagination and comments via action hook
require_once get_template_directory() . '/inc/excerpt.php';                 // Adds excerpt to pages
require_once get_template_directory() . '/inc/icons.php';                   // Allowed HTML for inline SVG icons output via bootscore/icon/* filters
require_once get_template_directory() . '/inc/alerts.php';                  // Alerts
require_once get_template_directory() . '/inc/class-navwalker.php';         // Register the Bootstrap navwalker
require_once get_template_directory() . '/inc/navmenu.php';                 // Register the nav menus
require_once get_template_directory() . '/inc/pagination.php';              // Pagination for loop and single posts
require_once get_template_directory() . '/inc/password-protected-form.php'; // Form if post or page is protected by password
require_once get_template_directory() . '/inc/template-tags.php';           // Meta information like author, date, comments, category and tags badges
require_once get_template_directory() . '/inc/template-functions.php';      // Functions which enhance the theme by hooking into WordPress
require_once get_template_directory() . '/inc/widgets.php';                 // Register widget area and disables Gutenberg in widgets
require_once get_template_directory() . '/inc/legacy.php';                  // Legacy functions
require_once get_template_directory() . '/inc/tinymce-editor.php';          // Fix body margin and font-family in backend if classic editor is used
require_once get_template_directory() . '/inc/compiler/scss-compiler.php';  // Picosass SCSS compiler
require_once get_template_directory() . '/inc/compiler/ts-compiler.php';    // TypeScript compiler
require_once get_template_directory() . '/inc/updater/updater-config.php';  // Load theme's own update configuration

// Blocks
// Patterns
require_once get_template_directory() . '/inc/blocks/patterns.php'; // Register pattern category

// Widgets
require_once get_template_directory() . '/inc/blocks/block-widget-archives.php';        // Archive block
require_once get_template_directory() . '/inc/blocks/block-widget-calendar.php';        // Calendar block
require_once get_template_directory() . '/inc/blocks/block-widget-categories.php';      // Categories block
require_once get_template_directory() . '/inc/blocks/block-widget-latest-comments.php'; // Latest comments block
require_once get_template_directory() . '/inc/blocks/block-widget-latest-posts.php';    // Latest posts block
require_once get_template_directory() . '/inc/blocks/block-widget-search.php';          // Searchform block

// Contents
require_once get_template_directory() . '/inc/blocks/block-buttons.php';     // Button block
require_once get_template_directory() . '/inc/blocks/block-code.php';        // Code block
require_once get_template_directory() . '/inc/blocks/block-quote.php';       // Quote block
require_once get_template_directory() . '/inc/blocks/block-table.php';       // Table block
require_once get_template_directory() . '/inc/blocks/block-separator.php';   // Separator block
require_once get_template_directory() . '/inc/blocks/block-image.php';       // Image block

// Bootscore
require_once get_template_directory() . '/inc/blocks/block-wrap.php'; // Wrapper block

// Disable unsupported blocks and patterns
if (apply_filters('bootscore/block/disable-unsupported', false)) {
  require_once get_template_directory() .'/inc/blocks/disable-unsupported-blocks.php';
}


/**
 * Load WooCommerce scripts if plugin is activated
 */
if (class_exists('WooCommerce')) {
  require_once get_template_directory() . '/woocommerce/wc-functions.php';
}

/**
 * Load Jetpack compatibility file
 */
if (defined('JETPACK__VERSION')) {
  require_once get_template_directory() . '/inc/jetpack.php';
}
