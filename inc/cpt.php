<?php
/**
 * Custom post types: Events and Products.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Events post type.
 */
function titas_register_events_cpt() {
	register_post_type( 'events', array(
		'labels'       => array(
			'name'               => __( 'Events', 'titas-malunggay-tea' ),
			'singular_name'      => __( 'Event', 'titas-malunggay-tea' ),
			'menu_name'          => __( 'Events', 'titas-malunggay-tea' ),
			'add_new'            => __( 'Add New Event', 'titas-malunggay-tea' ),
			'add_new_item'       => __( 'Add New Event', 'titas-malunggay-tea' ),
			'edit_item'          => __( 'Edit Event', 'titas-malunggay-tea' ),
			'new_item'           => __( 'New Event', 'titas-malunggay-tea' ),
			'view_item'          => __( 'View Event', 'titas-malunggay-tea' ),
			'search_items'       => __( 'Search Events', 'titas-malunggay-tea' ),
			'not_found'          => __( 'No events found', 'titas-malunggay-tea' ),
			'not_found_in_trash' => __( 'No events found in Trash', 'titas-malunggay-tea' ),
			'all_items'          => __( 'All Events', 'titas-malunggay-tea' ),
		),
		'public'       => true,
		'has_archive'  => 'events',
		'rewrite'      => array( 'slug' => 'events', 'with_front' => false ),
		'menu_icon'    => 'dashicons-calendar-alt',
		'menu_position'=> 20,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'show_in_rest' => true,
		'rest_base'    => 'events',
		'taxonomies'   => array(),
		// Own capability type so events can be delegated without
		// granting access to standard posts/pages.
		'capability_type' => 'event',
		'map_meta_cap'    => true,
	) );
}
add_action( 'init', 'titas_register_events_cpt' );

/**
 * Grant event capabilities to the administrator role.
 * Custom capability types are not added to roles automatically.
 */
function titas_grant_admin_event_caps() {
	$admin = get_role( 'administrator' );
	if ( ! $admin ) {
		return;
	}
	$caps = array(
		'edit_events',
		'edit_others_events',
		'publish_events',
		'read_private_events',
		'delete_events',
		'delete_others_events',
		'delete_published_events',
		'delete_private_events',
		'edit_private_events',
		'edit_published_events',
	);
	foreach ( $caps as $cap ) {
		if ( ! isset( $admin->caps[ $cap ] ) ) {
			$admin->add_cap( $cap );
		}
	}
}
add_action( 'init', 'titas_grant_admin_event_caps', 11 );

/**
 * Register Products post type.
 */
function titas_register_products_cpt() {
	register_post_type( 'products', array(
		'labels'       => array(
			'name'               => __( 'Products', 'titas-malunggay-tea' ),
			'singular_name'      => __( 'Product', 'titas-malunggay-tea' ),
			'menu_name'          => __( 'Products', 'titas-malunggay-tea' ),
			'add_new'            => __( 'Add New Product', 'titas-malunggay-tea' ),
			'add_new_item'       => __( 'Add New Product', 'titas-malunggay-tea' ),
			'edit_item'          => __( 'Edit Product', 'titas-malunggay-tea' ),
			'new_item'           => __( 'New Product', 'titas-malunggay-tea' ),
			'view_item'          => __( 'View Product', 'titas-malunggay-tea' ),
			'search_items'       => __( 'Search Products', 'titas-malunggay-tea' ),
			'not_found'          => __( 'No products found', 'titas-malunggay-tea' ),
			'not_found_in_trash' => __( 'No products found in Trash', 'titas-malunggay-tea' ),
			'all_items'          => __( 'All Products', 'titas-malunggay-tea' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'products', 'with_front' => false ),
		'menu_icon'    => 'dashicons-bottle',
		'menu_position'=> 21,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'show_in_rest' => true,
		'rest_base'    => 'products',
	) );
}
add_action( 'init', 'titas_register_products_cpt' );

/**
 * Event status helper: is the event upcoming?
 * Upcoming = event date is today or later AND status is not Cancelled.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function titas_is_event_upcoming( $post_id ) {
	$date = get_post_meta( $post_id, 'event_date', true );
	$status = get_post_meta( $post_id, 'event_status', true );

	if ( 'cancelled' === $status ) {
		return false;
	}
	if ( empty( $date ) ) {
		return false;
	}
	$event_ts = strtotime( $date );
	$today_ts = strtotime( current_time( 'Y-m-d' ) );
	return $event_ts >= $today_ts;
}

/**
 * Get upcoming events.
 *
 * @param int $limit Number of events.
 * @return WP_Query
 */
function titas_get_upcoming_events( $limit = 3 ) {
	$today = current_time( 'Y-m-d' );

	// Fetch future-dated events, then filter cancelled in PHP.
	$query = new WP_Query( array(
		'post_type'      => 'events',
		'posts_per_page' => 50,
		'orderby'        => 'meta_value',
		'meta_key'       => 'event_date',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'meta_query'     => array(
			array(
				'key'     => 'event_date',
				'value'   => $today,
				'compare' => '>=',
				'type'    => 'DATE',
			),
		),
	) );

	if ( $query->have_posts() ) {
		$filtered = array();
		foreach ( $query->posts as $post ) {
			if ( titas_is_event_upcoming( $post->ID ) ) {
				$filtered[] = $post;
			}
		}
		$query->posts = array_slice( $filtered, 0, $limit );
		$query->post_count = count( $query->posts );
	}

	return $query;
}

/**
 * Get past events.
 *
 * @param int $limit Number of events.
 * @return WP_Query
 */
function titas_get_past_events( $limit = 10 ) {
	$today = current_time( 'Y-m-d' );

	return new WP_Query( array(
		'post_type'      => 'events',
		'posts_per_page' => $limit,
		'orderby'        => 'meta_value',
		'meta_key'       => 'event_date',
		'order'          => 'DESC',
		'post_status'    => 'publish',
		'meta_query'     => array(
			array(
				'key'     => 'event_date',
				'value'   => $today,
				'compare' => '<',
				'type'    => 'DATE',
			),
		),
	) );
}
