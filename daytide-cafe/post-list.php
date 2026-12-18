<?php
/** @package Daytide_Cafe */
if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		$daytide_cafe_post_title = get_the_title();
		?>
	<article <?php post_class( 'cafe-story' ); ?>>
		<?php
		if ( has_post_thumbnail() && ! post_password_required() ) {
			the_post_thumbnail( 'medium_large' ); }
		?>
	<div><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
	<h3><a href="<?php the_permalink(); ?>"><?php echo esc_html( $daytide_cafe_post_title ? $daytide_cafe_post_title : __( 'Read the post', 'daytide-cafe' ) ); ?></a></h3>
		<?php the_excerpt(); ?></div></article>
		<?php
	endwhile;
	the_posts_pagination();
else :
	?>
	<p><?php esc_html_e( 'Nothing here yet. Try a different search.', 'daytide-cafe' ); ?></p>
	<?php get_search_form(); ?>
<?php endif; ?>
