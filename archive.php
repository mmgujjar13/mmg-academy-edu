<?php
/**
 * Archive template (categories, tags, dates, custom post types).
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
						<h1 class="page-title"><?php the_archive_title(); ?></h1>
						<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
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
