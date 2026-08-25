<?php
/**
 * Template part: single post / listing entry.
 *
 * @package MMG_Academy_Edu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ae-card' ); ?>>

	<?php if ( has_post_thumbnail() && ! is_singular() ) : ?>
		<a href="<?php the_permalink(); ?>" class="post-thumbnail">
			<?php the_post_thumbnail( 'mmg-academy-edu-card' ); ?>
		</a>
	<?php elseif ( has_post_thumbnail() ) : ?>
		<div class="post-thumbnail"><?php the_post_thumbnail( 'large' ); ?></div>
	<?php endif; ?>

	<header class="entry-header">
		<?php
		if ( is_singular() ) {
			the_title( '<h1 class="entry-title">', '</h1>' );
		} else {
			the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
		}
		?>
		<div class="entry-meta">
			<?php
			printf(
				/* translators: 1: post date, 2: author name. */
				esc_html__( 'Posted on %1$s by %2$s', 'mmg-academy-edu' ),
				esc_html( get_the_date() ),
				esc_html( get_the_author() )
			);
			?>
		</div>
	</header>

	<div class="entry-content">
		<?php
		if ( is_singular() ) {
			the_content();
		} else {
			the_excerpt();
		}

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'mmg-academy-edu' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<?php if ( is_singular() && has_tag() ) : ?>
		<footer class="entry-footer">
			<?php
			echo get_the_tag_list(
				'<span class="tags-links">' . esc_html__( 'Tagged: ', 'mmg-academy-edu' ),
				', ',
				'</span>'
			);
			?>
		</footer>
	<?php endif; ?>

</article>
