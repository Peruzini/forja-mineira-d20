<?php
if (!defined('ABSPATH')) { exit; }
final class FMWLK_Plugin {
    const SHORTCODE = 'forja_guia_bruxo_2024';
    private static $booted = false;
    private static $registered = false;

    public static function boot() {
        if (self::$booted) { return; }
        self::$booted = true;
        add_action('init', array(__CLASS__, 'register'), 20);
        add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue'), 10);
    }
    public static function register() {
        if (self::$registered || shortcode_exists(self::SHORTCODE)) { return; }
        add_shortcode(self::SHORTCODE, array('FMWLK_Renderer', 'render'));
        self::$registered = true;
    }
    public static function owns_shortcode() {
        global $shortcode_tags;
        return self::$registered && isset($shortcode_tags[self::SHORTCODE])
            && $shortcode_tags[self::SHORTCODE] === array('FMWLK_Renderer', 'render');
    }
    // 09B: nunca entregar o esqueleto a visitantes; autorização por página.
    public static function is_target_page() {
        if (!self::owns_shortcode() || !is_singular('page')) { return false; }
        $post = get_queried_object();
        return $post instanceof WP_Post && 'page' === $post->post_type
            && (int) $post->ID > 0
            && has_shortcode($post->post_content, self::SHORTCODE);
    }
    const EDITORIAL_SLUG = 'preview-editorial-fmwlk-r44';
    public static function is_editorial_draft() {
        if (!self::is_target_page()) { return false; }
        $post = get_queried_object();
        return 'draft' === $post->post_status && self::EDITORIAL_SLUG === $post->post_name
            && 0 === (int) $post->post_parent;
    }
    public static function can_render() {
        if (!self::is_target_page() || !current_user_can('edit_post', (int) get_queried_object()->ID)) { return false; }
        // Real-host candidate is strictly a temporary draft. Keep existing local QA path.
        return self::is_editorial_draft() || (function_exists('wp_get_environment_type')
            && 'local' === wp_get_environment_type());
    }
    public static function enqueue() {
        if (self::can_render() && FMWLK_Data::load()) { FMWLK_Assets::enqueue(); }
    }
}
