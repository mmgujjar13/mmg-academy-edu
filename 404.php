<?php
/**
 * 404 error template.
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
		<section class="ae-card" style="text-align:center; padding:60px 20px;">
			<h1><?php esc_html_e( 'Page Not Found', 'mmg-academy-edu' ); ?></h1>
			<p><?php esc_html_e( 'The page you are looking for could not be found. Try a search below.', 'mmg-academy-edu' ); ?></p>
			<?php get_search_form(); ?>
		</section>
	</main>
</div>

<?php
get_footer();
