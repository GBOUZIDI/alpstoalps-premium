<?php
if (!defined('ABSPATH')) exit;
define('ATA_VERSION','2.8.2');
require_once get_template_directory().'/inc/core.php';
require_once get_template_directory().'/inc/seo.php';
require_once get_template_directory().'/inc/quick.php';
require_once get_template_directory().'/inc/editorial.php';
require_once get_template_directory().'/inc/company.php';
require_once get_template_directory().'/inc/admin.php';
add_action('after_setup_theme', function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo',array('height'=>80,'width'=>260,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('html5',array('search-form','gallery','caption','style','script','comment-list','comment-form'));
    add_theme_support('responsive-embeds');
    register_nav_menus(array('primary'=>__('Main navigation','alpstoalps'),'footer'=>__('Footer navigation','alpstoalps')));
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('ata-base',get_stylesheet_uri(),array(),ATA_VERSION);
    wp_enqueue_style('ata-design',get_template_directory_uri().'/assets/css/main.css',array('ata-base'),ATA_VERSION);
    wp_enqueue_style('ata-chauffeur',get_template_directory_uri().'/assets/css/booking.css',array('ata-design'),ATA_VERSION);
    wp_enqueue_script('ata-ui',get_template_directory_uri().'/assets/js/main.js',array(),ATA_VERSION,true);
},30);
// Keep the original V1 content type registered; do not delete the user's existing routes.
add_action('init',function(){
    if(!post_type_exists('alps_route')) register_post_type('alps_route',array(
        'labels'=>array('name'=>'Transfer routes (V1)','singular_name'=>'Transfer route'),
        'public'=>true,'has_archive'=>true,'rewrite'=>array('slug'=>'routes'),'menu_icon'=>'dashicons-location-alt',
        'supports'=>array('title','editor','thumbnail','excerpt','revisions'),'show_in_rest'=>true
    ));
});
