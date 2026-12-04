<?php
/**
 * Plugin Name: Forja Mineira — Design System Dimensional
 * Description: Tokens B+C e adaptadores dimensionais opt-in, sem reescrever conteúdo.
 * Version: 1.0.0
 * Author: Forja Mineira D20
 */
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', static function () {
    if (!is_single(532) && !is_page(419)) {
        return;
    }
    wp_enqueue_style(
        'forja-dimensional',
        plugins_url('assets/dimensional.css', __FILE__),
        array(),
        '1.0.0'
    );
}, 100);
