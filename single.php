<?php
/**
 * Single post and single project.
 *
 * @package NovaTech
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'container narrow section entry' ); ?>>
		<header>
			<h1><?php echo esc_html( get_the_title() ); ?></h1>

			<?php if ( 'post' === get_post_type() ) : ?>
				<p class="meta">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>,
					<?php echo esc_html( get_the_author() ); ?>
				</p>
			<?php endif; ?>

			<?php
			$novatech_taxonomies = 'novatech_project' === get_post_type() ? array( 'novatech_category', 'novatech_tech' ) : array( 'category', 'post_tag' );

			foreach ( $novatech_taxonomies as $novatech_taxonomy ) {
				$novatech_terms = get_the_term_list( get_the_ID(), $novatech_taxonomy, '', ', ' );
				if ( $novatech_terms && ! is_wp_error( $novatech_terms ) ) {
					$novatech_object = get_taxonomy( $novatech_taxonomy );
					echo '<p class="meta">' . esc_html( $novatech_object->labels->name ) . ': ' . wp_kses_post( $novatech_terms ) . '</p>';
				}
			}
			?>
		</header>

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
		the_post_navigation(
			array(
				'prev_text' => __( 'Previous: %title', 'novatech' ),
				'next_text' => __( 'Next: %title', 'novatech' ),
			)
		);

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
endwhile;

get_footer();
