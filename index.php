<?php
/**
 * Fallback template: blog, archives, search and 404.
 *
 * @package NovaTech
 */

get_header();
?>
<div class="container section">
	<header class="section__header">
		<h1>
			<?php
			if ( is_404() ) {
				esc_html_e( 'Page not found', 'novatech' );
			} elseif ( is_search() ) {
				/* translators: %s: search term. */
				echo esc_html( sprintf( __( 'Search results for “%s”', 'novatech' ), get_search_query( false ) ) );
			} elseif ( is_archive() ) {
				echo wp_kses_post( get_the_archive_title() );
			} elseif ( is_home() && ! is_front_page() ) {
				echo esc_html( single_post_title( '', false ) );
			} else {
				esc_html_e( 'Latest articles', 'novatech' );
			}
			?>
		</h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="grid grid--projects">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content', 'card' );
			}
			?>
		</div>
		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'Previous', 'novatech' ),
				'next_text' => __( 'Next', 'novatech' ),
			)
		);
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing was found here. Try a search.', 'novatech' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
