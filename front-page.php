<?php
/**
 * Landing page.
 *
 * @package NovaTech
 */

get_header();

$novatech_title   = get_theme_mod( 'novatech_hero_title' );
$novatech_text    = get_theme_mod( 'novatech_hero_text' );
$novatech_contact = get_theme_mod( 'novatech_contact_url' );

$novatech_title   = $novatech_title ? $novatech_title : __( 'Software that ships, and keeps running.', 'novatech' );
$novatech_text    = $novatech_text ? $novatech_text : __( 'NovaTech designs, builds and maintains SaaS products for teams that need to launch soon and grow without rewrites.', 'novatech' );
$novatech_contact = $novatech_contact ? $novatech_contact : home_url( '/contact/' );

$novatech_services = apply_filters(
	'novatech_services',
	array(
		array( __( 'SaaS product development', 'novatech' ), __( 'From first prototype to a billing-ready product, built in short releases you can test.', 'novatech' ) ),
		array( __( 'Web and API engineering', 'novatech' ), __( 'Fast front ends and documented APIs that connect to the tools you already use.', 'novatech' ) ),
		array( __( 'UI and UX design', 'novatech' ), __( 'Clear interfaces and accessible flows, designed with the people who will use them.', 'novatech' ) ),
		array( __( 'Cloud and DevOps', 'novatech' ), __( 'Automated deployments, monitoring and backups so releases stay uneventful.', 'novatech' ) ),
		array( __( 'Security reviews', 'novatech' ), __( 'Practical checks of authentication, data handling and dependencies, with fixes.', 'novatech' ) ),
		array( __( 'AI integration', 'novatech' ), __( 'Search, summaries and automation added where they save your users real time.', 'novatech' ) ),
	)
);
?>

<section class="hero">
	<div class="container">
		<div class="hero__content">
			<h1><?php echo esc_html( $novatech_title ); ?></h1>
			<p><?php echo esc_html( $novatech_text ); ?></p>
			<div class="actions">
				<a class="button button--signal" href="<?php echo esc_url( $novatech_contact ); ?>"><?php esc_html_e( 'Start a project', 'novatech' ); ?></a>
				<a class="button button--ghost" href="#projects"><?php esc_html_e( 'See our work', 'novatech' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section id="services" class="section">
	<div class="container">
		<div class="section__header">
			<h2><?php esc_html_e( 'What we do', 'novatech' ); ?></h2>
		</div>
		<div class="grid">
			<?php foreach ( $novatech_services as $novatech_service ) : ?>
				<article class="service">
					<h3><?php echo esc_html( $novatech_service[0] ); ?></h3>
					<p><?php echo esc_html( $novatech_service[1] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="projects" class="section section--surface">
	<div class="container">
		<div class="section__header">
			<h2><?php esc_html_e( 'Latest projects', 'novatech' ); ?></h2>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'novatech_project' ) ); ?>"><?php esc_html_e( 'View all projects', 'novatech' ); ?></a>
		</div>

		<?php
		$novatech_projects = new WP_Query(
			array(
				'post_type'           => 'novatech_project',
				'posts_per_page'      => 3,
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			)
		);
		?>

		<?php if ( $novatech_projects->have_posts() ) : ?>
			<div class="grid grid--projects">
				<?php
				while ( $novatech_projects->have_posts() ) {
					$novatech_projects->the_post();
					get_template_part( 'template-parts/content', 'card', array( 'heading' => 'h3' ) );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'No projects yet. Add one under Projects in the WordPress dashboard.', 'novatech' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section id="contact" class="section cta">
	<div class="container">
		<h2><?php esc_html_e( 'Tell us what you are building', 'novatech' ); ?></h2>
		<p><?php esc_html_e( 'Send a short description and we will reply with questions, a rough timeline and next steps.', 'novatech' ); ?></p>
		<div class="actions" style="justify-content: center;">
			<a class="button button--signal" href="<?php echo esc_url( $novatech_contact ); ?>"><?php esc_html_e( 'Contact us', 'novatech' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
