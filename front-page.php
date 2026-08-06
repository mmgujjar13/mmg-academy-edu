<?php
/**
 * Front page template.
 *
 * WordPress always routes the site's front page URL through this file when
 * it exists, regardless of the Settings > Reading "Front page displays"
 * choice. To respect that setting rather than silently overriding it:
 *
 * - If the site is set to show "Your latest posts", this renders the same
 *   chronological post index that index.php would show.
 * - If the site is set to show "A static page", this renders the
 *   marketing/hero layout. In that mode the main query holds the single
 *   assigned front-page Page (not recent posts), so the "Latest News"
 *   section below runs its own isolated WP_Query instead of reusing the
 *   corrupted main loop.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( 'posts' === get_option( 'show_on_front' ) ) :
	// The site owner chose "Your latest posts" — behave like index.php.
	?>
	<div class="ae-container">
		<main id="primary" class="site-main">
			<div class="site-content has-sidebar">
				<div class="content-column">

					<?php if ( have_posts() ) : ?>

						<?php while ( have_posts() ) : ?>
							<?php the_post(); ?>
							<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
						<?php endwhile; ?>

						<?php
						the_posts_pagination(
							array(
								'prev_text' => esc_html__( 'Newer', 'mmg-academy-edu' ),
								'next_text' => esc_html__( 'Older', 'mmg-academy-edu' ),
							)
						);
						?>

					<?php else : ?>
						<?php get_template_part( 'template-parts/content-none' ); ?>
					<?php endif; ?>

				</div>
				<?php get_sidebar(); ?>
			</div>
		</main>
	</div>
	<?php

else :
	// The site owner chose "A static page" — show the marketing homepage.

	$hero_title    = get_theme_mod( 'mmg_academy_edu_hero_title', esc_html__( 'Empowering Students, Grades 5 to 12', 'mmg-academy-edu' ) );
	$hero_subtitle = get_theme_mod( 'mmg_academy_edu_hero_subtitle', '' );
	$button_text   = get_theme_mod( 'mmg_academy_edu_hero_button_text', esc_html__( 'Apply for Admission', 'mmg-academy-edu' ) );
	$button_url    = get_theme_mod( 'mmg_academy_edu_hero_button_url', home_url( '/admissions/' ) );

	/**
	 * Grade bands shown on the homepage. Filterable so a child theme or a
	 * plugin can adjust grade groupings without editing the template.
	 */
	$grade_bands = apply_filters(
		'mmg_academy_edu_grade_bands',
		array(
			array(
				'grades' => esc_html__( 'Grades 5 - 6', 'mmg-academy-edu' ),
				'label'  => esc_html__( 'Upper Elementary', 'mmg-academy-edu' ),
				'text'   => esc_html__( 'Building strong foundations in literacy, math, and study skills.', 'mmg-academy-edu' ),
			),
			array(
				'grades' => esc_html__( 'Grades 7 - 8', 'mmg-academy-edu' ),
				'label'  => esc_html__( 'Middle School', 'mmg-academy-edu' ),
				'text'   => esc_html__( 'Exploring science, humanities, and electives with growing independence.', 'mmg-academy-edu' ),
			),
			array(
				'grades' => esc_html__( 'Grades 9 - 10', 'mmg-academy-edu' ),
				'label'  => esc_html__( 'Early High School', 'mmg-academy-edu' ),
				'text'   => esc_html__( 'Core academics plus first electives, clubs, and college-prep advising.', 'mmg-academy-edu' ),
			),
			array(
				'grades' => esc_html__( 'Grades 11 - 12', 'mmg-academy-edu' ),
				'label'  => esc_html__( 'Senior High School', 'mmg-academy-edu' ),
				'text'   => esc_html__( 'Advanced coursework, standardized-test prep, and college application support.', 'mmg-academy-edu' ),
			),
		)
	);
	?>

	<main id="primary" class="site-main">

		<section class="ae-hero">
			<h1><?php echo esc_html( $hero_title ); ?></h1>
			<?php if ( $hero_subtitle ) : ?>
				<p><?php echo esc_html( $hero_subtitle ); ?></p>
			<?php endif; ?>
			<?php if ( $button_text && $button_url ) : ?>
				<a class="ae-btn" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( $button_text ); ?></a>
			<?php endif; ?>
		</section>

		<?php
		// If the assigned front-page Page has editor content, show it too,
		// so editing that page in wp-admin actually changes the homepage.
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				if ( trim( get_the_content() ) ) :
					?>
					<section class="ae-container ae-front-page-content">
						<?php the_content(); ?>
					</section>
					<?php
				endif;
			endwhile;
			wp_reset_postdata();
		endif;
		?>

		<section class="ae-grades ae-container">
			<h2><?php esc_html_e( 'Academic Programs by Grade Band', 'mmg-academy-edu' ); ?></h2>
			<div class="ae-grade-grid">
				<?php foreach ( $grade_bands as $band ) : ?>
					<div class="ae-grade-card">
						<strong><?php echo esc_html( $band['grades'] ); ?></strong>
						<h3><?php echo esc_html( $band['label'] ); ?></h3>
						<p><?php echo esc_html( $band['text'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<?php
		// Isolated query for recent posts — the main query here holds the
		// static front-page Page itself, not recent posts, so it cannot be
		// reused for this section.
		$recent_news = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 4,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		?>
		<?php if ( $recent_news->have_posts() ) : ?>
			<section class="ae-latest ae-container">
				<h2 class="ae-section-title"><?php esc_html_e( 'Latest News & Announcements', 'mmg-academy-edu' ); ?></h2>
				<div class="ae-grade-grid">
					<?php
					while ( $recent_news->have_posts() ) :
						$recent_news->the_post();
						?>
						<div class="ae-grade-card">
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<div class="entry-meta"><?php echo esc_html( get_the_date() ); ?></div>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
						</div>
					<?php endwhile; ?>
				</div>
			</section>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>

		<section class="ae-cta">
			<h2><?php esc_html_e( 'Ready to Join Our Academy?', 'mmg-academy-edu' ); ?></h2>
			<p><?php esc_html_e( 'Enrollment is open for the upcoming academic year, grades 5 through 12.', 'mmg-academy-edu' ); ?></p>
			<?php if ( $button_url ) : ?>
				<a class="ae-btn" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( $button_text ); ?></a>
			<?php endif; ?>
		</section>

	</main>

	<?php
endif;

get_footer();
