<?php
/**
 * Template part: displayed when no posts are found.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="ae-card">
	<h1><?php esc_html_e( 'Nothing Found', 'mmg-academy-edu' ); ?></h1>

	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'Sorry, no results matched your search. Try different keywords.', 'mmg-academy-edu' ); ?></p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No content has been published here yet. Please check back soon.', 'mmg-academy-edu' ); ?></p>
	<?php endif; ?>
</section>
