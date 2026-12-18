<?php
/** @package Daytide_Cafe */
get_header();
?>
<main class="wrap page-main" id="main">
<?php
while ( have_posts() ) :
	the_post();
	?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php the_title( '<h1>', '</h1>' ); ?>
	<?php
	if ( is_single() ) :
		?>
		<p><?php the_date(); ?> · <?php the_author_posts_link(); ?></p><?php endif; ?>
	<?php
	if ( ! post_password_required() ) {
		the_post_thumbnail( 'large' ); }
	?>
<div class="entry-content">
	<?php
	the_content();
	wp_link_pages();
	?>
</div>
	<?php
	if ( is_single() ) {
		the_tags();
		the_post_navigation(); }
	?>
</article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
endwhile;
?>
</main>
<?php get_footer(); ?>
