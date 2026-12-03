<?php
defined( 'ABSPATH' ) || exit;

/** Owns only the three existing Home shortcodes. Original Builds renderer still runs first. */
final class Forja_Home_Renderer {
    const GUIDE_TAGS = array(
        'talentos' => 'forja_guia_talentos_bruxo_2024',
        'magias' => 'forja_guia_magias_bruxo_2024',
        'invocacoes' => 'forja_guia_invocacoes_bruxo_2024',
        'itens' => 'forja_guia_itens_bruxo_1_5',
        'conjuradores' => 'forja_itens_conjuradores_2024',
    );
    const TOOL_TAGS = array(
        '/calculadora-de-atributos/' => 'forja_atributos',
        '/ferramentas/chance-no-d20/' => 'forja_chance',
        '/ferramentas/gerador-de-npcs/' => 'forja_npcs',
    );
    private static $navigation_source = false;
    public static function init() {
        add_action( 'wp', array( __CLASS__, 'take_ownership' ), 2 );
    }
    public static function take_ownership() {
        if ( ! Forja_Home_Front_Page::active() || ! defined( 'FMB_URL' ) || ! defined( 'FMB_VERSION' ) ) { return; }
        // During the controlled transition old plugins may still be active.
        // Unhook only their Home callbacks, not their code or persisted state.
        remove_filter( 'do_shortcode_tag', 'forja_home_b3_hotfix_shortcode', 20 );
        remove_filter( 'do_shortcode_tag', 'forja_home_b4_trocar_votacao', 80 );
        remove_filter( 'do_shortcode_tag', array( 'Forja_Home_V2_Candidate', 'replace' ), 200 );
        remove_action( 'wp_enqueue_scripts', 'forja_home_b4_enqueue', 25 );
        remove_action( 'wp_enqueue_scripts', array( 'Forja_Home_V2_Candidate', 'enqueue' ), 200 );
        add_filter( 'do_shortcode_tag', array( __CLASS__, 'render' ), 120, 4 );
        add_action( 'wp_enqueue_scripts', array( 'Forja_Home_B5', 'enqueue' ), 200 );
        add_action( 'wp_head', array( __CLASS__, 'navigation_head' ), 7 );
    }
    public static function enqueue() {
        if ( ! Forja_Home_Front_Page::active() || ! defined( 'FMB_URL' ) || ! defined( 'FMB_VERSION' ) ) { return; }
        self::$navigation_source = false;
        $css = self::read( 'assets/css/home-b5.css' );
        if ( false !== $css && '' !== trim( $css ) ) {
            wp_enqueue_style( 'forja-home-b5', FORJA_HOME_B5_URL . 'assets/css/home-b5.css', array(), FORJA_HOME_B5_VERSION );
        }
        if ( is_readable( FORJA_HOME_B5_PATH . 'assets/js/home-b5.js' ) ) {
            wp_enqueue_script( 'forja-home-b5', FORJA_HOME_B5_URL . 'assets/js/home-b5.js', array(), FORJA_HOME_B5_VERSION, true );
        }
        $nav = self::read( 'assets/js/home-navigation.js' );
        // Do not disable the theme's controller if the replacement cannot be delivered.
        if ( false !== $css && '' !== trim( $css ) && false !== $nav && '' !== trim( $nav ) && false === stripos( $nav, '</script' ) ) {
            self::$navigation_source = $nav;
            wp_dequeue_script( 'fmd20-navigation' );
        }
    }
    public static function navigation_head() {
        if ( ! Forja_Home_Front_Page::active() || false === self::$navigation_source ) { return; }
        wp_print_inline_script_tag( self::$navigation_source, array( 'id' => 'forja-home-navigation-js' ) );
    }
    public static function published( $url, $shortcode = '' ) {
        $path = wp_parse_url( $url, PHP_URL_PATH );
        $host = wp_parse_url( $url, PHP_URL_HOST );
        $site_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
        $scheme = wp_parse_url( $url, PHP_URL_SCHEME );
        if ( ! is_string( $path ) || '' === $path || $host !== $site_host || ! in_array( $scheme, array( 'http', 'https' ), true ) ) { return false; }
        $id = url_to_postid( home_url( $path ) );
        $post = $id ? get_post( $id ) : null;
        return $post && 'publish' === $post->post_status && empty( $post->post_password )
            && in_array( $post->post_type, array( 'page', 'post' ), true )
            && ( '' === $shortcode || ( shortcode_exists( $shortcode ) && has_shortcode( $post->post_content, $shortcode ) ) );
    }
    private static function read( $file ) {
        $path = FORJA_HOME_B5_PATH . $file;
        return is_readable( $path ) ? file_get_contents( $path ) : false;
    }
    private static function view( $file, $vars = array() ) {
        $path = FORJA_HOME_B5_PATH . 'templates/' . $file;
        if ( ! is_readable( $path ) ) { return false; }
        $level = ob_get_level();
        ob_start();
        try {
            extract( $vars, EXTR_SKIP );
            include $path;
            return ob_get_clean();
        } catch ( Throwable $e ) {
            while ( ob_get_level() > $level ) { ob_end_clean(); }
            error_log( '[Forja Home] Falha no template ' . $file . ': ' . $e->getMessage() );
            return false;
        }
    }
    private static function attr( $atts, $key, $default ) {
        return ! empty( $atts[ $key ] ) ? esc_url_raw( $atts[ $key ] ) : $default;
    }
    private static function valid_now() {
        return self::published( home_url( '/duncan-o-alto-dnd-5e-build-guerreiro/' ), 'forja_build_duncan' )
            && self::published( home_url( '/melhores-talentos-para-bruxo-dnd-2024/' ), self::GUIDE_TAGS['talentos'] )
            && self::published( home_url( '/melhores-magias-para-bruxo-dd-5e-2024/' ), self::GUIDE_TAGS['magias'] );
    }
    private static function library() {
        $fragment = self::read( 'templates/library.html' );
        $workshop = self::read( 'templates/workshop.html' );
        $raw = self::read( 'guides.json' );
        if ( ! $fragment || ! $workshop || ! $raw ) { return false; }
        $guides = json_decode( $raw, true );
        if ( ! is_array( $guides ) || count( $guides ) !== 5 ) { return false; }
        $seen = array();
        foreach ( $guides as &$guide ) {
            if ( ! is_array( $guide ) || empty( $guide['id'] ) || empty( $guide['url'] ) || empty( $guide['src'] ) || ! isset( self::GUIDE_TAGS[ $guide['id'] ] ) || isset( $seen[ $guide['id'] ] ) || ! self::published( $guide['url'], self::GUIDE_TAGS[ $guide['id'] ] ) ) { return false; }
            $seen[ $guide['id'] ] = true;
            $relative = str_replace( '%%ASSET_BASE%%', '', $guide['src'] );
            if ( 0 !== strpos( $relative, 'assets/originals/' ) || false !== strpos( $relative, '..' ) || ! is_readable( FORJA_HOME_B5_PATH . $relative ) ) { return false; }
            $guide['src'] = str_replace( '%%ASSET_BASE%%', FORJA_HOME_B5_URL, $guide['src'] );
        }
        unset( $guide );
        foreach ( self::TOOL_TAGS as $path => $tag ) {
            if ( ! self::published( home_url( $path ), $tag ) ) { return false; }
        }
        if ( ! self::published( home_url( '/guias/' ), 'forja_guias_hub' ) || ! self::published( home_url( '/ferramentas/' ), 'forja_cards' ) ) { return false; }
        foreach ( array( '5906f5599f4209c9-192.webp', '395eb71cfb67d34d-192.webp', '3af848425c6de918-192.webp' ) as $icon ) {
            if ( ! is_readable( FORJA_HOME_B5_PATH . 'assets/' . $icon ) ) { return false; }
        }
        $json = wp_json_encode( $guides, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
        if ( ! $json ) { return false; }
        return str_replace( '%%ASSET_BASE%%', esc_url( FORJA_HOME_B5_URL ), $fragment . $workshop )
            . '<script type="application/json" id="fv2-data">' . $json . '</script><noscript><style>#biblioteca .fv2-filters,#biblioteca .fv2-result{display:none}</style></noscript>';
    }
    public static function render( $output, $tag, $atts, $m ) {
        if ( ! Forja_Home_Front_Page::active() || ! defined( 'FMB_URL' ) || ! defined( 'FMB_VERSION' ) ) { return $output; }
        $atts = is_array( $atts ) ? $atts : array();
        if ( 'forja_home_hero' === $tag ) {
            $vars = array(
                'home_build_url' => self::attr( $atts, 'build_url', home_url( '/voldemort-dnd-5e-build-bruxo/' ) ),
                'home_builds_url' => self::attr( $atts, 'builds_url', home_url( '/builds/' ) ),
                'home_tools_url' => self::attr( $atts, 'tools_url', home_url( '/ferramentas/' ) ),
                'home_guide_url' => self::attr( $atts, 'guide_url', home_url( '/melhores-itens-para-bruxo-dnd-5e/' ) ),
                'home_invocations_url' => self::attr( $atts, 'invocations_url', home_url( '/melhores-invocacoes-para-bruxo-dnd-2024/' ) ),
                'home_spells_url' => self::attr( $atts, 'spells_url', home_url( '/melhores-magias-para-bruxo-dd-5e-2024/' ) ),
                'now_fragment' => self::valid_now() ? self::read( 'templates/now.html' ) : false,
            );
            if ( ! self::published( $vars['home_spells_url'], self::GUIDE_TAGS['magias'] ) ) { $vars['home_spells_url'] = home_url( '/guias/' ); }
            $rendered = self::view( 'hero.php', $vars );
            return false !== $rendered && '' !== $rendered ? $rendered : $output;
        }
        if ( 'forja_home_build_cycle' === $tag ) {
            // Existing B5 method and vote service remain unchanged.
            $duncan = get_post( absint( get_option( Forja_Home_B5::PAGE_OPTION, 0 ) ) );
            $cycle = $duncan && self::published( get_permalink( $duncan ), 'forja_build_duncan' )
                ? Forja_Home_B5::home_shortcode( '', $tag, $atts, $m ) : '';
            if ( is_string( $cycle ) && '' !== $cycle ) { return $cycle; }
            $winner = self::view( 'fallback/winner.php' );
            if ( ! $winner ) {
                $winner = '<aside id="votacao-proxima-build" class="fmb-cycle-vote"><p>Votação anterior encerrada. Nova rodada temporariamente indisponível.</p></aside>';
            }
            $fallback = self::view( 'fallback/build-cycle.php', array( 'winner_markup' => $winner ) );
            // Never return an old live ballot if the historical fallback cannot render.
            return $fallback ? $fallback : $winner;
        }
        if ( 'forja_home_featured_guide' === $tag ) {
            $rendered = self::library();
            if ( false !== $rendered ) { return $rendered; }
            $spells = self::attr( $atts, 'spells_url', home_url( '/melhores-magias-para-bruxo-dd-5e-2024/' ) );
            $invocations = self::attr( $atts, 'invocations_url', home_url( '/melhores-invocacoes-para-bruxo-dnd-2024/' ) );
            $fallback = self::view( 'fallback/featured-guide.php', array(
                'featured_spells_url' => self::published( $spells, self::GUIDE_TAGS['magias'] ) ? $spells : '',
                'featured_invocations_url' => self::published( $invocations, self::GUIDE_TAGS['invocacoes'] ) ? $invocations : '',
                'featured_spells_image' => self::attr( $atts, 'spells_image', FMB_URL . 'assets/images/home-featured-guide-magias.webp?ver=' . FMB_VERSION ),
                'featured_invocations_image' => self::attr( $atts, 'invocations_image', FMB_URL . 'assets/images/home-featured-guide-invocacoes.webp?ver=' . FMB_VERSION ),
            ) );
            return $fallback ? $fallback : '<p><a href="' . esc_url( home_url( '/guias/' ) ) . '">Explorar guias</a></p>';
        }
        return $output;
    }
}
