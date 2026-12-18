<?php
/** @package Daytide_Cafe */
if ( ! is_home() ) {
	get_template_part( 'page' );
	return;
}
if ( is_paged() ) {
	get_template_part( 'index' );
	return;
}
get_header();
$daytide_cafe_heading = daytide_cafe_get( 'headline' );
$daytide_cafe_art     = daytide_cafe_get( 'art' );
?>
<main id="main">
<section class="wrap cafe-hero">
<div class="welcome">
<p class="kicker"><?php echo esc_html( daytide_cafe_get( 'eyebrow' ) ); ?></p>
<h1><?php echo esc_html( $daytide_cafe_heading ? $daytide_cafe_heading : get_bloginfo( 'name' ) ); ?></h1>
<p class="intro"><?php echo esc_html( daytide_cafe_get( 'intro' ) ); ?></p>
<div class="actions"><a class="cafe-button" href="#cafe-menu"><?php esc_html_e( 'See the menu', 'daytide-cafe' ); ?> <span aria-hidden="true">↓</span></a><a href="#visit"><?php esc_html_e( 'Hours & location', 'daytide-cafe' ); ?></a></div>
</div>
<div class="cafe-print"><img fetchpriority="high" width="1254" height="1254" src="<?php echo esc_url( $daytide_cafe_art ? $daytide_cafe_art : get_theme_file_uri( 'assets/breakfast.webp' ) ); ?>" alt="<?php echo $daytide_cafe_art ? '' : esc_attr__( 'A coffee and croissant by the ocean at sunrise', 'daytide-cafe' ); ?>"></div>
</section>
<div class="checks" aria-hidden="true"></div>
<section id="cafe-menu" class="wrap counter">
<h2><?php echo esc_html( daytide_cafe_get( 'heading' ) ); ?></h2>
<div class="counter-cols">
<?php daytide_cafe_items( daytide_cafe_get( 'first' ), daytide_cafe_get( 'drinks' ) ); ?>
<?php daytide_cafe_items( daytide_cafe_get( 'second' ), daytide_cafe_get( 'food' ) ); ?>
</div>
<?php if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 && 'publish' === get_post_status( wc_get_page_id( 'shop' ) ) ) : ?>
<a class="cafe-button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse the shop', 'daytide-cafe' ); ?> ↗</a>
<?php endif; ?>
</section>
<?php if ( have_posts() ) : ?>
<section class="journal wrap"><h2><?php esc_html_e( 'Journal', 'daytide-cafe' ); ?></h2>
	<?php get_template_part( 'post-list' ); ?></section>
<?php endif; ?>
</main>
<?php get_footer(); ?>
