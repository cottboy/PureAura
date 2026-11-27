<?php

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			printf(
				esc_html(
					_n(
						'%s comment',
						'%s comments',
						get_comments_number(),
						'pureaura'
					)
				),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size' => 40,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => esc_html__( 'Previous comments', 'pureaura' ),
				'next_text' => esc_html__( 'Next comments', 'pureaura' ),
			)
		);
		?>
	<?php endif; ?>

	<?php
	$commenter       = wp_get_current_commenter();
	$required        = get_option( 'require_name_email' );
	$required_attr   = $required ? ' required aria-required="true"' : '';
	$required_mark   = $required ? ' *' : '';
	$comment_field   = '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Comment', 'pureaura' ) . '</label><textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" required>' . esc_textarea( $commenter['comment'] ?? '' ) . '</textarea></p>';
	$author_field    = '<p class="comment-form-author"><label for="author">' . esc_html__( 'Name', 'pureaura' ) . esc_html( $required_mark ) . '</label><input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ?? '' ) . '" maxlength="245"' . $required_attr . '></p>';
	$email_field     = '<p class="comment-form-email"><label for="email">' . esc_html__( 'Email', 'pureaura' ) . esc_html( $required_mark ) . '</label><input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ?? '' ) . '" maxlength="100"' . $required_attr . '></p>';
	$url_field       = '<p class="comment-form-url"><label for="url">' . esc_html__( 'Website', 'pureaura' ) . '</label><input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ?? '' ) . '" maxlength="200"></p>';
	$notes_before    = '<p class="comment-notes">' . esc_html__( 'Your email address will not be published. Required fields are marked with an asterisk.', 'pureaura' ) . '</p>';
	$logged_in_as    = '<p class="logged-in-as">' . sprintf( esc_html__( 'Logged in as %1$s. %2$s', 'pureaura' ), '<a href="' . esc_url( admin_url( 'profile.php' ) ) . '">' . esc_html( wp_get_current_user()->display_name ) . '</a>', '<a href="' . esc_url( wp_logout_url( get_permalink() ) ) . '">' . esc_html__( 'Log out', 'pureaura' ) . '</a>' ) . '</p>';
	$must_log_in     = '<p class="must-log-in">' . sprintf( esc_html__( 'You must be %1$s to post a comment.', 'pureaura' ), '<a href="' . esc_url( wp_login_url( get_permalink() ) ) . '">' . esc_html__( 'logged in', 'pureaura' ) . '</a>' ) . '</p>';
	$cancel_reply    = esc_html__( 'Cancel reply', 'pureaura' );
	$comment_form_args = array(
		'title_reply'          => esc_html__( 'Leave a comment', 'pureaura' ),
		'title_reply_to'       => esc_html__( 'Leave a reply', 'pureaura' ),
		'cancel_reply_link'    => $cancel_reply,
		'label_submit'         => esc_html__( 'Post comment', 'pureaura' ),
		'comment_field'        => $comment_field,
		'fields'               => array(
			'author' => $author_field,
			'email'  => $email_field,
			'url'    => $url_field,
		),
		'comment_notes_before' => $notes_before,
		'logged_in_as'         => $logged_in_as,
		'must_log_in'          => $must_log_in,
		'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title">',
		'title_reply_after'    => '</h3>',
	);
	comment_form( $comment_form_args );
	?>
</section>
