<?php
/**
 * Plugin Name:       Page Categorizer: Categories and Tags for Pages
 * Plugin URI:        https://lumumbas-blog.co.ke/page-categorizer-just-hit-100-active-installs/
 * Description:       Easily add Categories and Tags to Pages. Simply activate and visit the Page Edit screen.
 * Version:           1.5.2
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Patrick Lumumba
 * Author URI:        https://lumumbas-blog.co.ke
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       page-categorizer
 *
 * @package page-categorizer
 * @since   1.0
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Attach the core Category and Tag taxonomies to Pages.
 *
 * @since 1.0
 * @return void
 */
function pagecate_register_taxonomies() {
	register_taxonomy_for_object_type( 'post_tag', 'page' );
	register_taxonomy_for_object_type( 'category', 'page' );
}
add_action( 'init', 'pagecate_register_taxonomies' );

/**
 * Include Pages in the main query of Category and Tag archives.
 *
 * Pages are added to whatever post types are already queried, so post types
 * added to these archives by themes or other plugins are kept. Runs at a late
 * priority so it sees those changes first.
 *
 * @since 1.0
 * @since 1.5.2 Keeps existing post types and covers every Category and Tag archive URL.
 *
 * @param WP_Query $query The query being prepared.
 * @return void
 */
function pagecate_modify_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( ! $query->is_category() && ! $query->is_tag() ) {
		return;
	}

	$post_types = $query->get( 'post_type' );

	// No post type set means WordPress would query Posts only.
	if ( empty( $post_types ) ) {
		$query->set( 'post_type', array( 'post', 'page' ) );
		return;
	}

	$post_types = (array) $post_types;

	// 'any' already covers Pages. Without 'post', a specific post type was requested, so leave it alone.
	if ( in_array( 'any', $post_types, true ) || ! in_array( 'post', $post_types, true ) ) {
		return;
	}

	if ( ! in_array( 'page', $post_types, true ) ) {
		$post_types[] = 'page';
		$query->set( 'post_type', $post_types );
	}
}
add_action( 'pre_get_posts', 'pagecate_modify_archive_query', 20 );
