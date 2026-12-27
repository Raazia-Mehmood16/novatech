<?php
/**
 * NovaTech theme functions.
 *
 * @package NovaTech
 */

defined( 'ABSPATH' ) || exit;

define( 'NOVATECH_VERSION', '1.0.0' );

if ( ! function_exists( 'novatech_setup' ) ) {
	/**
	 * Register theme supports and menus.
	 */
	function novatech_setup() {
		load_theme_textdomain( 'novatech', get_template_directory() . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support(
			'html5',
			array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
		);
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 96,
				'width'       => 320,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_image_size( 'novatech-card', 800, 500, true );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'novatech' ),
				'footer'  => __( 'Footer Menu', 'novatech' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'novatech_setup' );

/**
 * Set the content width used by embeds.
 */
function novatech_content_width() {
	$GLOBALS['content_width'] = 736;
}
add_action( 'after_setup_theme', 'novatech_content_width', 0 );

/**
 * Enqueue front-end assets.
 */
function novatech_assets() {
	wp_enqueue_style( 'novatech-style', get_stylesheet_uri(), array(), NOVATECH_VERSION );

	wp_enqueue_script( 'novatech-main', get_template_directory_uri() . '/js/main.js', array(), NOVATECH_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'novatech_assets' );

/**
 * Register footer widget areas.
 */
function novatech_widgets_init() {
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number. */
				'name'          => sprintf( __( 'Footer Column %d', 'novatech' ), $i ),
				'id'            => 'footer-' . $i,
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'novatech_widgets_init' );

/**
 * Register the Projects post type and its taxonomies.
 */
function novatech_register_projects() {
	register_post_type(
		'novatech_project',
		array(
			'labels'       => array(
				'name'          => __( 'Projects', 'novatech' ),
				'singular_name' => __( 'Project', 'novatech' ),
				'add_new_item'  => __( 'Add New Project', 'novatech' ),
				'edit_item'     => __( 'Edit Project', 'novatech' ),
				'all_items'     => __( 'All Projects', 'novatech' ),
				'view_item'     => __( 'View Project', 'novatech' ),
				'search_items'  => __( 'Search Projects', 'novatech' ),
				'not_found'     => __( 'No projects found.', 'novatech' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-portfolio',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			'rewrite'      => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
		)
	);

	$taxonomies = array(
		'novatech_category' => array( __( 'Project Categories', 'novatech' ), __( 'Project Category', 'novatech' ), 'project-category', true ),
		'novatech_tech'     => array( __( 'Technologies', 'novatech' ), __( 'Technology', 'novatech' ), 'technology', false ),
	);

	foreach ( $taxonomies as $taxonomy => $args ) {
		register_taxonomy(
			$taxonomy,
			'novatech_project',
			array(
				'labels'            => array(
					'name'          => $args[0],
					'singular_name' => $args[1],
				),
				'hierarchical'      => $args[3],
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => $args[2] ),
			)
		);
	}
}
add_action( 'init', 'novatech_register_projects' );

/**
 * Refresh permalinks once on activation so /projects/ does not 404.
 */
function novatech_flush_rewrites() {
	novatech_register_projects();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'novatech_flush_rewrites' );

/**
 * Add editable landing page text to the Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function novatech_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'novatech_landing', array( 'title' => __( 'Landing Page', 'novatech' ) ) );

	$fields = array(
		'novatech_hero_title'  => array( __( 'Hero heading', 'novatech' ), 'text', 'sanitize_text_field' ),
		'novatech_hero_text'   => array( __( 'Hero text', 'novatech' ), 'textarea', 'sanitize_textarea_field' ),
		'novatech_contact_url' => array( __( 'Contact page URL', 'novatech' ), 'url', 'esc_url_raw' ),
	);

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting( $id, array( 'sanitize_callback' => $field[2] ) );
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field[0],
				'type'    => $field[1],
				'section' => 'novatech_landing',
			)
		);
	}
}
add_action( 'customize_register', 'novatech_customize_register' );

/**
 * Fallback navigation shown until a Primary Menu is assigned.
 */
function novatech_fallback_menu() {
	$links = array(
		home_url( '/' )          => __( 'Home', 'novatech' ),
		home_url( '/#services' ) => __( 'Services', 'novatech' ),
		home_url( '/#projects' ) => __( 'Projects', 'novatech' ),
		home_url( '/#contact' )  => __( 'Contact', 'novatech' ),
	);

	echo '<ul>';
	foreach ( $links as $url => $label ) {
		printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
