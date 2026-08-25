<?php
/**
 * Single post template.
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
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', get_post_type() );

					the_post_navigation(
						array(
							'prev_text' => '&larr; %title',
							'next_text' => '%title &rarr;',
						)
					);

					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
				endwhile;
				?>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</main>
</div>

<?php
get_footer();
