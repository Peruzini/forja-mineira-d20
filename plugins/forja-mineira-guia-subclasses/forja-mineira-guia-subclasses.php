<?php
/**
 * Plugin Name: Forja Mineira D20 — Guia de Subclasses de Bruxo
 * Plugin URI: https://forjamineirad20.com.br/
 * Description: Guia editorial R5-E de seis Patronos de Bruxo para D&D 5e 2024 e suplementos 2026, com comparação contextual e artes R2 aprovadas.
 * Version: 1.0.5
 * Requires PHP: 7.4
 * Author: Forja Mineira D20
 * Text Domain: forja-mineira-guia-subclasses
 */
if (!defined('ABSPATH')) { exit; }
if (!defined('FMSG_VERSION')) { define('FMSG_VERSION','1.0.5'); }
if (!defined('FMSG_PATH')) { define('FMSG_PATH',plugin_dir_path(__FILE__)); }
if (!defined('FMSG_URL')) { define('FMSG_URL',plugin_dir_url(__FILE__)); }
function fmsg_page_has_shortcode() {
    if (!is_singular()) { return false; }
    $post=get_queried_object();
    return ($post instanceof WP_Post) && has_shortcode($post->post_content,'forja_guia_subclasses_bruxo');
}
function fmsg_enqueue_assets() {
    $css=FMSG_PATH.'assets/css/guia-subclasses.css';
    $js=FMSG_PATH.'assets/js/guia-subclasses.js';
    wp_enqueue_style('fmsg-guia-subclasses',FMSG_URL.'assets/css/guia-subclasses.css',array(),is_file($css)?(string)filemtime($css):FMSG_VERSION);
    wp_enqueue_script('fmsg-guia-subclasses',FMSG_URL.'assets/js/guia-subclasses.js',array(),is_file($js)?(string)filemtime($js):FMSG_VERSION,true);
}
add_action('wp_enqueue_scripts',function(){ if(fmsg_page_has_shortcode()) { fmsg_enqueue_assets(); } });
add_filter('body_class',function($classes){ if(fmsg_page_has_shortcode()){ $classes[]='fmsg-guide-page'; } return $classes; });
function fmsg_render_subclasses_guide($atts=array()) {
    static $rendered=false;
    if($rendered){ return ''; }
    $rendered=true;
    fmsg_enqueue_assets();
    ob_start();
    require FMSG_PATH.'templates/guia-subclasses.php';
    // Contract of the existing Clusters plugin. No output until the node and relations are registered.
    // Manual shortcode in post content takes precedence; avoid rendering duplicate cards.
    $post = get_queried_object();
    if (!($post instanceof WP_Post) || !has_shortcode($post->post_content,'forja_cluster')) {
        do_action('forja_d20_cluster_slot', 'bruxo', 'subclasses', array());
    }
    return ob_get_clean();
}
add_shortcode('forja_guia_subclasses_bruxo','fmsg_render_subclasses_guide');
