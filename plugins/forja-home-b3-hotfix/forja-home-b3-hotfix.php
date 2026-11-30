<?php
/**
 * Plugin Name: Forja Mineira D20 — Home B3 Hotfix
 * Description: Hotfix reversível B3.1/B3.2/B3.3 para a página Início. Preserva o plugin Builds, seus assets, CSS e votação.
 * Version: 1.0.0
 * Author: Forja Mineira D20
 * Requires PHP: 7.4
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'FORJA_HOME_B3_VERSION', '1.0.0' );
define( 'FORJA_HOME_B3_PATH', plugin_dir_path( __FILE__ ) );
define( 'FORJA_HOME_B3_URL', plugin_dir_url( __FILE__ ) );

/**
 * Substitui apenas o HTML final dos 3 shortcodes na Home.
 * O renderer original é executado antes, para manter enqueue de home.css, builds.js,
 * endpoints, voting e demais integrações existentes no Builds 2.3.32-rc.1.
 * Desative este plugin para rollback imediato, sem modificar arquivos do Builds.
 */
add_filter( 'do_shortcode_tag', 'forja_home_b3_hotfix_shortcode', 20, 4 );
function forja_home_b3_hotfix_shortcode( $output, $tag, $atts, $m ) {
    $targets = array(
        'forja_home_hero' => 'home-hero.php',
        'forja_home_build_cycle' => 'home-build-cycle.php',
        'forja_home_featured_guide' => 'home-featured-guide.php',
    );
    if ( ! isset( $targets[ $tag ] ) || ! is_front_page() || ! defined( 'FMB_URL' ) || ! defined( 'FMB_VERSION' ) ) {
        return $output;
    }
    $template = FORJA_HOME_B3_PATH . 'templates/' . $targets[ $tag ];
    if ( ! file_exists( $template ) ) { return $output; }
    $atts = is_array( $atts ) ? $atts : array();

    if ( 'forja_home_hero' === $tag ) {
        $home_build_url       = ! empty( $atts['build_url'] ) ? esc_url_raw( $atts['build_url'] ) : home_url( '/voldemort-dnd-5e-build-bruxo/' );
        $home_builds_url      = ! empty( $atts['builds_url'] ) ? esc_url_raw( $atts['builds_url'] ) : home_url( '/builds/' );
        $home_tools_url       = ! empty( $atts['tools_url'] ) ? esc_url_raw( $atts['tools_url'] ) : home_url( '/ferramentas/' );
        $home_guide_url       = ! empty( $atts['guide_url'] ) ? esc_url_raw( $atts['guide_url'] ) : home_url( '/melhores-itens-para-bruxo-dnd-5e/' );
        $home_invocations_url = ! empty( $atts['invocations_url'] ) ? esc_url_raw( $atts['invocations_url'] ) : home_url( '/melhores-invocacoes-para-bruxo-dnd-2024/' );
        $home_spells_url      = ! empty( $atts['spells_url'] ) ? esc_url_raw( $atts['spells_url'] ) : home_url( '/melhores-magias-para-bruxo-dd-5e-2024/' );
    }
    if ( 'forja_home_build_cycle' === $tag ) {
        $cycle_poll_id       = class_exists( 'FMB_Build_Voting' ) ? FMB_Build_Voting::get_poll_id() : 1;
        $cycle_poll_open     = class_exists( 'FMB_Build_Voting' ) ? FMB_Build_Voting::is_open() : true;
        $cycle_vote_endpoint = class_exists( 'FMB_Build_Voting' ) ? FMB_Build_Voting::endpoint() : '';
        $cycle_guts_image    = ! empty( $atts['guts_image'] ) ? esc_url_raw( $atts['guts_image'] ) : FMB_URL . 'assets/images/home-vote-guts.webp?ver=' . FMB_VERSION;
        $cycle_duncan_image  = ! empty( $atts['duncan_image'] ) ? esc_url_raw( $atts['duncan_image'] ) : FMB_URL . 'assets/images/home-vote-duncan.webp?ver=' . FMB_VERSION;
        $cycle_trevor_image  = ! empty( $atts['trevor_image'] ) ? esc_url_raw( $atts['trevor_image'] ) : FMB_URL . 'assets/images/home-vote-trevor.webp?ver=' . FMB_VERSION;
    }
    if ( 'forja_home_featured_guide' === $tag ) {
        $featured_spells_url = ! empty( $atts['spells_url'] ) ? esc_url_raw( $atts['spells_url'] ) : home_url( '/melhores-magias-para-bruxo-dd-5e-2024/' );
        $featured_invocations_url = ! empty( $atts['invocations_url'] ) ? esc_url_raw( $atts['invocations_url'] ) : home_url( '/melhores-invocacoes-para-bruxo-dnd-2024/' );
        $featured_spells_image = ! empty( $atts['spells_image'] ) ? esc_url_raw( $atts['spells_image'] ) : FMB_URL . 'assets/images/home-featured-guide-magias.webp?ver=' . FMB_VERSION;
        $featured_invocations_image = ! empty( $atts['invocations_image'] ) ? esc_url_raw( $atts['invocations_image'] ) : FMB_URL . 'assets/images/home-featured-guide-invocacoes.webp?ver=' . FMB_VERSION;
    }

    ob_start();
    try {
        include $template;
        return ob_get_clean();
    } catch ( Throwable $error ) {
        ob_end_clean();
        error_log( '[Forja Home B3] Falha no template ' . $tag . ': ' . $error->getMessage() );
        return $output;
    }
}
