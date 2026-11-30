<?php
/**
 * Plugin Name: Forja Mineira — Correção da página inicial
 * Description: Faz a página inicial estática usar o conteúdo editável no tema Forja Mineira D20.
 * Version: 1.0.0
 * Author: Forja Mineira D20
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;

function fmhc_home_ativa() {
    return !is_admin()
        && 'forja-mineira-d20' === get_template()
        && 'page' === get_option('show_on_front')
        && 0 < (int) get_option('page_on_front')
        && is_front_page()
        && (int) get_option('page_on_front') === (int) get_queried_object_id();
}

function fmhc_template_inicial($template) {
    if (!fmhc_home_ativa()) {
        return $template;
    }
    $page_template = get_page_template();
    return $page_template && is_readable($page_template) ? $page_template : $template;
}
add_filter('template_include', 'fmhc_template_inicial', 99);

function fmhc_estilo_inicial() {
    if (fmhc_home_ativa()) {
        echo '<style id="forja-home-correcao">body.home #conteudo > article.article > h1{display:none}body.home #conteudo > article.article{margin-top:0}</style>';
    }
}
add_action('wp_head', 'fmhc_estilo_inicial', 99);
