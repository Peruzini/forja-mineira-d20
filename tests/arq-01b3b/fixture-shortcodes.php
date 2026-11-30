<?php
/**
 * Plugin Name: ARQ disposable editorial identity fixtures
 * Description: Registers missing editorial shortcode names only in the empty CI staging installation. No production functionality.
 */
if ( ! defined('ABSPATH') ) { exit; }
if ( 'http://localhost:8080' !== untrailingslashit(home_url()) ) { return; }
add_action('init', function() {
    foreach ( array('forja_guia_talentos_bruxo_2024','forja_itens_conjuradores_2024','forja_guia_invocacoes_bruxo_2024','forja_guia_magias_bruxo_2024') as $tag ) {
        if ( ! shortcode_exists($tag) ) {
            add_shortcode($tag, function() { return '<p>Editorial identity fixture — disposable QA only.</p>'; });
        }
    }
}, 99);
