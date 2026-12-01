<?php
defined( 'ABSPATH' ) || exit;

final class Forja_Home_Front_Page {
    public static function active() {
        return ! is_admin()
            && 'forja-mineira-d20' === get_template()
            && 'page' === get_option( 'show_on_front' )
            && 0 < (int) get_option( 'page_on_front' )
            && is_front_page()
            && (int) get_option( 'page_on_front' ) === (int) get_queried_object_id();
    }
    public static function init() {
        add_action( 'wp', array( __CLASS__, 'take_ownership' ), 1 );
    }
    public static function take_ownership() {
        if ( ! self::active() ) { return; }
        remove_filter( 'template_include', 'fmhc_template_inicial', 99 );
        remove_action( 'wp_head', 'fmhc_estilo_inicial', 99 );
        add_filter( 'template_include', array( __CLASS__, 'template' ), 99 );
        add_action( 'wp_head', array( __CLASS__, 'style' ), 99 );
        add_filter( 'wp_nav_menu_args', array( __CLASS__, 'menu_args' ) );
    }
    public static function template( $template ) {
        if ( ! self::active() ) { return $template; }
        $page_template = get_page_template();
        return $page_template && is_readable( $page_template ) ? $page_template : $template;
    }
    public static function style() {
        if ( ! self::active() ) { return; }
        $page = get_post( get_queried_object_id() );
        if ( ! $page || ! shortcode_exists( 'forja_home_hero' ) || ! has_shortcode( $page->post_content, 'forja_home_hero' ) ) { return; }
        echo '<style id="forja-home-correcao">body.home #conteudo > article.article > h1{display:none}body.home #conteudo > article.article{margin-top:0}</style>';
    }
    public static function menu_args( $args ) {
        if ( self::active() && isset( $args['theme_location'] ) && 'principal' === $args['theme_location'] ) {
            $args['fallback_cb'] = array( __CLASS__, 'fallback_menu' );
        }
        return $args;
    }
    public static function fallback_menu( $args = array() ) {
        $links = array( '/' => 'Início', '/builds/' => 'Builds', '/guias/' => 'Guias', '/radar-dnd/' => 'Radar D&D', '/ferramentas/' => 'Ferramentas de RPG' );
        $html = '<ul class="menu">';
        foreach ( $links as $url => $label ) {
            if ( '/' !== $url && ! Forja_Home_Renderer::published( home_url( $url ) ) ) { continue; }
            $html .= '<li><a href="' . esc_url( home_url( $url ) ) . '">' . esc_html( $label ) . '</a></li>';
        }
        $html .= '</ul>';
        if ( is_object( $args ) ) { $args = (array) $args; }
        if ( isset( $args['echo'] ) && ! $args['echo'] ) { return $html; }
        echo $html;
    }
}
