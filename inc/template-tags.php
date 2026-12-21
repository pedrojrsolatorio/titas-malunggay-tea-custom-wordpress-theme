<?php
/**
 * Template tags.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the site wordmark (inline SVG logo).
 *
 * @param string $class Optional CSS classes.
 * @return string
 */
function titas_wordmark( $class = '' ) {
	$classes = trim( 'wordmark ' . $class );
	return sprintf(
		'<span class="%1$s" aria-label="%2$s">
			<svg class="wordmark-leaf" width="34" height="34" viewBox="0 0 34 34" aria-hidden="true" focusable="false">
				<path d="M17 2C9 6 4 13 4 21c0 5 3 9 8 11 1-6 4-11 9-15-4 5-7 10-8 16 8-1 14-7 16-15C28 10 23 5 17 2z" fill="currentColor"/>
			</svg>
			<span class="wordmark-text">
				<em>Tita&rsquo;s</em>
				<strong>Malunggay Tea</strong>
			</span>
		</span>',
		esc_attr( $classes ),
		esc_attr__( "Tita's Malunggay Tea", 'titas-malunggay-tea' )
	);
}

/**
 * Hardcoded primary navigation.
 * Returns array of label => url.
 *
 * @return array
 */
function titas_primary_nav_items() {
	$items = array(
		array( 'label' => __( 'Home', 'titas-malunggay-tea' ), 'url' => home_url( '/' ) ),
		array( 'label' => __( 'Shop', 'titas-malunggay-tea' ), 'url' => function_exists( 'titas_shop_url' ) ? titas_shop_url() : home_url( '/shop/' ) ),
		array( 'label' => __( 'About Us', 'titas-malunggay-tea' ), 'url' => titas_page_url( 'about-us' ) ),
		array( 'label' => __( 'Our Product', 'titas-malunggay-tea' ), 'url' => titas_page_url( 'our-product' ) ),
		array( 'label' => __( 'Learn About Malunggay', 'titas-malunggay-tea' ), 'url' => titas_page_url( 'learn-about-malunggay' ) ),
		array( 'label' => __( 'News', 'titas-malunggay-tea' ), 'url' => get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/news/' ) ),
		array( 'label' => __( 'Events', 'titas-malunggay-tea' ), 'url' => home_url( '/events/' ) ),
		array( 'label' => __( 'Contact Us', 'titas-malunggay-tea' ), 'url' => titas_page_url( 'contact-us' ) ),
	);
	return $items;
}

/**
 * Resolve a page URL by slug, with fallback.
 *
 * @param string $slug Page slug.
 * @return string
 */
function titas_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * Check if current request matches a nav item (for active state).
 *
 * @param array $item Nav item.
 * @return bool
 */
function titas_is_nav_active( $item ) {
	$url  = $item['url'];
	$path = wp_parse_url( $url, PHP_URL_PATH );
	$home = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$current = wp_parse_url( add_query_arg( array() ), PHP_URL_PATH );

	if ( ! $path || '/' === $path ) {
		return is_front_page();
	}

	// Home item.
	if ( $home === $path && ( is_front_page() ) ) {
		return true;
	}

	$needle = untrailingslashit( $path );
	$curr   = untrailingslashit( (string) $current );

	if ( $needle && false !== strpos( $curr, $needle ) ) {
		// Special-case About section (children active too).
		if ( false !== strpos( $needle, '/about-us' ) && ( is_page( 'about-us' ) || is_page( array( 'our-story', 'our-vision' ) ) ) ) {
			return true;
		}
		return true;
	}

	// About children.
	if ( false !== strpos( $needle, '/about-us' ) && ( is_page( 'about-us' ) || is_page( array( 'our-story', 'our-vision' ) ) ) ) {
		return true;
	}

	// News.
	if ( false !== strpos( $needle, '/news' ) && ( is_home() || is_singular( 'post' ) ) ) {
		return true;
	}

	// Events.
	if ( false !== strpos( $needle, '/events' ) && ( is_post_type_archive( 'events' ) || is_singular( 'events' ) ) ) {
		return true;
	}

	return false;
}

/**
 * Render breadcrumbs inside the page banner.
 */
function titas_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$items = array();
	$items[] = sprintf(
		'<a href="%s">%s</a>',
		esc_url( home_url( '/' ) ),
		esc_html__( 'Home', 'titas-malunggay-tea' )
	);

	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$shop_url   = function_exists( 'titas_shop_url' ) ? titas_shop_url() : home_url( '/shop/' );
		$shop_label = __( 'Shop', 'titas-malunggay-tea' );
		if ( function_exists( 'is_shop' ) && is_shop() ) {
			$items[] = '<span aria-current="page">' . esc_html( $shop_label ) . '</span>';
		} else {
			$items[] = sprintf(
				'<a href="%s">%s</a>',
				esc_url( $shop_url ),
				esc_html( $shop_label )
			);
			if ( function_exists( 'is_product' ) && is_product() ) {
				$items[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
			} elseif ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
				$term  = get_queried_object();
				$label = ( $term && ! empty( $term->name ) ) ? $term->name : wp_strip_all_tags( woocommerce_page_title( false ) );
				$items[] = '<span aria-current="page">' . esc_html( $label ) . '</span>';
			}
		}
	} elseif ( is_singular( 'page' ) ) {
		$post = get_queried_object();
		$ancestors = array_reverse( get_post_ancestors( $post ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = sprintf(
				'<a href="%s">%s</a>',
				esc_url( get_permalink( $ancestor_id ) ),
				esc_html( get_the_title( $ancestor_id ) )
			);
		}
		$items[] = '<span aria-current="page">' . esc_html( get_the_title( $post ) ) . '</span>';
	} elseif ( is_singular( 'post' ) ) {
		if ( get_option( 'page_for_posts' ) ) {
			$items[] = sprintf(
				'<a href="%s">%s</a>',
				esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ),
				esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) )
			);
		} else {
			$items[] = '<a href="' . esc_url( get_post_type_archive_link( 'post' ) ) . '">' . esc_html__( 'News', 'titas-malunggay-tea' ) . '</a>';
		}
		$items[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_singular( 'events' ) ) {
		$items[] = sprintf(
			'<a href="%s">%s</a>',
			esc_url( get_post_type_archive_link( 'events' ) ),
			esc_html__( 'Events', 'titas-malunggay-tea' )
		);
		$items[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_singular( 'products' ) ) {
		$items[] = sprintf(
			'<a href="%s">%s</a>',
			esc_url( titas_page_url( 'our-product' ) ),
			esc_html__( 'Our Product', 'titas-malunggay-tea' )
		);
		$items[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_post_type_archive( 'events' ) ) {
		$items[] = '<span aria-current="page">' . esc_html__( 'Events', 'titas-malunggay-tea' ) . '</span>';
	} elseif ( is_home() || is_singular( 'post' ) ) {
		$items[] = '<span aria-current="page">' . esc_html__( 'News', 'titas-malunggay-tea' ) . '</span>';
	} elseif ( is_404() ) {
		$items[] = '<span aria-current="page">' . esc_html__( 'Not Found', 'titas-malunggay-tea' ) . '</span>';
	} elseif ( is_search() ) {
		$items[] = '<span aria-current="page">' . esc_html__( 'Search', 'titas-malunggay-tea' ) . '</span>';
	}

	if ( count( $items ) < 2 ) {
		return;
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'titas-malunggay-tea' ) . '"><ol>';
	foreach ( $items as $item ) {
		echo '<li>' . $item . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	echo '</ol></nav>';
}

/**
 * Contextual sidebar navigation for pages with parent/children.
 * Returns HTML string or empty string.
 */
function titas_contextual_sidebar_nav() {
	if ( ! is_singular( 'page' ) ) {
		return '';
	}

	$current = get_queried_object();
	if ( ! $current ) {
		return '';
	}

	$parent_id = $current->post_parent ? $current->post_parent : $current->ID;
	$parent    = get_post( $parent_id );
	if ( ! $parent ) {
		return '';
	}

	$children = get_pages( array(
		'child_of'    => $parent->ID,
		'parent'      => $parent->ID,
		'sort_column' => 'menu_order, post_title',
	) );

	// Also include the parent itself as first item when viewing a child,
	// or when viewing the parent (show parent + children).
	$items = array();
	if ( $current->post_parent ) {
		$items[] = $parent;
	}
	foreach ( $children as $child ) {
		$items[] = $child;
	}

	// Only show sidebar if there is at least one child (i.e., a section exists).
	if ( count( $items ) < 2 ) {
		return '';
	}

	ob_start();
	?>
	<nav class="section-nav" aria-label="<?php esc_attr_e( 'Section navigation', 'titas-malunggay-tea' ); ?>">
		<p class="section-nav-title"><?php echo esc_html( $parent->post_title ); ?></p>
		<ul>
			<?php foreach ( $items as $item ) : ?>
				<?php $is_active = ( $item->ID === $current->ID ); ?>
				<li>
					<a href="<?php echo esc_url( get_permalink( $item ) ); ?>"
						<?php echo $is_active ? 'aria-current="page"' : ''; ?>>
						<?php echo esc_html( $item->post_title ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
	return ob_get_clean();
}

/**
 * Format an event date for display.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function titas_event_date_display( $post_id ) {
	$date = get_post_meta( $post_id, 'event_date', true );
	if ( ! $date ) {
		return '';
	}
	$ts = strtotime( $date );
	return date_i18n( 'F j, Y', $ts );
}

/**
 * Format event time range.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function titas_event_time_display( $post_id ) {
	$start = get_post_meta( $post_id, 'event_start_time', true );
	$end   = get_post_meta( $post_id, 'event_end_time', true );
	if ( $start && $end ) {
		return $start . ' – ' . $end;
	}
	return $start ? $start : $end;
}

/**
 * Event status label.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function titas_event_status_label( $post_id ) {
	$status = get_post_meta( $post_id, 'event_status', true );
	$map    = array(
		'scheduled' => __( 'Scheduled', 'titas-malunggay-tea' ),
		'postponed' => __( 'Postponed', 'titas-malunggay-tea' ),
		'cancelled' => __( 'Cancelled', 'titas-malunggay-tea' ),
		'completed' => __( 'Completed', 'titas-malunggay-tea' ),
	);
	return isset( $map[ $status ] ) ? $map[ $status ] : __( 'Scheduled', 'titas-malunggay-tea' );
}

/**
 * Read a Theme Settings option with fallback.
 *
 * @param string $name    Field name.
 * @param string $default Default value.
 * @return string
 */
function titas_setting( $name, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $name, 'option' );
		if ( ! empty( $value ) ) {
			return $value;
		}
	}
	return $default;
}

/**
 * Page banner image with theme fallback.
 *
 * @param int $post_id Optional post ID.
 * @return int Attachment ID (0 if none).
 */
function titas_banner_image_id( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( function_exists( 'get_field' ) ) {
		$image_id = (int) get_field( 'banner_image', $post_id );
		if ( $image_id ) {
			return $image_id;
		}
	}
	return 0;
}

/**
 * Fallback banner attachment: use theme asset image if present,
 * otherwise 0 (CSS gradient fallback).
 *
 * @return string URL or empty.
 */
function titas_fallback_banner_url() {
	// Prefer a reference image copied into the theme.
	$fallback = TITAS_THEME_DIR . '/assets/img/fallback-banner.jpg';
	if ( file_exists( $fallback ) ) {
		return TITAS_THEME_URI . '/assets/img/fallback-banner.jpg';
	}
	return '';
}
