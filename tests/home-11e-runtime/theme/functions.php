<?php
add_action('after_setup_theme',function(){register_nav_menus(['principal'=>'Menu principal']);add_theme_support('title-tag');});
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('fmd20-style',get_stylesheet_uri(),[], '0.1.0');wp_enqueue_script('fmd20-navigation',get_template_directory_uri().'/assets/navigation.js',[],'0.1.0',true);});
function fmd20_fallback_menu(){echo '<ul class="menu"><li><a href="/#guias">Guias</a></li></ul>';}
