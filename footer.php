<?php
/**
 * Site footer.
 *
 * @package NovaTech
 */

?>
</main>

<footer class="site-footer">
	<div class="container grid">
		<?php for ( $novatech_i = 1; $novatech_i <= 3; $novatech_i++ ) : ?>
			<div class="site-footer__column">
				<?php if ( is_active_sidebar( 'footer-' . $novatech_i ) ) : ?>
					<?php dynamic_sidebar( 'footer-' . $novatech_i ); ?>
				<?php elseif ( 1 === $novatech_i ) : ?>
					<h2 class="widget-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
					<p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
				<?php elseif ( 2 === $novatech_i && has_nav_menu( 'footer' ) ) : ?>
					<nav aria-label="<?php esc_attr_e( 'Footer', 'novatech' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
								'depth'          => 1,
							)
						);
						?>
					</nav>
				<?php endif; ?>
			</div>
		<?php endfor; ?>
	</div>

	<div class="container site-footer__bottom">
		&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?>.
		<?php esc_html_e( 'All rights reserved.', 'novatech' ); ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
