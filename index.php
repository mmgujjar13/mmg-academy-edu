<?php
/**
 * Default template: blog listing / fallback.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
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

					<?php the_posts_pagination(
						array(
							'prev_text' => esc_html__( 'Newer', 'mmg-academy-edu' ),
							'next_text' => esc_html__( 'Older', 'mmg-academy-edu' ),
						)
					); ?>

				<?php else : ?>

					<?php get_template_part( 'template-parts/content-none' ); ?>

				<?php endif; ?>

			</div>
			<?php get_sidebar(); ?>
		</div>
	</main>
</div>

<?php
get_footer();
