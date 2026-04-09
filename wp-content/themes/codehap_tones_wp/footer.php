<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package codehap_tones_wp
 */

?>


<div class="tagsCodehapBox">
<h2>Tags</h2>
<ul class="tagsCodehap">
    <?php
    $tags = get_tags();
    if ( $tags ) :
        foreach ( $tags as $tag ) : ?>
            <li><a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" title="<?php echo esc_attr( $tag->name ); ?>"><?php echo esc_html(ucwords($tag->name) ); ?></a></li>
        <?php endforeach; ?>
    <?php endif; ?>
</ul></div>



</div>

	<footer id="colophon" class="site-footer">
		<div class="site-info">

			<?=$_SERVER['HTTP_HOST']?> © <?=date('Y')?> All rights reserved

			
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>