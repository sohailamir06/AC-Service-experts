<?php
/**
 * Home page.
 * The About section prints the front page's own editor content when it has any,
 * so the homepage intro stays editable in Pages → Home.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

get_header();
$acse = acse_business();
?>

<main id="main">

	<section class="hero" aria-labelledby="hero-title">
		<div class="hero__bg"><img src="<?php echo esc_url( $acse['hero_image'] ); ?>" alt="" width="1920" height="800" fetchpriority="high" decoding="async"></div>
		<div class="container">
			<div class="hero__content">
				<p class="eyebrow"><?php esc_html_e( 'AC Service Experts Miami Gardens', 'acserviceexperts' ); ?></p>
				<h1 class="hero__title" id="hero-title"><?php esc_html_e( 'AC Repair & Maintenance Service', 'acserviceexperts' ); ?></h1>
				<p class="hero__subtitle"><?php esc_html_e( 'Call Us:', 'acserviceexperts' ); ?> <a href="<?php echo esc_attr( acse_tel_href() ); ?>"><?php echo esc_html( $acse['phone_display'] ); ?></a></p>
				<div class="hero__actions">
					<?php acse_call_button( __( 'Call Today', 'acserviceexperts' ), 'btn btn--call btn--lg' ); ?>
					<a class="btn btn--ghost-light btn--lg" href="<?php echo esc_url( acse_quote_url() ); ?>"><?php esc_html_e( 'Get Quote', 'acserviceexperts' ); ?></a>
				</div>
				<ul class="hero__trust">
					<li><?php echo acse_icon( 'check' ); // phpcs:ignore ?> <?php esc_html_e( '24/7 Emergency Service', 'acserviceexperts' ); ?></li>
					<li><?php echo acse_icon( 'check' ); // phpcs:ignore ?> <?php esc_html_e( 'Residential & Commercial', 'acserviceexperts' ); ?></li>
					<li><?php echo acse_icon( 'check' ); // phpcs:ignore ?> <?php esc_html_e( 'All Makes & Models', 'acserviceexperts' ); ?></li>
				</ul>
			</div>
		</div>
	</section>

	<section class="offer" aria-labelledby="offer-title">
		<div class="container">
			<div class="offer__panel" data-reveal>
				<div class="offer__intro">
					<p class="eyebrow"><?php esc_html_e( 'Special Offer', 'acserviceexperts' ); ?></p>
					<h2 id="offer-title"><?php esc_html_e( 'Free Service Call', 'acserviceexperts' ); ?></h2>
					<p><?php esc_html_e( 'Get a free service call with any repair during normal business hours. Not valid with any other offer.', 'acserviceexperts' ); ?></p>
					<?php acse_call_button( __( 'Call Today', 'acserviceexperts' ) ); ?>
				</div>
				<ul class="offer__cards">
					<?php foreach ( $acse['offers'] as $acse_file => $acse_alt ) : ?>
						<li><a class="offer-card" href="<?php echo esc_attr( acse_tel_href() ); ?>"><img src="<?php echo esc_url( acse_asset( 'images/offers/' . $acse_file ) ); ?>" alt="<?php echo esc_attr( $acse_alt ); ?>" width="300" height="225" loading="lazy" decoding="async"></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<section class="section" aria-labelledby="about-title">
		<div class="container split about">
			<div class="about__text" data-reveal>
				<p class="eyebrow"><?php esc_html_e( 'About Us', 'acserviceexperts' ); ?></p>
				<h2 id="about-title"><?php esc_html_e( 'AC Service Experts Miami Gardens', 'acserviceexperts' ); ?></h2>
				<div class="prose">
					<?php
					$acse_intro = '';
					if ( is_page() && have_posts() ) { // Static front page: use its editor content.
						the_post();
						$acse_intro = trim( get_the_content() ) ? apply_filters( 'the_content', get_the_content() ) : '';
					}
					if ( $acse_intro ) {
						echo $acse_intro; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					} else {
						echo '<p class="lead">' . esc_html__( 'AC Service Experts is a customer-oriented company that gives quality solutions for residential and commercial AC systems. Our AC repair service operates in South Florida and helps the customer in fixing the AC malfunctioning.', 'acserviceexperts' ) . '</p>';
						echo '<p>' . esc_html__( 'Our AC repair service in Miami Gardens provides latest and standard air conditioning repair services. We deal in offering services to all makes and models of the air conditioner. We also operate 24/7 emergency AC service in Miami Gardens round the clock.', 'acserviceexperts' ) . '</p>';
					}
					?>
				</div>
				<div class="about__actions">
					<a class="btn btn--primary" href="<?php echo esc_url( acse_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About Us', 'acserviceexperts' ); ?> <?php echo acse_icon( 'arrow' ); // phpcs:ignore ?></a>
					<a class="btn btn--outline" href="<?php echo esc_attr( acse_tel_href() ); ?>"><?php echo acse_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( $acse['phone_display'] ); ?></a>
				</div>
			</div>
			<div class="about__aside" data-reveal>
				<figure class="about__media">
					<img src="<?php echo esc_url( $acse['about_image'] ); ?>" alt="<?php echo esc_attr( $acse['about_alt'] ); ?>" width="520" height="390" loading="lazy" decoding="async">
					<figcaption class="about__badge"><strong><?php echo esc_html( $acse['years'] ); ?></strong><span><?php echo wp_kses( __( 'Years of<br>experience', 'acserviceexperts' ), array( 'br' => array() ) ); ?></span></figcaption>
				</figure>
				<ul class="feature-list feature-list--cards">
					<li class="feature">
						<span class="feature__icon"><?php echo acse_icon( 'clock' ); // phpcs:ignore ?></span>
						<div><h3 class="feature__title"><?php esc_html_e( '24/7 Emergency Service', 'acserviceexperts' ); ?></h3><p class="feature__text"><?php esc_html_e( 'Call anytime, day or night.', 'acserviceexperts' ); ?></p></div>
					</li>
					<li class="feature">
						<span class="feature__icon"><?php echo acse_icon( 'home' ); // phpcs:ignore ?></span>
						<div><h3 class="feature__title"><?php esc_html_e( 'Residential & Commercial', 'acserviceexperts' ); ?></h3><p class="feature__text"><?php esc_html_e( 'AC service for homes and businesses.', 'acserviceexperts' ); ?></p></div>
					</li>
					<li class="feature">
						<span class="feature__icon"><?php echo acse_icon( 'tools' ); // phpcs:ignore ?></span>
						<div><h3 class="feature__title"><?php esc_html_e( 'All Makes & Models', 'acserviceexperts' ); ?></h3><p class="feature__text"><?php esc_html_e( 'Experienced technicians for every brand.', 'acserviceexperts' ); ?></p></div>
					</li>
				</ul>
			</div>
		</div>
	</section>

	<section class="section section--alt" id="services" aria-labelledby="services-title">
		<div class="container">
			<div class="section-head" data-reveal>
				<p class="eyebrow"><?php esc_html_e( 'Our Services', 'acserviceexperts' ); ?></p>
				<h2 id="services-title"><?php esc_html_e( 'What We Do', 'acserviceexperts' ); ?></h2>
				<p><?php esc_html_e( 'AC Service Experts Miami Gardens offers several services. You can pick the service as per your requirement and call us for assistance anytime, 24/7.', 'acserviceexperts' ); ?></p>
			</div>
			<ul class="grid grid--3">
				<?php foreach ( $acse['services'] as $acse_slug => $acse_service ) : ?>
					<li data-reveal>
						<article class="service-card">
							<span class="icon-badge"><img src="<?php echo esc_url( acse_asset( 'images/services/' . $acse_service[1] ) ); ?>" alt="" width="40" height="40" loading="lazy" decoding="async"></span>
							<h3 class="service-card__title"><a href="<?php echo esc_url( acse_page_url( $acse_slug ) ); ?>"><?php echo esc_html( $acse_service[0] . ' ' . __( 'Miami Gardens', 'acserviceexperts' ) ); ?></a></h3>
							<p class="service-card__text"><?php echo esc_html( $acse_service[2] ); ?></p>
							<span class="service-card__more" aria-hidden="true"><?php esc_html_e( 'Learn More', 'acserviceexperts' ); ?> <?php echo acse_icon( 'arrow' ); // phpcs:ignore ?></span>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="section" aria-labelledby="free-quote-title">
		<div class="container">
			<?php get_template_part( 'template-parts/free-quote' ); ?>
		</div>
	</section>

	<?php
	$acse_posts = new WP_Query(
		array(
			'posts_per_page'      => 4,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $acse_posts->have_posts() ) :
		?>
		<section class="section section--tint" aria-labelledby="blog-title">
			<div class="container">
				<div class="section-head" data-reveal>
					<p class="eyebrow"><?php esc_html_e( 'Latest Articles', 'acserviceexperts' ); ?></p>
					<h2 id="blog-title"><?php esc_html_e( 'From Our Blog', 'acserviceexperts' ); ?></h2>
				</div>
				<ul class="grid grid--4">
					<?php
					while ( $acse_posts->have_posts() ) :
						$acse_posts->the_post();
						?>
						<li data-reveal><?php get_template_part( 'template-parts/post-card', null, array( 'heading_level' => 3 ) ); ?></li>
					<?php endwhile; ?>
				</ul>
				<p class="section-foot"><a class="btn btn--outline" href="<?php echo esc_url( acse_blog_url() ); ?>"><?php esc_html_e( 'View All Articles', 'acserviceexperts' ); ?> <?php echo acse_icon( 'arrow' ); // phpcs:ignore ?></a></p>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	endif;
	?>

	<section class="section" id="contact" aria-labelledby="contact-title">
		<div class="container">
			<div class="section-head" data-reveal>
				<p class="eyebrow"><?php esc_html_e( 'Get In Touch', 'acserviceexperts' ); ?></p>
				<h2 id="contact-title"><?php esc_html_e( 'Contact Us', 'acserviceexperts' ); ?></h2>
			</div>
			<?php get_template_part( 'template-parts/contact-block' ); ?>
		</div>
	</section>

</main>

<?php
get_footer();
