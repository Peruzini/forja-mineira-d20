<?php
if (!defined('ABSPATH')) { exit; }
final class FMWLK_Renderer {
    private static $rendered = false;
    public static function render($atts = array(), $content = null, $tag = '') {
        if (self::$rendered || !FMWLK_Plugin::can_render()) { return ''; }
        $contract = FMWLK_Data::load();
        $template = FMWLK_PATH . 'templates/guide.php';
        if (!$contract || !is_readable($template)) { return ''; }
        FMWLK_Assets::enqueue();
        ob_start();
        require $template;
        $html = ob_get_clean();
        self::$rendered = true;
        return $html;
    }
}
