<?php
/**
 * Comments template.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area" data-reveal>
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			printf(
				/* translators: %s: comment count */
				esc_html( _n( '%s Comment', '%s Comments', get_comments_number(), 'titas-malunggay-tea' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'      => 'ol',
				'short_ping' => true,
				'avatar_size' => 44,
			) );
			?>
		</ol>

		<?php
		the_comments_pagination( array(
			'prev_text' => __( 'Older Comments', 'titas-malunggay-tea' ),
			'next_text' => __( 'Newer Comments', 'titas-malunggay-tea' ),
		) );
		?>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'        => __( 'Leave a Comment', 'titas-malunggay-tea' ),
		'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
		'title_reply_after'  => '</h3>',
	) );
	?>
</div>
