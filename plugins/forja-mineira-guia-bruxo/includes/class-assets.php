<?php
if (!defined('ABSPATH')) { exit; }
final class FMWLK_Assets {
    const HANDLE = 'forja-mineira-guia-bruxo';
    private static $enqueued = false;
    public static function enqueue() {
        if (self::$enqueued || !FMWLK_Plugin::can_render()) { return; }
        $css = 'assets/css/guide.css';
        $js = 'assets/js/guide.js';
        if (!is_file(FMWLK_PATH . $css) || !is_file(FMWLK_PATH . $js)) { return; }
        wp_enqueue_style(self::HANDLE, FMWLK_URL . $css, array(), FMWLK_VERSION);
        wp_enqueue_script(self::HANDLE, FMWLK_URL . $js, array(), FMWLK_VERSION, true);
        self::$enqueued = true;
        FMWLK_S14::enqueue();
    }
}
