<?php
/**
 * Site header.
 *
 * @package NovaTech
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php echo esc_attr( get_bloginfo( 'charset' ) ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'novatech' ); ?></a>

<header class="site-header">
	<div class="container site-header__inner">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
		<?php endif; ?>

		<button class="menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">
			<?php esc_html_e( 'Menu', 'novatech' ); ?>
		</button>

		<nav id="site-navigation" class="main-nav" aria-label="<?php esc_attr_e( 'Primary', 'novatech' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => 'novatech_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="content" tabindex="-1">
