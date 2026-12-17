<?php
/**
 * Secure Custom Fields field group registrations.
 *
 * Field groups are registered in code so they ship with the theme.
 * Values remain fully editable in the WordPress admin.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wait for SCF to be available.
 *
 * @return bool
 */
function titas_scf_ready() {
	return function_exists( 'acf_add_local_field_group' );
}

/**
 * Homepage hero slides + section content (attached to the front page).
 */
function titas_register_home_fields() {
	if ( ! titas_scf_ready() ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'          => 'group_titas_home',
		'title'        => __( 'Homepage Content', 'titas-malunggay-tea' ),
		'fields'       => array(
			// --- Hero slideshow.
			array(
				'key'           => 'field_hero_slides',
				'label'         => __( 'Hero Slides', 'titas-malunggay-tea' ),
				'name'          => 'hero_slides',
				'type'          => 'repeater',
				'layout'        => 'block',
				'button_label'  => __( 'Add Slide', 'titas-malunggay-tea' ),
				'min'           => 1,
				'wrapper'       => array( 'width' => 100 ),
				'sub_fields'    => array(
					array(
						'key'      => 'field_slide_image',
						'label'    => __( 'Background Image', 'titas-malunggay-tea' ),
						'name'     => 'slide_image',
						'type'     => 'image',
						'return_format' => 'id',
						'preview_size'  => 'medium',
						'library'  => 'all',
						'required' => 1,
					),
					array(
						'key'      => 'field_slide_headline',
						'label'    => __( 'Headline', 'titas-malunggay-tea' ),
						'name'     => 'slide_headline',
						'type'     => 'text',
						'required' => 1,
					),
					array(
						'key'      => 'field_slide_description',
						'label'    => __( 'Description', 'titas-malunggay-tea' ),
						'name'     => 'slide_description',
						'type'     => 'textarea',
						'rows'     => 3,
					),
					array(
						'key'      => 'field_slide_button_label',
						'label'    => __( 'Button Label', 'titas-malunggay-tea' ),
						'name'     => 'slide_button_label',
						'type'     => 'text',
						'default_value' => __( 'Discover More', 'titas-malunggay-tea' ),
					),
					array(
						'key'      => 'field_slide_link',
						'label'    => __( 'Button Destination', 'titas-malunggay-tea' ),
						'name'     => 'slide_link',
						'type'     => 'page_link',
						'post_type' => array( 'page', 'post', 'events', 'products' ),
						'allow_null' => 1,
					),
				),
			),

			// --- Featured product section.
			array(
				'key'   => 'field_sec_product',
				'label' => __( 'Featured Product Section', 'titas-malunggay-tea' ),
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'   => 'field_product_eyebrow',
				'label' => __( 'Eyebrow', 'titas-malunggay-tea' ),
				'name'  => 'product_eyebrow',
				'type'  => 'text',
				'default_value' => __( 'Our Signature Blend', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_product_heading',
				'label' => __( 'Heading', 'titas-malunggay-tea' ),
				'name'  => 'product_heading',
				'type'  => 'text',
				'default_value' => __( "Tita's Malunggay Tea", 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_product_desc',
				'label' => __( 'Description', 'titas-malunggay-tea' ),
				'name'  => 'product_desc',
				'type'  => 'textarea',
				'rows'  => 4,
			),
			array(
				'key'   => 'field_product_ingredient_note',
				'label' => __( 'Main Ingredient Note', 'titas-malunggay-tea' ),
				'name'  => 'product_ingredient_note',
				'type'  => 'text',
				'default_value' => __( 'Made from 100% dried malunggay (Moringa oleifera) leaves.', 'titas-malunggay-tea' ),
			),
			array(
				'key'           => 'field_product_highlights',
				'label'         => __( 'Key Characteristics', 'titas-malunggay-tea' ),
				'name'          => 'product_highlights',
				'type'          => 'repeater',
				'layout'        => 'table',
				'button_label'  => __( 'Add Characteristic', 'titas-malunggay-tea' ),
				'min'           => 2,
				'max'           => 6,
				'sub_fields'    => array(
					array(
						'key'   => 'field_highlight_title',
						'label' => __( 'Title', 'titas-malunggay-tea' ),
						'name'  => 'highlight_title',
						'type'  => 'text',
						'width' => '40',
					),
					array(
						'key'   => 'field_highlight_text',
						'label' => __( 'Text', 'titas-malunggay-tea' ),
						'name'  => 'highlight_text',
						'type'  => 'text',
						'width' => '60',
					),
				),
			),
			array(
				'key'   => 'field_product_cta_label',
				'label' => __( 'CTA Label', 'titas-malunggay-tea' ),
				'name'  => 'product_cta_label',
				'type'  => 'text',
				'default_value' => __( 'View Product Details', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_product_cta_link',
				'label' => __( 'CTA Link', 'titas-malunggay-tea' ),
				'name'  => 'product_cta_link',
				'type'  => 'page_link',
				'post_type' => array( 'page', 'products' ),
				'allow_null' => 1,
			),

			// --- About section.
			array(
				'key'   => 'field_sec_about',
				'label' => __( 'About Section', 'titas-malunggay-tea' ),
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'   => 'field_about_eyebrow',
				'label' => __( 'Eyebrow', 'titas-malunggay-tea' ),
				'name'  => 'about_eyebrow',
				'type'  => 'text',
				'default_value' => __( 'Our Story', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_about_heading',
				'label' => __( 'Heading', 'titas-malunggay-tea' ),
				'name'  => 'about_heading',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_about_text',
				'label' => __( 'Text', 'titas-malunggay-tea' ),
				'name'  => 'about_text',
				'type'  => 'textarea',
				'rows'  => 6,
			),
			array(
				'key'   => 'field_about_image',
				'label' => __( 'Image', 'titas-malunggay-tea' ),
				'name'  => 'about_image',
				'type'  => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
			),
			array(
				'key'   => 'field_about_cta_label',
				'label' => __( 'CTA Label', 'titas-malunggay-tea' ),
				'name'  => 'about_cta_label',
				'type'  => 'text',
				'default_value' => __( 'Read Our Story', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_about_cta_link',
				'label' => __( 'CTA Link', 'titas-malunggay-tea' ),
				'name'  => 'about_cta_link',
				'type'  => 'page_link',
				'post_type' => array( 'page' ),
				'allow_null' => 1,
			),

			// --- Why choose section.
			array(
				'key'   => 'field_sec_why',
				'label' => __( 'Why Choose Section', 'titas-malunggay-tea' ),
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'   => 'field_why_eyebrow',
				'label' => __( 'Eyebrow', 'titas-malunggay-tea' ),
				'name'  => 'why_eyebrow',
				'type'  => 'text',
				'default_value' => __( 'Why Choose Us', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_why_heading',
				'label' => __( 'Heading', 'titas-malunggay-tea' ),
				'name'  => 'why_heading',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_why_intro',
				'label' => __( 'Intro', 'titas-malunggay-tea' ),
				'name'  => 'why_intro',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'          => 'field_why_items',
				'label'        => __( 'Highlights', 'titas-malunggay-tea' ),
				'name'         => 'why_items',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => __( 'Add Highlight', 'titas-malunggay-tea' ),
				'min'          => 3,
				'max'          => 6,
				'sub_fields'   => array(
					array(
						'key'   => 'field_why_title',
						'label' => __( 'Title', 'titas-malunggay-tea' ),
						'name'  => 'why_title',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_why_text',
						'label' => __( 'Text', 'titas-malunggay-tea' ),
						'name'  => 'why_text',
						'type'  => 'textarea',
						'rows'  => 2,
					),
				),
			),

			// --- Discover malunggay section.
			array(
				'key'   => 'field_sec_discover',
				'label' => __( 'Discover Malunggay Section', 'titas-malunggay-tea' ),
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'   => 'field_discover_eyebrow',
				'label' => __( 'Eyebrow', 'titas-malunggay-tea' ),
				'name'  => 'discover_eyebrow',
				'type'  => 'text',
				'default_value' => __( 'Meet Moringa Oleifera', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_discover_heading',
				'label' => __( 'Heading', 'titas-malunggay-tea' ),
				'name'  => 'discover_heading',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_discover_text',
				'label' => __( 'Text', 'titas-malunggay-tea' ),
				'name'  => 'discover_text',
				'type'  => 'textarea',
				'rows'  => 6,
			),
			array(
				'key'   => 'field_discover_image',
				'label' => __( 'Image', 'titas-malunggay-tea' ),
				'name'  => 'discover_image',
				'type'  => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
			),
			array(
				'key'   => 'field_discover_cta_label',
				'label' => __( 'CTA Label', 'titas-malunggay-tea' ),
				'name'  => 'discover_cta_label',
				'type'  => 'text',
				'default_value' => __( 'Learn About Malunggay', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_discover_cta_link',
				'label' => __( 'CTA Link', 'titas-malunggay-tea' ),
				'name'  => 'discover_cta_link',
				'type'  => 'page_link',
				'post_type' => array( 'page' ),
				'allow_null' => 1,
			),

			// --- News section.
			array(
				'key'   => 'field_sec_news',
				'label' => __( 'News Section', 'titas-malunggay-tea' ),
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'   => 'field_news_eyebrow',
				'label' => __( 'Eyebrow', 'titas-malunggay-tea' ),
				'name'  => 'news_eyebrow',
				'type'  => 'text',
				'default_value' => __( 'From the Blog', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_news_heading',
				'label' => __( 'Heading', 'titas-malunggay-tea' ),
				'name'  => 'news_heading',
				'type'  => 'text',
				'default_value' => __( 'Latest News & Articles', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_news_cta_label',
				'label' => __( 'View All Label', 'titas-malunggay-tea' ),
				'name'  => 'news_cta_label',
				'type'  => 'text',
				'default_value' => __( 'View All Articles', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_news_cta_link',
				'label' => __( 'View All Link', 'titas-malunggay-tea' ),
				'name'  => 'news_cta_link',
				'type'  => 'page_link',
				'post_type' => array( 'page' ),
				'allow_null' => 1,
			),

			// --- Events section.
			array(
				'key'   => 'field_sec_events',
				'label' => __( 'Events Section', 'titas-malunggay-tea' ),
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'   => 'field_events_eyebrow',
				'label' => __( 'Eyebrow', 'titas-malunggay-tea' ),
				'name'  => 'events_eyebrow',
				'type'  => 'text',
				'default_value' => __( 'Join Us', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_events_heading',
				'label' => __( 'Heading', 'titas-malunggay-tea' ),
				'name'  => 'events_heading',
				'type'  => 'text',
				'default_value' => __( 'Upcoming Events', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_events_cta_label',
				'label' => __( 'View All Label', 'titas-malunggay-tea' ),
				'name'  => 'events_cta_label',
				'type'  => 'text',
				'default_value' => __( 'View All Events', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_events_cta_link',
				'label' => __( 'View All Link', 'titas-malunggay-tea' ),
				'name'  => 'events_cta_link',
				'type'  => 'page_link',
				'post_type' => array( 'page' ),
				'allow_null' => 1,
			),

			// --- Closing CTA.
			array(
				'key'   => 'field_sec_cta',
				'label' => __( 'Closing CTA Section', 'titas-malunggay-tea' ),
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'   => 'field_cta_heading',
				'label' => __( 'Heading', 'titas-malunggay-tea' ),
				'name'  => 'cta_heading',
				'type'  => 'text',
			),
			array(
				'key'   => 'field_cta_text',
				'label' => __( 'Text', 'titas-malunggay-tea' ),
				'name'  => 'cta_text',
				'type'  => 'textarea',
				'rows'  => 3,
			),
			array(
				'key'   => 'field_cta_primary_label',
				'label' => __( 'Primary Button Label', 'titas-malunggay-tea' ),
				'name'  => 'cta_primary_label',
				'type'  => 'text',
				'default_value' => __( "Discover Our Tea", 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_cta_primary_link',
				'label' => __( 'Primary Button Link', 'titas-malunggay-tea' ),
				'name'  => 'cta_primary_link',
				'type'  => 'page_link',
				'post_type' => array( 'page', 'products' ),
				'allow_null' => 1,
			),
			array(
				'key'   => 'field_cta_secondary_label',
				'label' => __( 'Secondary Button Label', 'titas-malunggay-tea' ),
				'name'  => 'cta_secondary_label',
				'type'  => 'text',
				'default_value' => __( 'Inquire Now', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_cta_secondary_link',
				'label' => __( 'Secondary Button Link', 'titas-malunggay-tea' ),
				'name'  => 'cta_secondary_link',
				'type'  => 'page_link',
				'post_type' => array( 'page' ),
				'allow_null' => 1,
			),
		),
		'location'     => titas_home_location_rules(),
		'position'     => 'normal',
		'style'        => 'default',
		'hide_on_screen' => array(),
		'show_in_rest' => 1,
		'active'       => true,
	) );
}
add_action( 'acf/init', 'titas_register_home_fields' );

/**
 * Location rules for the homepage field group.
 * Prefers the static front page ID; falls back to a page titled "Home".
 *
 * @return array
 */
function titas_home_location_rules() {
	$front_id = (int) get_option( 'page_on_front' );
	if ( $front_id ) {
		return array(
			array(
				array(
					'param'    => 'page',
					'operator' => '==',
					'value'    => (string) $front_id,
				),
			),
		);
	}
	return array(
		array(
			array(
				'param'    => 'page',
				'operator' => '==',
				'value'    => 'Home',
			),
		),
	);
}

/**
 * Page banner fields (all pages).
 */
function titas_register_banner_fields() {
	if ( ! titas_scf_ready() ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'          => 'group_titas_banner',
		'title'        => __( 'Page Banner', 'titas-malunggay-tea' ),
		'fields'       => array(
			array(
				'key'      => 'field_banner_image',
				'label'    => __( 'Banner Image', 'titas-malunggay-tea' ),
				'name'     => 'banner_image',
				'type'     => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'instructions' => __( 'Leave empty to use the default botanical banner.', 'titas-malunggay-tea' ),
			),
			array(
				'key'      => 'field_banner_intro',
				'label'    => __( 'Intro Description', 'titas-malunggay-tea' ),
				'name'     => 'banner_intro',
				'type'     => 'textarea',
				'rows'     => 3,
				'instructions' => __( 'A short introduction shown beneath the page title.', 'titas-malunggay-tea' ),
			),
		),
		'location'     => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'page',
				),
			),
		),
		'position'     => 'normal',
		'style'        => 'default',
		'hide_on_screen' => array(),
		'show_in_rest' => 1,
		'active'       => true,
	) );
}
add_action( 'acf/init', 'titas_register_banner_fields' );

/**
 * Product detail fields.
 */
function titas_register_product_fields() {
	if ( ! titas_scf_ready() ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'          => 'group_titas_product',
		'title'        => __( 'Product Details', 'titas-malunggay-tea' ),
		'fields'       => array(
			array(
				'key'      => 'field_product_short_desc',
				'label'    => __( 'Short Description', 'titas-malunggay-tea' ),
				'name'     => 'product_short_desc',
				'type'     => 'textarea',
				'rows'     => 4,
			),
			array(
				'key'          => 'field_product_gallery',
				'label'        => __( 'Product Gallery', 'titas-malunggay-tea' ),
				'name'         => 'product_gallery',
				'type'         => 'gallery',
				'return_format' => 'id',
				'preview_size'  => 'thumbnail',
				'insert'        => 'append',
				'library'       => 'all',
			),
			array(
				'key'      => 'field_packaging',
				'label'    => __( 'Packaging', 'titas-malunggay-tea' ),
				'name'     => 'packaging',
				'type'     => 'text',
				'instructions' => __( 'e.g. Transparent cylindrical bottle with white screw cap', 'titas-malunggay-tea' ),
			),
			array(
				'key'      => 'field_net_weight',
				'label'    => __( 'Net Weight', 'titas-malunggay-tea' ),
				'name'     => 'net_weight',
				'type'     => 'text',
				'instructions' => __( 'e.g. 100g', 'titas-malunggay-tea' ),
			),
			array(
				'key'      => 'field_ingredients',
				'label'    => __( 'Ingredients', 'titas-malunggay-tea' ),
				'name'     => 'ingredients',
				'type'     => 'textarea',
				'rows'     => 3,
			),
			array(
				'key'      => 'field_preparation',
				'label'    => __( 'Preparation Instructions', 'titas-malunggay-tea' ),
				'name'     => 'preparation',
				'type'     => 'textarea',
				'rows'     => 5,
			),
			array(
				'key'      => 'field_storage',
				'label'    => __( 'Storage Instructions', 'titas-malunggay-tea' ),
				'name'     => 'storage',
				'type'     => 'textarea',
				'rows'     => 3,
			),
			array(
				'key'      => 'field_price',
				'label'    => __( 'Price', 'titas-malunggay-tea' ),
				'name'     => 'price',
				'type'     => 'text',
				'instructions' => __( 'Leave empty to show "Inquire for pricing".', 'titas-malunggay-tea' ),
			),
			array(
				'key'      => 'field_inquiry_link',
				'label'    => __( 'Inquiry / Purchase Link', 'titas-malunggay-tea' ),
				'name'     => 'inquiry_link',
				'type'     => 'url',
			),
		),
		'location'     => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'products',
				),
			),
		),
		'position'     => 'normal',
		'style'        => 'default',
		'hide_on_screen' => array(),
		'show_in_rest' => 1,
		'active'       => true,
	) );
}
add_action( 'acf/init', 'titas_register_product_fields' );

/**
 * Event detail fields.
 */
function titas_register_event_fields() {
	if ( ! titas_scf_ready() ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'          => 'group_titas_event',
		'title'        => __( 'Event Details', 'titas-malunggay-tea' ),
		'fields'       => array(
			array(
				'key'      => 'field_event_date',
				'label'    => __( 'Event Date', 'titas-malunggay-tea' ),
				'name'     => 'event_date',
				'type'     => 'date_picker',
				'display_format' => 'F j, Y',
				'return_format'  => 'Y-m-d',
				'first_day'      => 1,
				'required'       => 1,
			),
			array(
				'key'   => 'field_event_start_time',
				'label' => __( 'Start Time', 'titas-malunggay-tea' ),
				'name'  => 'event_start_time',
				'type'  => 'time_picker',
				'display_format' => 'g:i a',
				'return_format'  => 'g:i a',
			),
			array(
				'key'   => 'field_event_end_time',
				'label' => __( 'End Time', 'titas-malunggay-tea' ),
				'name'  => 'event_end_time',
				'type'  => 'time_picker',
				'display_format' => 'g:i a',
				'return_format'  => 'g:i a',
			),
			array(
				'key'      => 'field_event_location',
				'label'    => __( 'Location', 'titas-malunggay-tea' ),
				'name'     => 'event_location',
				'type'     => 'text',
			),
			array(
				'key'      => 'field_registration_link',
				'label'    => __( 'Registration / Inquiry Link', 'titas-malunggay-tea' ),
				'name'     => 'registration_link',
				'type'     => 'url',
			),
			array(
				'key'          => 'field_event_status',
				'label'        => __( 'Event Status', 'titas-malunggay-tea' ),
				'name'         => 'event_status',
				'type'         => 'select',
				'choices'      => array(
					'scheduled' => __( 'Scheduled', 'titas-malunggay-tea' ),
					'postponed' => __( 'Postponed', 'titas-malunggay-tea' ),
					'cancelled' => __( 'Cancelled', 'titas-malunggay-tea' ),
					'completed' => __( 'Completed', 'titas-malunggay-tea' ),
				),
				'default_value' => array( 'scheduled' ),
				'allow_null'    => 0,
				'return_format' => 'value',
			),
		),
		'location'     => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'events',
				),
			),
		),
		'position'     => 'normal',
		'style'        => 'default',
		'hide_on_screen' => array(),
		'show_in_rest' => 1,
		'active'       => true,
	) );
}
add_action( 'acf/init', 'titas_register_event_fields' );

/**
 * Theme settings options page.
 */
function titas_register_options_page() {
	if ( ! titas_scf_ready() || ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page( array(
		'page_title'  => __( 'Theme Settings', 'titas-malunggay-tea' ),
		'menu_title'  => __( 'Theme Settings', 'titas-malunggay-tea' ),
		'menu_slug'   => 'theme-settings',
		'capability'  => 'edit_posts',
		'redirect'    => false,
		'icon_url'    => 'dashicons-palmtree',
		'position'    => 59,
	) );

	acf_add_local_field_group( array(
		'key'          => 'group_titas_settings',
		'title'        => __( 'Theme Settings', 'titas-malunggay-tea' ),
		'fields'       => array(
			array(
				'key'   => 'field_settings_contact_tab',
				'label' => __( 'Contact', 'titas-malunggay-tea' ),
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'      => 'field_contact_email',
				'label'    => __( 'Contact Email', 'titas-malunggay-tea' ),
				'name'     => 'contact_email',
				'type'     => 'email',
				'default_value' => 'hello@titasmalunggaytea.ph',
			),
			array(
				'key'      => 'field_contact_phone',
				'label'    => __( 'Contact Phone', 'titas-malunggay-tea' ),
				'name'     => 'contact_phone',
				'type'     => 'text',
				'default_value' => '+63 (02) 8123 4567',
			),
			array(
				'key'      => 'field_contact_address',
				'label'    => __( 'Contact Address', 'titas-malunggay-tea' ),
				'name'     => 'contact_address',
				'type'     => 'textarea',
				'rows'     => 3,
				'default_value' => "123 Sampaguita Street\nQuezon City, Metro Manila\nPhilippines",
			),
			array(
				'key'      => 'field_contact_hours',
				'label'    => __( 'Business Hours', 'titas-malunggay-tea' ),
				'name'     => 'contact_hours',
				'type'     => 'text',
				'default_value' => __( 'Monday – Saturday, 9:00 AM – 6:00 PM', 'titas-malunggay-tea' ),
			),
			array(
				'key'   => 'field_settings_social_tab',
				'label' => __( 'Social', 'titas-malunggay-tea' ),
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'      => 'field_social_facebook',
				'label'    => __( 'Facebook URL', 'titas-malunggay-tea' ),
				'name'     => 'social_facebook',
				'type'     => 'url',
				'default_value' => 'https://facebook.com/',
			),
			array(
				'key'      => 'field_social_instagram',
				'label'    => __( 'Instagram URL', 'titas-malunggay-tea' ),
				'name'     => 'social_instagram',
				'type'     => 'url',
				'default_value' => 'https://instagram.com/',
			),
			array(
				'key'      => 'field_social_tiktok',
				'label'    => __( 'TikTok URL', 'titas-malunggay-tea' ),
				'name'     => 'social_tiktok',
				'type'     => 'url',
			),
			array(
				'key'   => 'field_settings_footer_tab',
				'label' => __( 'Footer', 'titas-malunggay-tea' ),
				'name'  => '',
				'type'  => 'tab',
			),
			array(
				'key'      => 'field_footer_blurb',
				'label'    => __( 'Footer Blurb', 'titas-malunggay-tea' ),
				'name'     => 'footer_blurb',
				'type'     => 'textarea',
				'rows'     => 3,
				'default_value' => __( "Tita's Malunggay Tea brings the goodness of malunggay leaves to your daily cup — naturally sourced, carefully dried, and conveniently packed.", 'titas-malunggay-tea' ),
			),
		),
		'location'     => array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'theme-settings',
				),
			),
		),
		'position'     => 'normal',
		'style'        => 'default',
		'hide_on_screen' => array(),
		'show_in_rest' => 1,
		'active'       => true,
	) );
}
add_action( 'acf/init', 'titas_register_options_page' );
