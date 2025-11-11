<?php
/**
 * SKT Full Width functions and definitions
 *
 * @package SKT Full Width
 */

/**
 * Set the content width based on the theme's design and stylesheet.
 */
function skt_full_width_string_limit_words($string, $word_limit){
  $words = explode(' ', $string, ($word_limit + 1));
  if(count($words) > $word_limit)
  array_pop($words);
  return implode(' ', $words);
}

if ( ! isset( $content_width ) )
	$content_width = 640; /* pixels */

if ( ! function_exists( 'skt_full_width_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which runs
 * before the init hook. The init hook is too late for some features, such as indicating
 * support post thumbnails.
 */
function skt_full_width_setup() {
	load_theme_textdomain( 'skt-full-width', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'woocommerce' );
	add_image_size('homepage-thumb',240,145,true);
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'skt-full-width' ),
	) );

	add_theme_support( 'custom-background', array(
		'default-color' => 'E6E1C4',
		'default-image' => get_template_directory_uri().'/assets/images/banner_bg.jpg',
	) );
	add_editor_style( 'editor-style.css' );
}
endif; // skt_full_width_setup
add_action( 'after_setup_theme', 'skt_full_width_setup' );


function skt_full_width_widgets_init() {

	register_sidebar( array(
		'name'          => __( 'Blog Sidebar', 'skt-full-width' ),
		'description'   => __( 'Appears on blog page sidebar', 'skt-full-width' ),
		'id'            => 'sidebar-1',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h1 class="widget-title">',
		'after_title'   => '</h1>',
	) );
	
}
add_action( 'widgets_init', 'skt_full_width_widgets_init' );

define( 'OPTIONS_FRAMEWORK_DIRECTORY', get_template_directory_uri() . '/admin/' );
require_once dirname( __FILE__ ) . '/admin/options-framework.php';

// Loads options.php from child or parent theme
$optionsfile = locate_template( 'admin/options.php' );
load_template( $optionsfile );


function skt_full_width_scripts() {
	wp_enqueue_style( 'skt_full_width-gfonts', '//fonts.googleapis.com/css?family=Roboto+Condensed:400,300,300italic,400italic,700,700italic' );
	wp_enqueue_style( 'skt_full_width-fonts', '//fonts.googleapis.com/css?family=Roboto:400,300,700');
	wp_enqueue_style( 'skt_full_width-basic-style', get_stylesheet_uri() );
	
	wp_enqueue_style( 'skt_full_width-editor-style', get_template_directory_uri()."/editor-style.css" );

	wp_enqueue_style( 'skt_full_width-main-style', get_template_directory_uri()."/assets/css/main.css" );
	
	// Logo Styles
	wp_enqueue_style( 'skt_full_width-logo-style', get_template_directory_uri()."/assets/css/logo.css", array('skt_full_width-main-style') );
	
	// WooCommerce Styles
	wp_enqueue_style( 'skt_full_width-woocommerce', get_template_directory_uri()."/assets/css/woocommerce.css", array('skt_full_width-main-style') );
	
	// Slider Styles
	wp_enqueue_style( 'skt_full_width-slider-style', get_template_directory_uri()."/assets/css/slider.css" );
	
	// Slider JavaScript
	wp_enqueue_script( 'skt_full_width-slider-js', get_template_directory_uri() . '/assets/js/slider.js', array('jquery') );
	
	// Theme JavaScript
	wp_enqueue_script( 'skt_full_width-theme-js', get_template_directory_uri() . '/assets/js/theme.js', array('jquery') );
	
	// Menu JavaScript  
	wp_enqueue_script( 'skt_full_width-menu-js', get_template_directory_uri() . '/assets/js/menu.js', array('jquery') );
	
	// WooCommerce JavaScript
	wp_enqueue_script( 'skt_full_width-woocommerce-js', get_template_directory_uri() . '/assets/js/woocommerce.js', array('jquery') );
	
	// Elementor Styles
	if ( did_action( 'elementor/loaded' ) ) {
		wp_enqueue_style( 'skt_full_width-elementor-style', get_template_directory_uri()."/assets/css/elementor.css", array('elementor-frontend') );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'skt_full_width_scripts' );

function skt_full_width_custom_head_codes() {
	if ( (function_exists( 'of_get_option' )) && (of_get_option('headcode1', true) != 1) ) {
		echo esc_html( of_get_option('headcode1', true) );
	}
	if ( (function_exists( 'of_get_option' )) && (of_get_option('style2', true) != 1) ) {
		echo "<style>". esc_html( of_get_option('style2', true) ) ."</style>";
	}
	//Modify CSS a little if Slider is disabled. 
	if ( ( of_get_option('slider_enabled') == 0 ) || ( (is_home() == false) ) )  {
		echo "<style>.main-navigation {	margin-bottom: -5px;}</style>";
	}
	if ( ( of_get_option('slider_enabled') == 0 ) || ( (is_front_page() == true) ) )  {
		echo "<style>.main-navigation {	margin-bottom: 15px;}</style>";
	}
	if ( function_exists( 'of_get_option' )  )  {
		echo "<style>";
		if( of_get_option('navigation_icon', true) != '' ){
			echo "#site-nav ul li a:hover, #site-nav li.current_page_item a{background-image:url(".of_get_option('navigation_icon',true).")}";
		}
		if( of_get_option('navigation_color', true) != '' ){
			echo "#site-nav ul li a:hover, #site-nav li.current_page_item a, div.slide-title a:hover{color:".of_get_option('navigation_color',true).";}mark, ins, a, h2#page-title:first-letter,.archive h1.page-title:first-letter,.page h1.entry-title:first-letter, h2#page-title:first-letter,.archive h1.page-title:first-letter,.page h1.entry-title:first-letter, .single-post h1.entry-title:first-letter, .entry-meta a, .search h1.entry-title:first-letter,.archive h1.entry-title:first-letter, .read-more a:hover, .recent-post .post-box .post-text a, aside ul li a:hover, .widget ul li a:hover, h3.company-title:first-letter, .footer-menu ul li a:hover, .social a:hover, .footer-bottom a{color:".of_get_option('navigation_color',true).";}button, html input[type=\"button\"], input[type=\"reset\"],input[type=\"submit\"]{background-color:".of_get_option('navigation_color',true).";}";
		}
		if( (of_get_option('pagin_grad_top_color',true) != '') && (of_get_option('pagin_grad_bottom_color',true) != '') ){
			echo ".pagination ul  > li  > a, .pagination ul  > li  > span{background:linear-gradient(".of_get_option('pagin_grad_top_color',true).", ".of_get_option('pagin_grad_bottom_color',true).") !important; background:-moz-linear-gradient(".of_get_option('pagin_grad_top_color',true).", ".of_get_option('pagin_grad_bottom_color',true).") !important; background:-webkit-linear-gradient(".of_get_option('pagin_grad_top_color',true).", ".of_get_option('pagin_grad_bottom_color',true).") !important; background:-o-linear-gradient(".of_get_option('pagin_grad_top_color',true).", ".of_get_option('pagin_grad_bottom_color',true).") !important;}.pagination ul  > li:hover > a, .pagination ul  > li > span.current{background:linear-gradient(".of_get_option('pagin_grad_bottom_color',true).", ".of_get_option('pagin_grad_top_color',true).") !important; background:-moz-linear-gradient(".of_get_option('pagin_grad_bottom_color',true).", ".of_get_option('pagin_grad_top_color',true).") !important; background:-webkit-linear-gradient(".of_get_option('pagin_grad_bottom_color',true).", ".of_get_option('pagin_grad_top_color',true).") !important; background:-o-linear-gradient(".of_get_option('pagin_grad_bottom_color',true).", ".of_get_option('pagin_grad_top_color',true).") !important;}";
		}
		echo "</style>";
	}	


	?><script type="text/javascript">
	jQuery(document).ready(function(){
		jQuery.supersized({
			// Functionality
			slideshow               :   1,			// Slideshow on/off
			autoplay				:	1,			// Determines whether slideshow begins playing when page is loaded. 
			start_slide             :   1,			// Start slide (0 is random)
			stop_loop				:	0,			// Pauses slideshow on last slide
			random					: 	0,			// Randomize slide order (Ignores start slide)
			slide_interval          :   5000,		// Length between transitions
			transition              :   <?php if(of_get_option('sliderefect',true) != ''){ echo of_get_option('sliderefect',true);}; ?>,
			transition_speed		:	1000,		// Speed of transition
			new_window				:	1,			// Image links open in new window/tab
			pause_hover             :   0,			// Pause slideshow on hover
			keyboard_nav            :   1,			// Keyboard navigation on/off
			performance				:	1,			// 0-Normal, 1-Hybrid speed/quality, 2-Optimizes image quality, 3-Optimizes transition speed // (Only works for Firefox/IE, not Webkit)
			image_protect			:	0,			// Disables image dragging and right click with Javascript
	
			// Size & Position
			min_width		        :   0,			// Min width allowed (in pixels)
			min_height		        :   0,			// Min height allowed (in pixels)
			vertical_center         :   1,			// Vertically center background
			horizontal_center       :   1,			// Horizontally center background
			fit_always				:	0,			// Image will never exceed browser width or height (Ignores min. dimensions)
			fit_portrait         	:   1,			// Portrait images will not exceed browser height
			fit_landscape			:   0,			// Landscape images will not exceed browser width
	
			// Components 				
			slide_links				:	'blank',	// Individual links for each slide (Options: false, 'num', 'name', 'blank')
			thumb_links				:	1,			// Individual thumb links for each slide
			thumbnail_navigation    :   0,			// Thumbnail navigation
			slides 					:  	[			// Slideshow Images
											<?php
											$slide_img = array(
												'1'	=> array(
													'slide_image'	=> get_template_directory_uri().'/assets/images/banner_bg.jpg',
												),
												'2'	=> array(
													'slide_image'	=> get_template_directory_uri().'/assets/images/banner-welcome.jpg',
												),
												'3'	=> array(
													'slide_image'	=> get_template_directory_uri().'/assets/images/banner_bg.jpg',
												),
												'4'	=> array(
													'slide_image'	=> get_template_directory_uri().'/assets/images/banner-welcome.jpg',
												),
												'5'	=> array(
													'slide_image'	=> get_template_directory_uri().'/assets/images/banner_bg.jpg',
												),
												'6'	=> array(
													'slide_image'	=> get_template_directory_uri().'/assets/images/banner-welcome.jpg',
												),
											);
											if( is_front_page() || is_home() ){
												for ($i=1;$i<6;$i++) {
													if ( of_get_option('slide'.$i, true) != "" ) {
														$imgUrl = esc_url( of_get_option('slide'.$i, $slide_img[$i]['slide_image']) );
														$imgTitle = esc_html( of_get_option('slidetitle'.$i, 'Slide Title'.$i) );
														$imgDesc = esc_html( of_get_option('slidedesc'.$i, 'Slide Description'.$i) );
														$imgHref = esc_html( of_get_option('slideurl'.$i, '#link'.$i) );
														if( $imgUrl != '' ){
															echo '{image : \''.$imgUrl.'\', title : \'<div class="slide-title"><span>'.( ($imgHref!='' && $imgTitle!='') ? '<a href="'.$imgHref.'">' : '').$imgTitle.( ($imgHref!='' && $imgTitle!='') ? '</a>' : '').'</span></div><div class="slide-description"><span>'.$imgDesc.'</span></div>'.( ($imgHref != '') ? '<div class="slide-description"><span><a href="'.$imgHref.'">Read More &rsaquo;</a></span></div>' : '').'\', thumb : \''.$imgUrl.'\', url : \'\'},'."\n";
														}
													}
												}
											}else{
												$featured_as_background = esc_html( of_get_option('featured_as_background', true) );
												if( $featured_as_background != 1 && has_post_thumbnail() ) {
													$large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full');
													$imgUrl = $large_image_url[0];
													echo '{image : \''.$imgUrl.'\', title : \'\', thumb : \''.$imgUrl.'\', url : \'\'},'."\n";
												}else{
													$page_bg_image_url = get_background_image();
													echo '{image : \''.$page_bg_image_url.'\', title : \'\', thumb : \''.$page_bg_image_url.'\', url : \'\'},'."\n";
												}
											}
											?>
										],
			// Theme Options 
			progress_bar			:	1,			// Timer for each slide			
			mouse_scrub				:	0
		});
		
		// hide controller if only 1 image exist.
		var cntSlide = jQuery('ul#thumb-list li').length;
		if( cntSlide < 2 ){
			jQuery('#controls-wrapper').css('visibility','hidden');
		}
	});
	
	</script>
	<?php 

}	
add_action('wp_head', 'skt_full_width_custom_head_codes');


function skt_full_width_pagination() {
	global $wp_query;
	$big = 12345678;
	$page_format = paginate_links( array(
	    'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
	    'format' => '?paged=%#%',
	    'current' => max( 1, get_query_var('paged') ),
	    'total' => $wp_query->max_num_pages,
	    'type'  => 'array'
	) );
	if( is_array($page_format) ) {
		$paged = ( get_query_var('paged') == 0 ) ? 1 : get_query_var('paged');
		echo '<div class="pagination"><div><ul>';
		echo '<li><span>'. $paged . ' of ' . $wp_query->max_num_pages .'</span></li>';
		foreach ( $page_format as $page ) {
			echo "<li>$page</li>";
		}
		echo '</ul></div></div>';
	}
}
/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/admin/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/admin/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/admin/extras.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/admin/customizer.php';

/**
 * Load custom functions file.
 */
require get_template_directory() . '/admin/custom-functions.php';


function skt_full_width_custom_blogpost_pagination( $wp_query ){
	$big = 999999999; // need an unlikely integer
	if ( get_query_var('paged') ) { $pageVar = 'paged'; }
	elseif ( get_query_var('page') ) { $pageVar = 'page'; }
	else { $pageVar = 'paged'; }
	$pagin = paginate_links( array(
		'base' 			=> str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
		'format' 		=> '?'.$pageVar.'=%#%',
		'current' 		=> max( 1, get_query_var($pageVar) ),
		'total' 		=> $wp_query->max_num_pages,
		'prev_text'		=> '&laquo; Prev',
		'next_text' 	=> 'Next &raquo;',
		'type'  => 'array'
	) ); 
	if( is_array($pagin) ) {
		$paged = ( get_query_var('paged') == 0 ) ? 1 : get_query_var('paged');
		echo '<div class="pagination"><div><ul>';
		echo '<li><span>'. $paged . ' of ' . $wp_query->max_num_pages .'</span></li>';
		foreach ( $pagin as $page ) {
			echo "<li>$page</li>";
		}
		echo '</ul></div></div>';
	} 
}


function skt_full_width_get_slug_by_id($id) {
	$post_data = get_post($id, ARRAY_A);
	$slug = $post_data['post_name'];
	return $slug; 
}

// WordPress wp_body_open backward compatibility
if ( ! function_exists( 'wp_body_open' ) ) {
    function wp_body_open() {
        do_action( 'wp_body_open' );
    }
}

/**
 * Elementor Support
 * Add compatibility with Elementor page builder
 */
function skt_full_width_elementor_support() {
    // Add theme support for Elementor
    add_theme_support( 'elementor' );
    
    // Add theme support for Elementor Pro features
    add_theme_support( 'elementor-pro' );
    
    // Add support for full width pages
    add_theme_support( 'elementor-full-width' );
    
    // Add support for custom header and footer
    add_theme_support( 'elementor-header-footer' );
    
    // Add support for custom colors and fonts
    add_theme_support( 'elementor-theme-style' );
    
    // Add WooCommerce Elementor support
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'skt_full_width_elementor_support' );

/**
 * WooCommerce + Elementor Integration
 * Enable Elementor editing for WooCommerce pages
 */
function skt_full_width_woocommerce_elementor_support() {
    // Enable Elementor for WooCommerce pages
    if ( class_exists( 'WooCommerce' ) && did_action( 'elementor/loaded' ) ) {
        
        // Add support for editing shop page with Elementor
        add_post_type_support( 'product', 'elementor' );
        
        // Allow Elementor on WooCommerce pages
        add_filter( 'elementor/utils/is_post_type_support', function( $is_supported, $post_id, $post_type ) {
            if ( 'product' === $post_type ) {
                return true;
            }
            
            // Check if it's a WooCommerce page
            if ( function_exists( 'wc_get_page_id' ) ) {
                $shop_page_id = wc_get_page_id( 'shop' );
                $cart_page_id = wc_get_page_id( 'cart' );
                $checkout_page_id = wc_get_page_id( 'checkout' );
                $account_page_id = wc_get_page_id( 'myaccount' );
                
                if ( $post_id == $shop_page_id || $post_id == $cart_page_id || 
                     $post_id == $checkout_page_id || $post_id == $account_page_id ) {
                    return true;
                }
            }
            
            return $is_supported;
        }, 10, 3 );
        
        // Enable Elementor for product categories and tags
        add_filter( 'elementor/documents/get_post_type_title', function( $title, $post_type ) {
            if ( 'product' === $post_type ) {
                return __( 'Product', 'skt-full-width' );
            }
            return $title;
        }, 10, 2 );
        
        // Force Elementor support for WooCommerce post types
        add_action( 'init', function() {
            if ( class_exists( '\Elementor\Plugin' ) ) {
                // Add product support
                \Elementor\Plugin::$instance->documents->register_document_type( 'product', \Elementor\Core\DocumentTypes\Page::get_class_full_name() );
            }
        }, 15 );
    }
}
add_action( 'elementor/init', 'skt_full_width_woocommerce_elementor_support' );

/**
 * Enable Elementor for WooCommerce Pages
 * Force enable Elementor on shop, cart, checkout pages
 */
function skt_full_width_force_elementor_woocommerce() {
    if ( ! class_exists( 'WooCommerce' ) || ! did_action( 'elementor/loaded' ) ) {
        return;
    }
    
    // Get WooCommerce page IDs
    $wc_pages = array(
        wc_get_page_id( 'shop' ),
        wc_get_page_id( 'cart' ), 
        wc_get_page_id( 'checkout' ),
        wc_get_page_id( 'myaccount' )
    );
    
    // Remove invalid page IDs
    $wc_pages = array_filter( $wc_pages, function( $page_id ) {
        return $page_id && $page_id > 0;
    });
    
    // Enable Elementor editing for these pages
    foreach ( $wc_pages as $page_id ) {
        update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
        update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
    }
}
add_action( 'wp_loaded', 'skt_full_width_force_elementor_woocommerce' );

/**
 * WooCommerce Elementor Template Override
 * Override WooCommerce templates when using Elementor
 */
function skt_full_width_woocommerce_elementor_templates( $template, $template_name ) {
    if ( ! did_action( 'elementor/loaded' ) ) {
        return $template;
    }
    
    // Check if current page is built with Elementor
    global $post;
    if ( ! $post || ! \Elementor\Plugin::$instance->db->is_built_with_elementor( $post->ID ) ) {
        return $template;
    }
    
    // Override specific templates for Elementor pages
    $elementor_templates = array(
        'single-product.php' => 'single-product-elementor.php',
        'archive-product.php' => 'woocommerce-elementor.php',
        'cart/cart.php' => 'woocommerce-elementor.php',
        'checkout/form-checkout.php' => 'woocommerce-elementor.php'
    );
    
    if ( isset( $elementor_templates[ $template_name ] ) ) {
        $elementor_template = locate_template( $elementor_templates[ $template_name ] );
        if ( $elementor_template ) {
            return $elementor_template;
        }
    }
    
    return $template;
}
add_filter( 'woocommerce_locate_template', 'skt_full_width_woocommerce_elementor_templates', 10, 2 );

/**
 * Register Elementor Locations
 */
function skt_full_width_register_elementor_locations( $elementor_theme_manager ) {
    $elementor_theme_manager->register_location( 'header' );
    $elementor_theme_manager->register_location( 'footer' );
    $elementor_theme_manager->register_location( 'single' );
    $elementor_theme_manager->register_location( 'archive' );
}
add_action( 'elementor/theme/register_locations', 'skt_full_width_register_elementor_locations' );

/**
 * Elementor Canvas Page Support
 * Remove theme styling for Elementor canvas pages
 */
function skt_full_width_elementor_canvas_page_styles() {
    if ( \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
        return;
    }
    
    $post_id = get_the_ID();
    $page_template = get_page_template_slug( $post_id );
    
    if ( 'elementor_canvas' === $page_template || 'elementor_header_footer' === $page_template ) {
        // Remove theme styles for canvas pages
        wp_dequeue_style( 'skt_full_width-basic-style' );
        wp_dequeue_style( 'skt_full_width-main-style' );
        wp_dequeue_style( 'skt_full_width-logo-style' );
        
        // Keep only essential styles
        wp_enqueue_style( 'elementor-frontend' );
    }
}
add_action( 'wp_enqueue_scripts', 'skt_full_width_elementor_canvas_page_styles', 99 );

/**
 * Elementor Full Width Content
 * Add body class for Elementor full width pages
 */
function skt_full_width_elementor_body_class( $classes ) {
    $post_id = get_the_ID();
    $document = \Elementor\Plugin::$instance->documents->get( $post_id );
    
    if ( $document && $document->is_built_with_elementor() ) {
        $classes[] = 'elementor-page';
    }
    
    $page_template = get_page_template_slug( $post_id );
    if ( 'elementor_canvas' === $page_template ) {
        $classes[] = 'elementor-canvas';
    }
    
    return $classes;
}
add_filter( 'body_class', 'skt_full_width_elementor_body_class' );

/**
 * Elementor Compatibility Check
 * Ensure compatibility with Elementor widgets
 */
function skt_full_width_elementor_compatibility() {
    // Check if Elementor is active
    if ( ! did_action( 'elementor/loaded' ) ) {
        return;
    }
    
    // Add custom CSS for Elementor widgets
    wp_add_inline_style( 'skt_full_width-main-style', '
        /* Elementor Compatibility Styles */
        .elementor-widget-container {
            width: 100%;
        }
        
        .elementor-section.elementor-section-full_width {
            width: 100vw;
            margin-left: calc(-50vw + 50%);
        }
        
        .elementor-page .entry-content {
            margin: 0;
            padding: 0;
        }
        
        .elementor-page .site-content {
            width: 100%;
        }
        
        .elementor-canvas #page {
            overflow-x: hidden;
        }
        
        /* Hide theme elements on canvas pages */
        .elementor-canvas .header,
        .elementor-canvas .footer,
        .elementor-canvas #secondary {
            display: none !important;
        }
        
        .elementor-canvas #wrapper {
            margin: 0;
            padding: 0;
        }
    ' );
}
add_action( 'wp_enqueue_scripts', 'skt_full_width_elementor_compatibility', 100 );

/**
 * Elementor Custom Breakpoints
 * Define responsive breakpoints for Elementor
 */
function skt_full_width_elementor_breakpoints( $breakpoints_manager ) {
    // Add custom tablet breakpoint
    $breakpoints_manager->add_breakpoint( 'tablet', [
        'label' => __( 'Tablet', 'skt-full-width' ),
        'default_value' => 768,
    ] );
    
    // Add custom mobile breakpoint
    $breakpoints_manager->add_breakpoint( 'mobile', [
        'label' => __( 'Mobile', 'skt-full-width' ),
        'default_value' => 480,
    ] );
}
add_action( 'elementor/core/breakpoints/manager/init', 'skt_full_width_elementor_breakpoints' );

/**
 * Elementor Theme Colors
 * Add theme colors to Elementor color palette
 */
function skt_full_width_elementor_theme_colors() {
    if ( ! did_action( 'elementor/loaded' ) ) {
        return;
    }
    
    // Add theme colors to Elementor
    add_action( 'elementor/element/section/section_background/before_section_end', function( $element ) {
        $element->add_control(
            'dtech_theme_colors',
            [
                'label' => __( 'D-TECH Theme Colors', 'skt-full-width' ),
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw' => '<div style="padding: 10px; background: #f5f5f5; border-radius: 3px;">
                    <strong>Theme Colors:</strong><br>
                    Primary Blue: #1976d2<br>
                    Secondary Blue: #4ea0ce<br>
                    Accent Blue: #0186c3
                </div>',
                'separator' => 'before',
            ]
        );
    });
}
add_action( 'elementor/init', 'skt_full_width_elementor_theme_colors' );
