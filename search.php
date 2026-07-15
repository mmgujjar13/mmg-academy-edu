<?php
/**
 * Search results template.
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
					<header class="page-header">
						<h1 class="page-title">
							<?php
							printf(
								/* translators: %s: search query. */
								esc_html__( 'Search Results for: %s', 'mmg-academy-edu' ),
								'<span>' . esc_html( get_search_query() ) . '</span>'
							);
							?>
						</h1>
					</header>

					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					endwhile;

					the_posts_pagination();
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
get_footer();
