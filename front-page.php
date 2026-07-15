<?php
/**
 * Front page template: hero, grade-band programs (5-12), admissions CTA.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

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

	<?php if ( have_posts() ) : ?>
		<section class="ae-latest ae-container">
			<h2 class="ae-section-title"><?php esc_html_e( 'Latest News & Announcements', 'mmg-academy-edu' ); ?></h2>
			<div class="ae-grade-grid">
				<?php
				$count = 0;
				while ( have_posts() && $count < 4 ) :
					the_post();
					$count++;
					?>
					<div class="ae-grade-card">
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<div class="entry-meta"><?php echo esc_html( get_the_date() ); ?></div>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
					</div>
				<?php endwhile; ?>
			</div>
		</section>
		<?php wp_reset_postdata(); ?>
	<?php endif; ?>

	<section class="ae-cta">
		<h2><?php esc_html_e( 'Ready to Join Our Academy?', 'mmg-academy-edu' ); ?></h2>
		<p><?php esc_html_e( 'Enrollment is open for the upcoming academic year, grades 5 through 12.', 'mmg-academy-edu' ); ?></p>
		<?php if ( $button_url ) : ?>
			<a class="ae-btn" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( $button_text ); ?></a>
		<?php endif; ?>
	</section>

</main>

<?php
get_footer();
