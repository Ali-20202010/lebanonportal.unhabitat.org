<?php $GLOBALS['theme_current_template_info'] = array('name' => 'blogTemplate', 'allow_sample_posts' => true); ?>
<?php if (!defined('ABSPATH')) exit; // Exit if accessed directly
?>
<!DOCTYPE html>
<html <?php echo !is_rtl() ? 'dir="ltr" ' : ''; language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset') ?>" />
    
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />
    <script>
    var themeHasJQuery = !!window.jQuery;
</script>
<script src="<?php echo get_bloginfo('template_url', 'display') . '/jquery.js?ver=' . wp_get_theme()->get('Version'); ?>"></script>
<script>
    window._$ = jQuery.noConflict(themeHasJQuery);
</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<!--[if lte IE 9]>
<link rel="stylesheet" type="text/css" href="<?php echo get_bloginfo('template_url', 'display') . '/layout.ie.css' ?>" />
<script src="<?php echo get_bloginfo('template_url', 'display') . '/layout.ie.js' ?>"></script>
<![endif]-->
<script src="<?php echo get_bloginfo('template_url', 'display') . '/layout.core.js' ?>"></script>
<script src="<?php echo get_bloginfo('template_url', 'display'); ?>/CloudZoom.js?ver=<?php echo wp_get_theme()->get('Version'); ?>" type="text/javascript"></script>
    
    <?php wp_head(); ?>
    
</head>
<?php do_action('theme_after_head'); ?>
<?php ob_start(); // body start ?>
<body <?php body_class('data-control-id-55 hfeed bootstrap bd-body-5  bd-pagebackground  bd-margins'); /*   */ ?>>
<header class="data-control-id-936270 bd-headerarea-1 bd-margins">
        <section class="data-control-id-1415044 bd-section-3 bd-tagstyles" id="section3" data-section-title="">
    <div class="bd-container-inner bd-margins clearfix">
        <div class="data-control-id-1414887 bd-layoutbox-3 bd-no-margins clearfix">
    <div class="bd-container-inner">
        <?php theme_logo_2(); ?>
	
		<?php
    if (theme_get_option('theme_use_default_menu')) {
        wp_nav_menu( array('theme_location' => 'primary-menu-1') );
    } else {
        theme_hmenu_1();
    }
?>
    </div>
</div>
    </div>
</section>
</header>
	
		<div class="data-control-id-1243572 bd-stretchtobottom-3 bd-stretch-to-bottom" data-control-selector=".bd-contentlayout-5">
<div class="bd-contentlayout-5  bd-sheetstyles data-control-id-1147716 bd-no-margins bd-margins" >
    <div class="bd-container-inner">

        <div class="bd-flex-vertical bd-stretch-inner bd-contentlayout-offset">
            
 <?php theme_sidebar_area_6(); ?>
            <div class="bd-flex-horizontal bd-flex-wide bd-no-margins">
                
 <?php theme_sidebar_area_5(); ?>
                <div class="bd-flex-vertical bd-flex-wide bd-no-margins">
                    

                    <div class="data-control-id-1147714 bd-layoutitemsbox-1 bd-flex-wide bd-no-margins">
    <div class="data-control-id-1147717 bd-content-1">
    
    <?php theme_print_content(); ?>
</div>
</div>

                    
                </div>
                
            </div>
            
        </div>

    </div>
</div></div>
	
		<footer class="data-control-id-936277 bd-footerarea-1">
    <?php if (theme_get_option('theme_override_default_footer_content')): ?>
        <?php echo do_shortcode(theme_get_option('theme_footer_content')); ?>
    <?php else: ?>
        <section class="data-control-id-1406508 bd-section-2 bd-page-width bd-tagstyles bd-textureoverlay bd-textureoverlay-2 " id="section4" data-section-title="Footer Four Columns">
    <div class="bd-container-inner bd-margins clearfix">
        <div class="data-control-id-2772 bd-layoutcontainer-28 bd-columns bd-no-margins">
    <div class="bd-container-inner">
        <div class="container-fluid">
            <div class="row 
 bd-row-flex 
 bd-row-align-top">
                <div class="data-control-id-2764 bd-columnwrapper-62 
 col-lg-3
 col-sm-6">
    <div class="bd-layoutcolumn-62 bd-column" ><div class="bd-vertical-align-wrapper"><h2 class="data-control-id-1468509 bd-textblock-2 bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
About Us
CUSTOM_CODE;
?>
</h2>
	
		<div class="bd-separator-2 data-control-id-1468639 bd-separator-left bd-separator-content-center clearfix" >
    <div class="bd-container-inner">
        <div class="bd-separator-inner">
            
        </div>
    </div>
</div>
	
		<div class="data-control-id-1468679 bd-spacer-2 clearfix"></div>
	
		<p class="data-control-id-1468683 bd-textblock-5 bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
Always Do Your Best is going to change from moment to moment; it will be different when you are healthy as opposed to sick.
CUSTOM_CODE;
?>
</p>
	
		<div class="data-control-id-1468686 bd-spacer-5 clearfix"></div>
	
		<div class="data-control-id-1468759 bd-socialicons-2">
    
        <a target="_blank" class="data-control-id-1468728 bd-socialicon-19 bd-socialicon" href="//www.facebook.com/sharer.php?u=">
    <span class="bd-icon"></span><span></span>
</a>
    
        <a target="_blank" class="data-control-id-1468731 bd-socialicon-20 bd-socialicon" href="//twitter.com/share?url=&amp;text=">
    <span class="bd-icon"></span><span></span>
</a>
    
        <a target="_blank" class="data-control-id-1468734 bd-socialicon-21 bd-socialicon" href="//plus.google.com/share?url=">
    <span class="bd-icon"></span><span></span>
</a>
    
        <a target="_blank" class="data-control-id-1468737 bd-socialicon-22 bd-socialicon" href="//pinterest.com/pin/create/button/?url=&amp;media=&amp;description=">
    <span class="bd-icon"></span><span></span>
</a>
    
        <a target="_blank" class="data-control-id-1468740 bd-socialicon-23 bd-socialicon" href="//linkedin.com/shareArticle?title=&amp;mini=true&amp;url=">
    <span class="bd-icon"></span><span></span>
</a>
    
    
    
    
    
    
</div></div></div>
</div>
	
		<div class="data-control-id-2766 bd-columnwrapper-63 
 col-lg-3
 col-sm-6">
    <div class="bd-layoutcolumn-63 bd-column" ><div class="bd-vertical-align-wrapper"><h2 class="data-control-id-1468800 bd-textblock-7 bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
Recent Tweets
CUSTOM_CODE;
?>
</h2>
	
		<div class="bd-separator-5 data-control-id-1468929 bd-separator-left bd-separator-content-center clearfix" >
    <div class="bd-container-inner">
        <div class="bd-separator-inner">
            
        </div>
    </div>
</div>
	
		<div class="data-control-id-1468932 bd-spacer-7 clearfix"></div>
	
		<div class="data-control-id-1468937 bd-layoutbox-7 bd-no-margins bd-no-margins clearfix">
    <div class="bd-container-inner">
        <span class="bd-iconlink-2 bd-no-margins bd-own-margins bd-icon-29 bd-icon data-control-id-1468957"></span>
	
		<p class="data-control-id-1468968 bd-textblock-9 bd-no-margins bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
<b><i>Try always change from like to look forward...</i></b> October 2, 2015
CUSTOM_CODE;
?>
</p>
    </div>
</div>
	
		<div class="data-control-id-1468971 bd-spacer-9 clearfix"></div>
	
		<div class="data-control-id-1468976 bd-layoutbox-13 bd-no-margins bd-no-margins clearfix">
    <div class="bd-container-inner">
        <span class="bd-iconlink-5 bd-no-margins bd-own-margins bd-icon-37 bd-icon data-control-id-1468994"></span>
	
		<p class="data-control-id-1468997 bd-textblock-11 bd-no-margins bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
<b><i>Having a positive attitude will be different attitude...</i></b> October 23, 2015
CUSTOM_CODE;
?>
</p>
    </div>
</div></div></div>
</div>
	
		<div class="data-control-id-2768 bd-columnwrapper-64 
 col-lg-3
 col-sm-6">
    <div class="bd-layoutcolumn-64 bd-column" ><div class="bd-vertical-align-wrapper"><h2 class="data-control-id-1469002 bd-textblock-13 bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
Quick Links
CUSTOM_CODE;
?>
</h2>
	
		<div class="bd-separator-7 data-control-id-1469131 bd-separator-left bd-separator-content-center clearfix" >
    <div class="bd-container-inner">
        <div class="bd-separator-inner">
            
        </div>
    </div>
</div>
	
		<div class="data-control-id-1469134 bd-spacer-11 clearfix"></div>
	
		<div class="data-control-id-1469139 bd-layoutbox-17 bd-no-margins bd-no-margins clearfix">
    <div class="bd-container-inner">
        <img class="bd-imagelink-9 bd-imagescaling bd-imagescaling-2 bd-no-margins bd-own-margins bd-imagestyles-12   data-control-id-1469147"  src="<?php echo theme_get_image_path('images/1889129_bd_media_id_18a8cbf66e7c509797ac5878947cf66c.jpeg'); ?>">
	
		<p class="data-control-id-1469162 bd-textblock-15 bd-no-margins bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
Constantly your color your picture gray.
CUSTOM_CODE;
?>
</p>
    </div>
</div>
	
		<div class="data-control-id-1469165 bd-spacer-13 clearfix"></div>
	
		<div class="bd-separator-9 data-control-id-1469294 bd-separator-left bd-separator-content-center clearfix" >
    <div class="bd-container-inner">
        <div class="bd-separator-inner">
            
        </div>
    </div>
</div>
	
		<div class="data-control-id-1469297 bd-spacer-15 clearfix"></div>
	
		<div class="data-control-id-1469302 bd-layoutbox-20 bd-no-margins bd-no-margins clearfix">
    <div class="bd-container-inner">
        <img class="bd-imagelink-14 bd-imagescaling bd-imagescaling-5 bd-no-margins bd-own-margins bd-imagestyles-18   data-control-id-1469310"  src="<?php echo theme_get_image_path('images/2093116_bd_media_id_1cb1ddcf90d6142ce05720f3fdb9848e.jpeg'); ?>">
	
		<p class="data-control-id-1469320 bd-textblock-17 bd-no-margins bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
Gray, and your picture will always be bleak.
CUSTOM_CODE;
?>
</p>
    </div>
</div></div></div>
</div>
	
		<div class="data-control-id-2770 bd-columnwrapper-65 
 col-lg-3
 col-sm-6">
    <div class="bd-layoutcolumn-65 bd-column" ><div class="bd-vertical-align-wrapper"><h2 class="data-control-id-1469325 bd-textblock-19 bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
Contact
CUSTOM_CODE;
?>
</h2>
	
		<div class="bd-separator-11 data-control-id-1469454 bd-separator-left bd-separator-content-center clearfix" >
    <div class="bd-container-inner">
        <div class="bd-separator-inner">
            
        </div>
    </div>
</div>
	
		<div class="data-control-id-1469457 bd-spacer-17 clearfix"></div>
	
		<div class="data-control-id-1469462 bd-layoutbox-22 bd-no-margins bd-no-margins clearfix">
    <div class="bd-container-inner">
        <span class="bd-iconlink-7 bd-no-margins bd-own-margins bd-icon-52 bd-icon data-control-id-1469480"></span>
	
		<p class="data-control-id-1469483 bd-textblock-21 bd-no-margins bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
2144 Ethels Lane, 
Fort Myers, FL 33912
CUSTOM_CODE;
?>
</p>
    </div>
</div>
	
		<div class="data-control-id-1469486 bd-spacer-19 clearfix"></div>
	
		<div class="data-control-id-1469491 bd-layoutbox-24 bd-no-margins bd-no-margins clearfix">
    <div class="bd-container-inner">
        <span class="bd-iconlink-9 bd-no-margins bd-own-margins bd-icon-54 bd-icon data-control-id-1469509"></span>
	
		<p class="data-control-id-1469512 bd-textblock-23 bd-no-margins bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
+1 (863) 677-8868
CUSTOM_CODE;
?>
</p>
    </div>
</div>
	
		<div class="data-control-id-1469515 bd-spacer-21 clearfix"></div>
	
		<div class="data-control-id-1469520 bd-layoutbox-26 bd-no-margins bd-no-margins clearfix">
    <div class="bd-container-inner">
        <span class="bd-iconlink-11 bd-no-margins bd-own-margins bd-icon-57 bd-icon data-control-id-1469538"></span>
	
		<p class="data-control-id-1469541 bd-textblock-25 bd-no-margins bd-content-element">
    <?php
echo <<<'CUSTOM_CODE'
<a href="#">
    info@mywebsite.com
</a>
CUSTOM_CODE;
?>
</p>
    </div>
</div></div></div>
</div>
            </div>
        </div>
    </div>
</div>
	
		<div class="data-control-id-1469551 bd-pagefooter-2">
    <div class="bd-container-inner">
        
            <a href='http://www.themler.io/wordpress-themes' target="_blank">WordPress Theme</a> created with <a href='http://themler.io' target="_blank">Themler</a>.
    </div>
</div>
    </div>
</section>
    <?php endif; ?>
</footer>
	
		<div data-smooth-scroll data-animation-time="250" class="data-control-id-520690 bd-smoothscroll-3"><a href="#" class="data-control-id-2787 bd-backtotop-1 ">
    <span class="bd-icon-67 bd-icon data-control-id-2786"></span>
</a></div>
<div id="wp-footer">
    <?php wp_footer(); ?>
    <!-- <?php printf(__('%d queries. %s seconds.', 'default'), get_num_queries(), timer_stop(0, 3)); ?> -->
</div>
</body>
<?php echo apply_filters('theme_body', ob_get_clean()); // body end ?>
</html>