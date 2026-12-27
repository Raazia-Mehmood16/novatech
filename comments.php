<?php
/**
 * Comments list and form.
 *
 * @package NovaTech
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2><?php esc_html_e( 'Comments', 'novatech' ); ?></h2>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol' ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() ) : ?>
		<p><?php esc_html_e( 'Comments are closed.', 'novatech' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
