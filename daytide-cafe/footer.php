<?php
/** @package Daytide_Cafe */
?>
<footer id="visit" class="visit">
<div class="wrap visit-inner"><div>
<h2><?php echo esc_html( daytide_cafe_get( 'visit' ) ); ?></h2>
<p><?php echo esc_html( daytide_cafe_get( 'address' ) ); ?></p>
<?php
if ( daytide_cafe_get( 'map' ) ) :
	?>
	<a href="<?php echo esc_url( daytide_cafe_get( 'map' ) ); ?>"><?php esc_html_e( 'Get directions', 'daytide-cafe' ); ?> ↗</a><?php endif; ?>
</div><div>
<p><?php echo nl2br( esc_html( daytide_cafe_get( 'hours' ) ) ); ?></p>
<?php
if ( daytide_cafe_get( 'contact' ) ) :
	?>
	<a href="mailto:<?php echo esc_attr( daytide_cafe_get( 'contact' ) ); ?>"><?php echo esc_html( daytide_cafe_get( 'contact' ) ); ?></a><?php endif; ?>
</div></div>
<div class="wrap colophon"><span>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></span><?php the_privacy_policy_link(); ?><a href="#main"><?php esc_html_e( 'Back to top', 'daytide-cafe' ); ?> ↑</a></div>
</footer>
<?php wp_footer(); ?>
</body></html>
