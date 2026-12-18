<?php
/**
 * Custom roles.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Event Manager role.
 *
 * Events-only capabilities: can create, edit, and delete events,
 * and upload media for event featured images.
 * No access to standard posts, pages, or settings.
 * Synced on init: missing caps are granted, extra caps are left alone
 * so edits made in the Members plugin UI are preserved.
 */
function titas_register_event_manager_role() {
	$caps = array(
		// Required to access wp-admin at all.
		'read' => true,

		// Allows uploading/selecting featured images for events.
		'upload_files' => true,

		// Events CPT (capability_type = 'event').
		'edit_events'              => true,
		'edit_others_events'       => true,
		'publish_events'           => true,
		'read_private_events'      => true,
		'delete_events'            => true,
		'delete_others_events'     => true,
		'delete_published_events'  => true,
		'delete_private_events'    => true,
		'edit_private_events'      => true,
		'edit_published_events'    => true,
	);

	$role = get_role( 'event_manager' );

	if ( ! $role ) {
		add_role( 'event_manager', __( 'Event Manager', 'titas-malunggay-tea' ), $caps );
		return;
	}

	// Role already exists: grant any missing caps without removing others.
	foreach ( $caps as $cap => $grant ) {
		if ( $grant && ! $role->has_cap( $cap ) ) {
			$role->add_cap( $cap );
		}
	}
}
add_action( 'init', 'titas_register_event_manager_role', 5 );
