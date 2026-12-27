<?php
/**
 * Static page.
 *
 * @package NovaTech
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'container narrow section entry' ); ?>>
		<h1><?php echo esc_html( get_the_title() ); ?></h1>

		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'large', array( 'class' => 'entry__image' ) ); ?>
		<?php endif; ?>

		<div class="entry__content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
endwhile;

get_footer();
