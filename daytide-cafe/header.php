<?php
/** @package Daytide_Cafe */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip" href="#main"><?php esc_html_e( 'Skip to content', 'daytide-cafe' ); ?></a>
<header class="mast">
<div class="wrap mast-inner">
<?php
if ( has_custom_logo() ) :
	the_custom_logo();
else :
	$daytide_cafe_title = get_bloginfo( 'name' );
	?>
<a class="cafe-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $daytide_cafe_title ? $daytide_cafe_title : __( 'Daytide Café', 'daytide-cafe' ) ); ?></a>
<?php endif; ?>
<button type="button" class="nav-toggle" hidden aria-expanded="false" aria-controls="cafe-nav"><?php esc_html_e( 'Explore', 'daytide-cafe' ); ?><span aria-hidden="true"></span></button>
<nav id="cafe-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'daytide-cafe' ); ?>">
<?php
wp_nav_menu(
	array(
		'theme_location' => 'primary',
		'depth'          => 1,
		'container'      => false,
		'menu_class'     => 'nav-links',
		'fallback_cb'    => 'daytide_cafe_navigation',
	)
);
?>
<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
	<?php
	foreach ( array(
		'shop' => __( 'Shop', 'daytide-cafe' ),
		'cart' => __( 'Cart', 'daytide-cafe' ),
	) as $key => $label ) :
		?>
		<?php if ( wc_get_page_id( $key ) > 0 && 'publish' === get_post_status( wc_get_page_id( $key ) ) ) : ?>
<a class="nav-<?php echo esc_attr( $key ); ?>" href="<?php echo esc_url( wc_get_page_permalink( $key ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php
	endif;
endforeach;
endif;
?>
</nav>
</div>
</header>
