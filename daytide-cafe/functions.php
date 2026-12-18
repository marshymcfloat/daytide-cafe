<?php
/**
 * Daytide Café theme features.
 *
 * @package Daytide_Cafe
 */
defined( 'ABSPATH' ) || exit;

function daytide_cafe_setup() {
	load_theme_textdomain( 'daytide-cafe', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 90,
			'width'       => 280,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
	add_theme_support( 'html5', array( 'gallery', 'caption', 'search-form', 'comment-form', 'comment-list', 'script', 'style' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menu( 'primary', __( 'Main navigation', 'daytide-cafe' ) );
}
add_action( 'after_setup_theme', 'daytide_cafe_setup' );

function daytide_cafe_assets() {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_style( 'daytide-cafe', get_template_directory_uri() . '/style.css', array(), $version );
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'daytide-cafe-shop', get_template_directory_uri() . '/assets/shop.css', array( 'daytide-cafe' ), $version );
	}
	wp_enqueue_script( 'daytide-cafe', get_template_directory_uri() . '/assets/navigation.js', array(), $version, true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'daytide_cafe_assets', 30 );

function daytide_cafe_shop_start() {
	echo '<main id="main" class="wrap shop-main">';
}
function daytide_cafe_shop_end() {
	echo '</main>';
}
function daytide_cafe_woo() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	add_action( 'woocommerce_before_main_content', 'daytide_cafe_shop_start', 10 );
	add_action( 'woocommerce_after_main_content', 'daytide_cafe_shop_end', 10 );
}
add_action( 'after_setup_theme', 'daytide_cafe_woo', 20 );

function daytide_cafe_fields() {
	return array(
		'eyebrow'  => array( __( 'Small heading', 'daytide-cafe' ), __( 'Coffee & brunch', 'daytide-cafe' ) ),
		'headline' => array( __( 'Main heading', 'daytide-cafe' ), __( 'Coffee by the coast', 'daytide-cafe' ) ),
		'intro'    => array( __( 'Welcome text', 'daytide-cafe' ), __( 'Small-batch coffee, warm pastries and all-day breakfast, a short stroll from the surf.', 'daytide-cafe' ), 'textarea' ),
		'art'      => array( __( 'Cover illustration or photo', 'daytide-cafe' ), '', 'image' ),
		'heading'  => array( __( 'Menu heading', 'daytide-cafe' ), __( 'At the counter', 'daytide-cafe' ) ),
		'first'    => array( __( 'First menu category', 'daytide-cafe' ), __( 'Coffee', 'daytide-cafe' ) ),
		'drinks'   => array( __( 'First menu items', 'daytide-cafe' ), __( "House espresso | 3.50 | Toffee, orange peel\nSea salt latte | 5.50 | Brown sugar, flaked sea salt\nCold brew | 4.50 | Slow steeped, served over ice", 'daytide-cafe' ), 'textarea' ),
		'second'   => array( __( 'Second menu category', 'daytide-cafe' ), __( 'Kitchen', 'daytide-cafe' ) ),
		'food'     => array( __( 'Second menu items', 'daytide-cafe' ), __( "Butter croissant | 4 | Baked fresh each morning\nSunrise bun | 8.50 | Fried egg, cheddar, chili crisp\nCoastal toast | 10 | Avocado, radish, lemon", 'daytide-cafe' ), 'textarea' ),
		'visit'    => array( __( 'Visit heading', 'daytide-cafe' ), __( 'Come by for a cup', 'daytide-cafe' ) ),
		'address'  => array( __( 'Café location', 'daytide-cafe' ), __( 'At the foot of the pier', 'daytide-cafe' ) ),
		'hours'    => array( __( 'Opening hours', 'daytide-cafe' ), __( "Monday to Friday · 7 am – 3 pm\nSaturday & Sunday · 8 am – 4 pm", 'daytide-cafe' ), 'textarea' ),
		'map'      => array( __( 'Directions URL (optional)', 'daytide-cafe' ), '', 'url' ),
		'contact'  => array( __( 'Public contact email (optional)', 'daytide-cafe' ), '', 'email' ),
	);
}
function daytide_cafe_get( $key ) {
	$fields = daytide_cafe_fields();
	return get_theme_mod( 'daytide_cafe_' . $key, $fields[ $key ][1] );
}
function daytide_cafe_controls( $customizer ) {
	$customizer->add_section(
		'daytide_cafe',
		array(
			'title'       => __( 'Café front page', 'daytide-cafe' ),
			'description' => __( 'Choose Your latest posts in Reading settings to display the café front page. The visit section is available across the site.', 'daytide-cafe' ),
			'priority'    => 30,
		)
	);
	foreach ( daytide_cafe_fields() as $key => $field ) {
		$id       = 'daytide_cafe_' . $key;
		$type     = $field[2] ?? 'text';
		$sanitize = array(
			'text'     => 'sanitize_text_field',
			'textarea' => 'sanitize_textarea_field',
			'image'    => 'esc_url_raw',
			'url'      => 'esc_url_raw',
			'email'    => 'sanitize_email',
		);
		$customizer->add_setting(
			$id,
			array(
				'default'           => $field[1],
				'sanitize_callback' => $sanitize[ $type ],
			)
		);
		$control = array(
			'label'   => $field[0],
			'section' => 'daytide_cafe',
			'type'    => $type,
		);
		if ( in_array( $key, array( 'food', 'drinks' ), true ) ) {
			$control['description'] = __( 'One item per line. Enter name | price | description. Include the currency symbol in the price if desired.', 'daytide-cafe' );
		}
		if ( 'image' === $type ) {
			$customizer->add_control( new WP_Customize_Image_Control( $customizer, $id, $control ) );
		} else {
			$customizer->add_control( $id, $control );
		}
	}
}
add_action( 'customize_register', 'daytide_cafe_controls' );

function daytide_cafe_navigation() {
	echo '<ul class="nav-links">';
	if ( 'posts' === get_option( 'show_on_front' ) ) {
		echo '<li><a href="' . esc_url( home_url( '/#cafe-menu' ) ) . '">' . esc_html__( 'Menu', 'daytide-cafe' ) . '</a></li>';
	} else {
		wp_list_pages(
			array(
				'title_li' => '',
				'depth'    => 1,
				'number'   => 4,
			)
		);
	}
	echo '<li><a href="#visit">' . esc_html__( 'Visit', 'daytide-cafe' ) . '</a></li>';
	echo '</ul>';
}
function daytide_cafe_items( $category, $content ) {
	if ( ! trim( $content ) ) {
		return; }
	echo '<section><h3>' . esc_html( $category ) . '</h3><ul>';
	foreach ( preg_split( '/\R/u', $content ) as $line ) {
		$pieces = array_map( 'trim', explode( '|', $line, 3 ) );
		if ( '' === $pieces[0] ) {
			continue; }
		echo '<li><div><strong>' . esc_html( $pieces[0] ) . '</strong><span aria-hidden="true"></span><b>' . esc_html( $pieces[1] ?? '' ) . '</b></div>';
		if ( ! empty( $pieces[2] ) ) {
			echo '<p>' . esc_html( $pieces[2] ) . '</p>'; }
		echo '</li>';
	}
	echo '</ul></section>';
}
