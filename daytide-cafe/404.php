<?php
/** @package Daytide_Cafe */
get_header();
?>
<main id="main" class="wrap page-main">
<h1><?php esc_html_e( 'Page not found', 'daytide-cafe' ); ?></h1>
<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back home', 'daytide-cafe' ); ?></a></p>
<?php get_search_form(); ?>
</main>
<?php get_footer(); ?>
