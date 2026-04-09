<?php
   /**
    * Template part for displaying posts
    *
    * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
    *
    * @package codehap_tones_wp
    */
   
   ?>
<div class="CODEHAP_main_content">
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
   <header class="entry-header">
      <div class="entry-codehap">
         <?php
            $categories_list = get_the_category_list( esc_html__( ', ', 'codehap_tones_wp' ) );
            	if ( $categories_list ) {
            		/* translators: 1: list of categories. */
            		printf( '<span class="cat-links"><svg width="25" height="25" fill="#fff" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 122.88 122.88" style="enable-background:new 0 0 122.88 122.88" xml:space="preserve">
                   <use xlink:href="#img-folder"></use>
                </svg>' . esc_html__( '%1$s', 'codehap_tones_wp' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            	}
            
            
            echo '<span class="dur"><svg width="12" height="12" fill="#fff" xmlns="http://www.w3.org/2000/svg" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd" clip-rule="evenodd" viewBox="0 0 469 511.83">
                   <use xlink:href="#img-clock"></use>
                </svg>   ' . get_post_meta($post->ID, 'mp3_duration', true).' Sec 
            
            &nbsp;&nbsp;
            
            
            <svg id="Layer_1" width="11" height="11" fill="#fff" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 122.61 122.88"><title>update</title><path d="M111.9,61.57a5.36,5.36,0,0,1,10.71,0A61.3,61.3,0,0,1,17.54,104.48v12.35a5.36,5.36,0,0,1-10.72,0V89.31A5.36,5.36,0,0,1,12.18,84H40a5.36,5.36,0,1,1,0,10.71H23a50.6,50.6,0,0,0,88.87-33.1ZM106.6,5.36a5.36,5.36,0,1,1,10.71,0V33.14A5.36,5.36,0,0,1,112,38.49H84.44a5.36,5.36,0,1,1,0-10.71H99A50.6,50.6,0,0,0,10.71,61.57,5.36,5.36,0,1,1,0,61.57,61.31,61.31,0,0,1,91.07,8,61.83,61.83,0,0,1,106.6,20.27V5.36Z"/></svg>   ' . get_post_meta($post->ID, 'views_count', true).' Views 
            
            
                </span> </div>'; 
            
            
            if ( is_singular() ) :
            	the_title( '<h1 class="entry-title">', '</h1>' );
            else :
            	the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
            endif;
            codehap_set_post_views(get_the_ID())
            ?>
         <div data-id="<?php the_ID(); ?>" data-hash="<?=get_post_meta($post->ID, 'mp3_url', true)?>">
            <div class="content2">
               <div class="button player loader" duration="<?=get_post_meta($post->ID, 'duration', true)?>">
                  <svg class="icon icon-play">
                     <use xlink:href="#icon-play"></use>
                  </svg>
               </div>
            </div>
         </div>
         <?php
            if ( 'post' === get_post_type() ) :
            	?>
         <div id="info-codehap">
            Preview & download ringtones. 500.000+ high quality mp3 and m4r ringtones for download.
            No Catch, No Cost, No Fees. <strong><?=the_title()?></strong> for free to personolize your iPhone or Android device.
            Start your search now and free your Mobile Phone in category <strong>Ringtone</strong>
         </div>
      </div>
      <div class="CodeHapINFo">
         <div class="entry-codehap">
            <div class="entry-meta">
               <?php
                  codehap_tones_wp_posted_by();
                  echo'<br>';
                  codehap_tones_wp_posted_on();
                  ?>
            </div>
            <!-- .entry-meta -->
            <div class="entry-buttons">
               <div class="info" onclick="codeHap_INFO_Function()">
                  <svg width="30" height="30" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 122.88 122.88" style="enable-background:new 0 0 122.88 122.88" xml:space="preserve">
                     <use xlink:href="#img-info"></use>
                  </svg>
               </div>
               <div class="info" onclick="codeHap_POST_Function()">
                  <svg width="30" height="30" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 122.88 122.88" style="enable-background:new 0 0 122.88 122.88" xml:space="preserve">
                     <use xlink:href="#img-post"></use>
                  </svg>
               </div>
               <div class="info c_share" data-share-url="<?=esc_url( get_permalink() )?>" data-share-title="<?=the_title()?>">
                  <svg width="30" height="30" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" version="1.1" preserveAspectRatio="xMinYMin">
                     <use xlink:href="#img-share"></use>
                  </svg>
               </div>
            </div>
         </div>

         <?php endif; ?>
   </header>
   <!-- .entry-header -->
   <?php codehap_tones_wp_post_thumbnail(); ?>
   <div class="entry-content" id="codehapPost"> <div class="CodeHapcontent">
   <?php
      the_content(
      	sprintf(
      		wp_kses(
      			/* translators: %s: Name of current post. Only visible to screen readers */
      			__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'codehap_tones_wp' ),
      			array(
      				'span' => array(
      					'class' => array(),
      				),
      			)
      		),
      		wp_kses_post( get_the_title() )
      	)
      );
      
      wp_link_pages(
      	array(
      		'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'codehap_tones_wp' ),
      		'after'  => '</div>',
      	)
      );
      ?></div>
   </div><!-- .entry-content -->
   </div>
   <div class="CodeHaptags">
      <?php 
         $tags_list = get_the_tag_list( '', esc_html_x( ' ', 'list item separator', 'codehap_tones_wp' ) );
         if ( $tags_list ) {
         /* translators: 1: list of tags. */
         printf( '<span class="tags-links">' . esc_html__( '%1$s', 'codehap_tones_wp' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
         }?>
   </div>
   <div class="CodeHapDmca">
      Copyright/DMCA: We DO NOT own any copyrights of this ringtone. This <span><?=the_title()?></span> tone was either uploaded by our users <span>@<?=get_the_author()?></span> or it must be readily available on various places on public domains as FREE download. If you want this <span><?=the_title()?></span> tone to be removed or if it is copyright infringement, do drop us an email at <span><?=get_the_author()?>@<?=$_SERVER['HTTP_HOST']?></span> and this will be taken down within 24 hours!
   </div>
  <div class="CodeHapDL">
  
  <?php $dl = get_template_directory_uri() . "/download.php"; ?>



    <?php if ( get_post_meta( $post->ID, 'mp3_url', true ) ) : ?>
    <?php
        // Path to your download.php in the theme
        $dl = get_template_directory_uri() . '/download.php';

        // Get values
        $title   = urlencode( get_the_title( $post->ID ) );
        $mp3_url = urlencode( get_post_meta( $post->ID, 'mp3_url', true ) );
    ?>
    <a id="no-link"
       href="<?php echo esc_url( $dl . '?title=' . $title . '&type=mp3&link=' . $mp3_url ); ?>"
       rel="nofollow"
       data-id="0"
       download>
        <svg class="icon">
            <use xlink:href="#icon-download"></use>
        </svg>
        Download .mp3 for Android
    </a>
<?php endif; ?>


    <?php if (get_post_meta($post->ID, 'm4r_url', true)) : ?>
        <a id="no-link" href="<?= $dl ?>?title=<?=urlencode(the_title())?>&type=m4r&link=<?=urlencode(get_post_meta($post->ID, 'm4r_url', true))?>" rel="nofollow" data-id="1" download>
            <svg class="icon">
                <use xlink:href="#icon-download"></use>
            </svg>
            Download .m4r for iPhone
        </a>
    <?php endif; ?>
</div>
   
</article>
<!-- #post-<?php the_ID(); ?> -->