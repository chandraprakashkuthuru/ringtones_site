<?php

$radio_station_custom_css = '';


$radio_station_is_dark_mode_enabled = get_theme_mod( 'radio_station_is_dark_mode_enabled', false );

if ( $radio_station_is_dark_mode_enabled ) {

    $radio_station_custom_css .= 'body,.fixed-header,tr:nth-child(2n+2),#site-navigation {';
    $radio_station_custom_css .= 'background: #000;';
    $radio_station_custom_css .= '}';

    $radio_station_custom_css .= '.some {';
    $radio_station_custom_css .= 'background: #000 !important;';
    $radio_station_custom_css .= '}';

	$radio_station_custom_css .= '.sticky .post-content,.comment-content a{';
    $radio_station_custom_css .= 'color: #000';
    $radio_station_custom_css .= '}';

	$radio_station_custom_css .= 'h5.product-text a,#featured-product p.price,.card-header a,.comment-content.card-block p,.post-box.sticky a{';
    $radio_station_custom_css .= 'color: #000 !important';
    $radio_station_custom_css .= '}';

    $radio_station_custom_css .= '.some{';
    $radio_station_custom_css .= 'background: #fff;';
    $radio_station_custom_css .= '}';

    $radio_station_custom_css .= '.some {';
    $radio_station_custom_css .= 'background: #fff !important;';
    $radio_station_custom_css .= '}';
	

    $radio_station_custom_css .= 'body,h1,h2,h3,h4,h5,p,.main-navigation ul li a,.woocommerce .woocommerce-ordering select, .woocommerce form .form-row input.input-text, .woocommerce form .form-row textarea,a,.sidebar-area .wp-block-latest-comments__comment-meta a{';
    $radio_station_custom_css .= 'color: #fff;';
    $radio_station_custom_css .= '}';

    $radio_station_custom_css .= 'a.wc-block-components-product-name, .wc-block-components-product-name,.wc-block-components-totals-footer-item .wc-block-components-totals-item__value,
.wc-block-components-totals-footer-item .wc-block-components-totals-item__label,
.wc-block-components-totals-item__label,.wc-block-components-totals-item__value,
.wc-block-components-product-metadata .wc-block-components-product-metadata__description>p,
.is-medium table.wc-block-cart-items .wc-block-cart-items__row .wc-block-cart-item__total .wc-block-components-formatted-money-amount,
.wc-block-components-quantity-selector input.wc-block-components-quantity-selector__input,
.wc-block-components-quantity-selector .wc-block-components-quantity-selector__button,
.wc-block-components-quantity-selector,table.wc-block-cart-items .wc-block-cart-items__row .wc-block-cart-item__quantity .wc-block-cart-item__remove-link,
.wc-block-components-product-price__value.is-discounted,del.wc-block-components-product-price__regular,.logo a,.logo span,li.menu-item-has-children:after{';
    $radio_station_custom_css .= 'color: #fff !important;';
    $radio_station_custom_css .= '}';

	$radio_station_custom_css .= '.post-box{';
    $radio_station_custom_css .= '    border: 1px solid rgb(229 229 229 / 48%)';
    $radio_station_custom_css .= '}';
}

	/*---------------------------text-transform-------------------*/

	$radio_station_text_transform = get_theme_mod( 'menu_text_transform_radio_station','CAPITALISE');
	
    if($radio_station_text_transform == 'CAPITALISE'){

		$radio_station_custom_css .='.main-navigation ul li a{';

			$radio_station_custom_css .='text-transform: capitalize ; font-size: 14px;';

		$radio_station_custom_css .='}';

	}else if($radio_station_text_transform == 'UPPERCASE'){

		$radio_station_custom_css .='.main-navigation ul li a{';

			$radio_station_custom_css .='text-transform: uppercase ; font-size: 14px;';

		$radio_station_custom_css .='}';

	}else if($radio_station_text_transform == 'LOWERCASE'){

		$radio_station_custom_css .='.main-navigation ul li a{';

			$radio_station_custom_css .='text-transform: lowercase ; font-size: 14px;';

		$radio_station_custom_css .='}';
	}

		/*---------------------------menu-zoom-------------------*/

			$radio_station_menu_zoom = get_theme_mod( 'radio_station_menu_zoom','None');

		if($radio_station_menu_zoom == 'None'){

			$radio_station_custom_css .='.main-navigation ul li a{';

				$radio_station_custom_css .='';

			$radio_station_custom_css .='}';

		}else if($radio_station_menu_zoom == 'Zoominn'){

			$radio_station_custom_css .='.main-navigation ul li a:hover{';

				$radio_station_custom_css .='transition: all 0.3s ease-in-out !important; transform: scale(1.2) !important; color: var(--second-color);';

			$radio_station_custom_css .='}';
		}

		/*---------------------------Container Width-------------------*/

	$radio_station_container_width = get_theme_mod('radio_station_container_width');

			$radio_station_custom_css .='body{';

				$radio_station_custom_css .='width: '.esc_attr($radio_station_container_width).'%; margin: auto;';

			$radio_station_custom_css .='}';


			/*---------------------------Slider-content-alignment-------------------*/


		$radio_station_slider_content_alignment = get_theme_mod( 'radio_station_slider_content_alignment','LEFT-ALIGN');

		 if($radio_station_slider_content_alignment == 'LEFT-ALIGN'){

				$radio_station_custom_css .='.blog_box{';

					$radio_station_custom_css .='text-align:left;';

				$radio_station_custom_css .='}';


			}else if($radio_station_slider_content_alignment == 'CENTER-ALIGN'){

				$radio_station_custom_css .='.blog_box{';

					$radio_station_custom_css .='text-align:center; right: 30%; left: 30%';

				$radio_station_custom_css .='}';


			}else if($radio_station_slider_content_alignment == 'RIGHT-ALIGN'){

				$radio_station_custom_css .='.blog_box{';

					$radio_station_custom_css .='text-align:left; right: 20%; left: 50%';

				$radio_station_custom_css .='}';

			}

		/*---------------------------Copyright Text alignment-------------------*/

$radio_station_copyright_text_alignment = get_theme_mod( 'radio_station_copyright_text_alignment','LEFT-ALIGN');

 if($radio_station_copyright_text_alignment == 'LEFT-ALIGN'){

		$radio_station_custom_css .='.copy-text p{';

			$radio_station_custom_css .='text-align:left;';

		$radio_station_custom_css .='}';


	}else if($radio_station_copyright_text_alignment == 'CENTER-ALIGN'){

		$radio_station_custom_css .='.copy-text p{';

			$radio_station_custom_css .='text-align:center;';

		$radio_station_custom_css .='}';


	}else if($radio_station_copyright_text_alignment == 'RIGHT-ALIGN'){

		$radio_station_custom_css .='.copy-text p{';

			$radio_station_custom_css .='text-align:right;';

		$radio_station_custom_css .='}';

	}

	/*---------------------------related Product Settings-------------------*/


$radio_station_related_product_setting = get_theme_mod('radio_station_related_product_setting',true);

	if($radio_station_related_product_setting == false){

		$radio_station_custom_css .='.related.products, .related h2{';

			$radio_station_custom_css .='display: none;';

		$radio_station_custom_css .='}';
	}

	/*---------------------------Scroll to Top Alignment Settings-------------------*/

	$radio_station_scroll_top_position = get_theme_mod( 'radio_station_scroll_top_position','Right');

	if($radio_station_scroll_top_position == 'Right'){

		$radio_station_custom_css .='.scroll-up{';

			$radio_station_custom_css .='right: 20px;';

		$radio_station_custom_css .='}';

	}else if($radio_station_scroll_top_position == 'Left'){

		$radio_station_custom_css .='.scroll-up{';

			$radio_station_custom_css .='left: 20px;';

		$radio_station_custom_css .='}';

	}else if($radio_station_scroll_top_position == 'Center'){

		$radio_station_custom_css .='.scroll-up{';

			$radio_station_custom_css .='right: 50%;left: 50%;';

		$radio_station_custom_css .='}';
	}

		/*---------------------------Pagination Settings-------------------*/


$radio_station_pagination_setting = get_theme_mod('radio_station_pagination_setting',true);

	if($radio_station_pagination_setting == false){

		$radio_station_custom_css .='.nav-links{';

			$radio_station_custom_css .='display: none;';

		$radio_station_custom_css .='}';
	}


	/*--------------------------- Slider Opacity -------------------*/

	$radio_station_slider_opacity_color = get_theme_mod( 'radio_station_slider_opacity_color','0.6');

	if($radio_station_slider_opacity_color == '0'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:0';

		$radio_station_custom_css .='}';

		}else if($radio_station_slider_opacity_color == '0.1'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:0.1';

		$radio_station_custom_css .='}';

		}else if($radio_station_slider_opacity_color == '0.2'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:0.2';

		$radio_station_custom_css .='}';

		}else if($radio_station_slider_opacity_color == '0.3'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:0.3';

		$radio_station_custom_css .='}';

		}else if($radio_station_slider_opacity_color == '0.4'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:0.4';

		$radio_station_custom_css .='}';

		}else if($radio_station_slider_opacity_color == '0.5'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:0.5';

		$radio_station_custom_css .='}';

		}else if($radio_station_slider_opacity_color == '0.6'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:0.6';

		$radio_station_custom_css .='}';

		}else if($radio_station_slider_opacity_color == '0.7'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:0.7';

		$radio_station_custom_css .='}';

		}else if($radio_station_slider_opacity_color == '0.8'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:0.8';

		$radio_station_custom_css .='}';

		}else if($radio_station_slider_opacity_color == '0.9'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:0.9';

		$radio_station_custom_css .='}';

		}else if($radio_station_slider_opacity_color == 'unset'){

		$radio_station_custom_css .='.blog_inner_box img{';

			$radio_station_custom_css .='opacity:unset';

		$radio_station_custom_css .='}';

		}

		/*---------------------------Woocommerce Pagination Alignment Settings-------------------*/

	$radio_station_woocommerce_pagination_position = get_theme_mod( 'radio_station_woocommerce_pagination_position','Center');

	if($radio_station_woocommerce_pagination_position == 'Left'){

		$radio_station_custom_css .='.woocommerce nav.woocommerce-pagination{';

			$radio_station_custom_css .='text-align: left;';

		$radio_station_custom_css .='}';

	}else if($radio_station_woocommerce_pagination_position == 'Center'){

		$radio_station_custom_css .='.woocommerce nav.woocommerce-pagination{';

			$radio_station_custom_css .='text-align: center;';

		$radio_station_custom_css .='}';

	}else if($radio_station_woocommerce_pagination_position == 'Right'){

		$radio_station_custom_css .='.woocommerce nav.woocommerce-pagination{';

			$radio_station_custom_css .='text-align: right;';

		$radio_station_custom_css .='}';
	}

/*---------------------------Global Color-------------------*/

$radio_station_first_color = get_theme_mod('radio_station_first_color');
$radio_station_second_color = get_theme_mod('radio_station_second_color');

/*--- First Global Color ---*/

if ($radio_station_first_color) {
  $radio_station_custom_css .= ':root {';
  $radio_station_custom_css .= '--first-color: ' . esc_attr($radio_station_first_color) . ' !important;';
  $radio_station_custom_css .= '} ';
}

/*--- Second Global Color ---*/

if ($radio_station_second_color) {
  $radio_station_custom_css .= ':root {';
  $radio_station_custom_css .= '--second-color: ' . esc_attr($radio_station_second_color) . ' !important;';
  $radio_station_custom_css .= '} ';
}