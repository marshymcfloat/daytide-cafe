<?php
/** @package Daytide_Cafe */
if ( post_password_required() ) {
	return; }
?>
<section id="comments" class="comments-area">
<?php if ( have_comments() ) : ?>
<h2><?php esc_html_e( 'Comments', 'daytide-cafe' ); ?></h2>
<ol>
	<?php
	wp_list_comments(
		array(
			'style'       => 'ol',
			'avatar_size' => 42,
		)
	);
	?>
	</ol>
	<?php
	the_comments_navigation();
endif;
comment_form();
?>
</section>
