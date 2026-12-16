<?php
/**
 * Native comments and reply form.
 *
 * @package Grayboy
 */

if ( post_password_required() || ( ! have_comments() && ! comments_open() ) ) {
	return;
}
?>
<section id="comments" class="comments" aria-label="<?php esc_attr_e( 'Comments', 'grayboy' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2><?php esc_html_e( 'Comments', 'grayboy' ); ?></h2>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 0 ) ); ?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
