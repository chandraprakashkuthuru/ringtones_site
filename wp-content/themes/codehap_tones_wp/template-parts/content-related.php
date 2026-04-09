<?php if (!empty($related_posts)) { ?>
 
<div class="ringtones">
        
            <?php
            foreach ($related_posts as $post) {
                setup_postdata($post);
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






     <?php }

     echo'</div>';
           
}