<?php
/**
 * Plugin Name: Forja Mineira D20 — Home B4 Vencedor
 * Description: Exibe o resultado aprovado da votação (Dunk e Egg) na Home, sem alterar tema, guias ou o Hotfix B3.
 * Version: 1.0.1
 * Author: Forja Mineira D20
 * Requires PHP: 7.4
 * Text Domain: forja-home-b4-vencedor
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! defined( 'FORJA_HOME_B4_VERSION' ) ) {
    define( 'FORJA_HOME_B4_VERSION', '1.0.1' );
}
define( 'FORJA_HOME_B4_PATH', plugin_dir_path( __FILE__ ) );
define( 'FORJA_HOME_B4_URL', plugin_dir_url( __FILE__ ) );

/** Escopo estrito: CSS somente na página frontal, sem alterar o tema nem guias. */
add_action( 'wp_enqueue_scripts', 'forja_home_b4_enqueue', 25 );
function forja_home_b4_enqueue() {
    if ( ! is_front_page() ) { return; }
    $css = FORJA_HOME_B4_PATH . 'assets/css/b4-vencedor.css';
    wp_enqueue_style(
        'forja-home-b4-vencedor',
        FORJA_HOME_B4_URL . 'assets/css/b4-vencedor.css',
        array(),
        file_exists( $css ) ? (string) filemtime( $css ) : FORJA_HOME_B4_VERSION
    );
}

/**
 * Roda depois do B3 (prioridade 20), sobre o HTML final do único shortcode.
 * Apenas troca o <aside id="votacao-proxima-build">. Nenhum dado da
 * votação, endpoint REST, tema, componente de Builds ou guias é alterado.
 * Caso o HTML esperado mude, falha de maneira segura e retorna o original.
 */
add_filter( 'do_shortcode_tag', 'forja_home_b4_trocar_votacao', 80, 4 );
function forja_home_b4_trocar_votacao( $output, $tag, $atts, $m ) {
    if ( 'forja_home_build_cycle' !== $tag || ! is_front_page() || ! is_string( $output ) ) {
        return $output;
    }
    if ( false === strpos( $output, 'votacao-proxima-build' ) ||
         false !== strpos( $output, 'data-forja-b4-vencedor' ) ) {
        return $output;
    }

    // A votação original do Builds/B3 contém um único aside e nenhum aside aninhado.
    $pattern = '~<aside\b[^>]*\bid\s*=\s*([\"\'])votacao-proxima-build\1[^>]*>.*?</aside\s*>~si';
    if ( ! preg_match( $pattern, $output ) ) { return $output; }
    $template = FORJA_HOME_B4_PATH . 'templates/vencedor-dunk.php';
    if ( ! is_readable( $template ) ) { return $output; }

    ob_start();
    try {
        include $template;
        $replacement = ob_get_clean();
    } catch ( Throwable $e ) {
        ob_end_clean();
        error_log( '[Forja Home B4] Nao foi possivel renderizar o vencedor: ' . $e->getMessage() );
        return $output;
    }
    $changed = 0;
    $rendered = preg_replace_callback(
        $pattern,
        static function () use ( $replacement ) { return $replacement; },
        $output,
        1,
        $changed
    );
    return ( 1 === $changed && is_string( $rendered ) ) ? $rendered : $output;
}
