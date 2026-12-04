<?php
if (!defined('ABSPATH')) { exit; }
/** Preview-only host integration. Never activates the public-runtime gate. */
final class FMWLK_Integration {
    const TEMPLATE = 'fmwlk-guide-fullwidth.php';
    private static $booted = false;
    public static function boot() {
        if (self::$booted) { return; }
        self::$booted = true;
        add_action('template_redirect', array(__CLASS__, 'protect'), 0);
        add_filter('wp_robots', array(__CLASS__, 'robots'), 99);
        add_filter('rank_math/frontend/robots', array(__CLASS__, 'rank_math_robots'), 99);
        add_filter('theme_page_templates', array(__CLASS__, 'page_templates'));
        add_filter('template_include', array(__CLASS__, 'template'), 99);
        add_filter('body_class', array(__CLASS__, 'body_class'));
        add_action('wp_enqueue_scripts', array(__CLASS__, 'host_style'), 30);
    }
    public static function protect() {
        if (!FMWLK_Plugin::is_target_page()) { return; }
        if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); }
        do_action('litespeed_control_set_nocache', 'Forja Bruxo candidate editorial');
        if (!headers_sent()) {
            nocache_headers();
            header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0', true);
            header('X-Robots-Tag: noindex, nofollow, noarchive', true);
        }
    }
    public static function robots($robots) {
        if (!FMWLK_Plugin::is_target_page()) { return $robots; }
        unset($robots['index'], $robots['follow']);
        $robots['noindex'] = true;
        $robots['nofollow'] = true;
        $robots['noarchive'] = true;
        return $robots;
    }
    public static function rank_math_robots($robots) {
        if (!FMWLK_Plugin::is_target_page()) { return $robots; }
        $robots['index'] = 'noindex';
        $robots['follow'] = 'nofollow';
        $robots['archive'] = 'noarchive';
        return $robots;
    }
    private static function classic_theme() {
        return !function_exists('wp_is_block_theme') || !wp_is_block_theme();
    }
    public static function page_templates($templates) {
        if (self::classic_theme()) {
            $templates[self::TEMPLATE] = 'Forja — Guia de Bruxo (preview, largura integral)';
        }
        return $templates;
    }
    public static function selected() {
        if (!self::classic_theme() || !FMWLK_Plugin::can_render() || !FMWLK_Data::load()) { return false; }
        return self::TEMPLATE === get_page_template_slug((int) get_queried_object_id())
            && is_readable(FMWLK_PATH . 'templates/wp-fullwidth.php');
    }
    public static function template($template) {
        return self::selected() ? FMWLK_PATH . 'templates/wp-fullwidth.php' : $template;
    }
    public static function body_class($classes) {
        if (self::selected()) { $classes[] = 'fmwlk-editor-fullwidth'; }
        return $classes;
    }
    public static function host_style() {
        if (!self::selected()) { return; }
        // Only the explicit editorial full-width page; keep the frozen guide CSS untouched.
        wp_add_inline_style(FMWLK_Assets::HANDLE,
            'body.fmwlk-editor-fullwidth #conteudo,body.fmwlk-editor-fullwidth #primary,body.fmwlk-editor-fullwidth .site-content,body.fmwlk-editor-fullwidth main.site-main{box-sizing:border-box;width:100%;max-width:none;margin-inline:auto;padding-inline:0}' .
            'body.fmwlk-editor-fullwidth .fmwlk-host-page{box-sizing:border-box;width:100%;max-width:none!important;margin:0 auto;padding:0}' .
            'body.fmwlk-editor-fullwidth .fmwlk-guide button:not([aria-pressed=true]){background:var(--panel)!important;color:var(--ink)!important;border-color:#817763!important}' .
            'body.fmwlk-editor-fullwidth .fmwlk-guide button[aria-pressed=true]{background:var(--emerald)!important;color:white!important;border-color:var(--emerald)!important}' .
            'body.fmwlk-editor-fullwidth .fmwlk-guide [data-fmwlk-srd-attribution] a{overflow-wrap:anywhere;word-break:normal}' .
            'body.fmwlk-editor-fullwidth .fmwlk-guide :is(a,button,input,select,textarea,summary,[tabindex]):focus-visible{outline:2px solid #fffdf8!important;outline-offset:0!important;box-shadow:0 0 0 5px #17201d!important;scroll-margin-block:96px 16px}' .
            'body.admin-bar.fmwlk-editor-fullwidth .fmwlk-guide .h7-skip:focus{top:40px;z-index:100001}' .
            '@media(max-width:782px){body.admin-bar.fmwlk-editor-fullwidth .fmwlk-guide .h7-skip:focus{top:54px}}' .
            '@media(max-width:600px){body.fmwlk-editor-fullwidth .fmwlk-guide .hero-copy>.eyebrow{color:#f5dfa8}}' .
            '@media(max-width:360px){body.fmwlk-editor-fullwidth .fmwlk-guide .hero-copy>.eyebrow{color:#fff0c7}}' .
            '@media(forced-colors:active){body.fmwlk-editor-fullwidth .fmwlk-guide :is(a,button,input,select,textarea,summary,[tabindex]):focus-visible{outline:3px solid Highlight!important;outline-offset:2px!important;box-shadow:none!important}}');
    }
}
