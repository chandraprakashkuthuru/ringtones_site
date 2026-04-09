<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package codehap_tones_wp
 */

get_header();
?>




<?php echo get_option('codehap_homeInfo'); ?>


    



	<main id="primary" class="site-main">

		<?php
		if ( have_posts() ) :

			if ( is_home() && ! is_front_page() ) :
				?>
				<header>
					<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
				</header>
				<?php
			endif;

			/* Start the Loop */
			echo'<div class="ringtones">';
			while ( have_posts() ) :
				the_post();

				/*
				 * Include the Post-Type-specific template for the content.
				 * If you want to override this in a child theme, then include a file
				 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
				 */
				get_template_part( 'template-parts/content', get_post_type() );

			endwhile;
			echo'</div>';
			//the_posts_navigation();

		  codehap_pagination();  

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<h2 class="codehap_H2">Populer RingTones</h2>

<?php
$popularpostbyview = array(
    'meta_key'  => 'views_count', // set custom meta key
    'orderby'    => 'meta_value_num',
    'order'      => 'DESC',
    'posts_per_page' => 4
);
 
// Invoke the query
$prime_posts = new WP_Query( $popularpostbyview );
 
if ( $prime_posts->have_posts() ) :?>
    <div class="ringtones">
        <?php
            while ( $prime_posts->have_posts() ) : $prime_posts->the_post();
            ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
   
   <div class="details" data-id="<?php the_ID(); ?>" data-hash="<?=get_post_meta($post->ID, 'mp3_url', true)?>">
     
      <div class="content">
         <div class="button player loader" duration="<?=get_post_meta($post->ID, 'duration', true)?>">
            <svg class="icon icon-play">
               <use xlink:href="#icon-play"></use>
            </svg>
         </div>
      </div>
      <div class="data">
         <a class="meta" href="<?=esc_url( get_permalink() )?> ">
         <div class="title">
         <?=the_title()?>          
         </div>

         <div class="info">
          <?=get_post_meta($post->ID, 'duration', true)?> Sec
         </div>
         </a>
      </div>

   </div>

   <div class="tags">
      <?php 
         $tags_list = get_the_tag_list( '', esc_html_x( ' ', 'list item separator', 'codehap_tones_wp' ) );
         if ( $tags_list ) {
         /* translators: 1: list of tags. */
         printf( '<span class="tags-links">' . esc_html__( '%1$s', 'codehap_tones_wp' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
         }?>
   </div>


  

  <div class="bottom-wrap">
   
   <div class="share-button" data-share-url="<?=esc_url( get_permalink() )?>" data-share-title="<?=the_title()?>">
      <svg width="56" height="56" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" version="1.1" preserveAspectRatio="xMinYMin">
         <use xlink:href="#img-share"></use>
      </svg>
   </div>

   <div class="download-button">
      <svg width="56" height="56" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" version="1.1" preserveAspectRatio="xMinYMin">
         <use xlink:href="#img-download"></use>
      </svg>
   </div>

</div>





</article>
 <?php
            endwhile;
            wp_reset_postdata();
        ?>
    </div>
<?php 
endif;
?>

<?php
get_sidebar();
get_footer();
