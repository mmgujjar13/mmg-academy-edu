<?php
/**
 * Sidebar template.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'mmg-academy-edu' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
