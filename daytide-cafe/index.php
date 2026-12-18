<?php
/** @package Daytide_Cafe */
get_header();
?>
<main class="wrap page-main" id="main">
<?php
if ( is_archive() ) :
	the_archive_title( '<h1>', '</h1>' );
	the_archive_description(); elseif ( is_search() ) :
		?>
<h1><?php esc_html_e( 'Search results', 'daytide-cafe' ); ?> · <?php echo esc_html( get_search_query( false ) ); ?></h1>
	<?php else : ?>
<h1><?php echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Journal', 'daytide-cafe' ) ); ?></h1>
	<?php endif; ?>
<?php get_template_part( 'post-list' ); ?>
</main>
<?php get_footer(); ?>
