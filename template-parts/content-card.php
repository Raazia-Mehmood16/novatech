<?php
/**
 * Card used by the landing page and archive loops.
 *
 * @package NovaTech
 */

$novatech_heading = ( isset( $args['heading'] ) && 'h3' === $args['heading'] ) ? 'h3' : 'h2';
$novatech_title   = get_the_title() ? get_the_title() : __( '(Untitled)', 'novatech' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="card__image" href="<?php echo esc_url( get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'novatech-card' ); ?>
		</a>
	<?php endif; ?>
	<div class="card__body">
		<<?php echo tag_escape( $novatech_heading ); ?>>
			<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( $novatech_title ); ?></a>
		</<?php echo tag_escape( $novatech_heading ); ?>>
		<?php if ( 'post' === get_post_type() ) : ?>
			<p class="meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<?php endif; ?>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
	</div>
</article>
