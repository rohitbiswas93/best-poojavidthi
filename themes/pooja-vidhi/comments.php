
<?php
/**
 * Comments template.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>

<div class="pv-comments-wrapper">

	<?php if ( have_comments() ) : ?>
		<div class="pv-comments-heading">
			<h2>
				<?php
				printf(
					esc_html(
						_n(
							'%s Comment',
							'%s Comments',
							get_comments_number(),
							'pooja-vidhi'
						)
					),
					number_format_i18n( get_comments_number() )
				);
				?>
			</h2>
			<p><?php esc_html_e( 'Join the discussion and share your thoughts.', 'pooja-vidhi' ); ?></p>
		</div>

		<ol class="pv-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
					'max_depth'   => 4,
					'format'      => 'html5',
					'callback'    => 'pv_theme_comment',
				)
			);
			?>
		</ol>

		<?php the_comments_pagination(); ?>

	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="pv-comments-closed">
			<?php esc_html_e( 'Comments are closed for this post.', 'pooja-vidhi' ); ?>
		</p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'          => __( 'Leave a Comment', 'pooja-vidhi' ),
			'title_reply_before'   => '<h2 id="reply-title" class="comment-reply-title">',
			'title_reply_after'    => '</h2>',
			'comment_notes_before' => '<p class="comment-notes">' .
				esc_html__( 'Your email address will not be published.', 'pooja-vidhi' ) .
				'</p>',
			'comment_notes_after'  => '',
			'class_form'           => 'pv-comment-form',
			'class_submit'         => 'pv-comment-submit',
			'label_submit'         => __( 'Post Comment', 'pooja-vidhi' ),
			'cancel_reply_link'    => __( 'Cancel reply', 'pooja-vidhi' ),
			'comment_field'        => '<div class="pv-form-group">' .
				'<label for="comment">' .
				esc_html__( 'Your Comment', 'pooja-vidhi' ) .
				' <span class="required">*</span></label>' .
				'<textarea id="comment" name="comment" rows="5" required ' .
				'placeholder="' .
				esc_attr__( 'Write your comment here...', 'pooja-vidhi' ) .
				'"></textarea></div>',
			'fields'               => array(
				'author' => '<div class="pv-form-group">' .
					'<label for="author">' .
					esc_html__( 'Name', 'pooja-vidhi' ) .
					' <span class="required">*</span></label>' .
					'<input id="author" name="author" type="text" required ' .
					'autocomplete="name" value="' .
					esc_attr( $commenter['comment_author'] ) .
					'" /></div>',
				'email'  => '<div class="pv-form-group">' .
					'<label for="email">' .
					esc_html__( 'Email', 'pooja-vidhi' ) .
					' <span class="required">*</span></label>' .
					'<input id="email" name="email" type="email" required ' .
					'autocomplete="email" value="' .
					esc_attr( $commenter['comment_author_email'] ) .
					'" /></div>',
			),
			'submit_button'        => '<button type="submit" class="%3$s">' .
				'<i class="bi bi-send" aria-hidden="true"></i> %4$s</button>',
		)
	);
	?>

</div>
