<?php
/**
 * Static page template.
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
		<div class="site-content <?php echo is_active_sidebar( 'sidebar-1' ) ? 'has-sidebar' : ''; ?>">
			<div class="content-column">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content-page' );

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
