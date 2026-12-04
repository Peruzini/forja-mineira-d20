<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

final class FMB_Build_Shortcode {

    public static function register() {
        add_shortcode( 'forja_build', array( __CLASS__, 'render' ) );
        add_shortcode( 'forja_builds_hub', array( __CLASS__, 'render_hub' ) );
        add_shortcode( 'forja_home_featured_build', array( __CLASS__, 'render_home_featured' ) );
        add_shortcode( 'forja_home_hero', array( __CLASS__, 'render_home_hero' ) );
        add_shortcode( 'forja_home_next_build', array( __CLASS__, 'render_home_next_build' ) );
        add_shortcode( 'forja_home_build_cycle', array( __CLASS__, 'render_home_build_cycle' ) );
        add_shortcode( 'forja_home_featured_guide', array( __CLASS__, 'render_home_featured_guide' ) );
    }

    /**
     * CSS dedicado da Home preserva a otimização 2.3.29-rc.1.
     * A build individual, Doom e o Hub usam a folha completa aprovada.
     * O WordPress deduplica automaticamente cada handle de estilo/script.
     */
    private static function enqueue_assets( $context = 'full' ) {
        $home_css = FMB_PATH . 'assets/css/home.css';
        $is_home = ( 'home' === $context ) && file_exists( $home_css );
        $relative_css = $is_home ? 'assets/css/home.css' : 'assets/css/builds.css';
        $css = FMB_PATH . $relative_css;
        $css_handle = $is_home ? 'forja-mineira-builds-home' : 'forja-mineira-builds';
        wp_enqueue_style(
            $css_handle,
            FMB_URL . $relative_css,
            array(),
            file_exists( $css ) ? (string) filemtime( $css ) : FMB_VERSION
        );
        $js = FMB_PATH . 'assets/js/builds.js';
        wp_enqueue_script(
            'forja-mineira-builds',
            FMB_URL . 'assets/js/builds.js',
            array(),
            file_exists( $js ) ? (string) filemtime( $js ) : FMB_VERSION,
            true
        );
    }

    private static function default_guide_url() {
        // The future pillar is editorial-only until a separate publication decision.
        // Retain the current search fallback and never expose an unapproved page.
        $page = get_page_by_path( 'guia-bruxo-5e-2024', OBJECT, 'page' );
        if ( ! $page instanceof WP_Post || 'page' !== $page->post_type
            || 'publish' !== $page->post_status || ! empty( $page->post_password )
            || 'guia-bruxo-5e-2024' !== $page->post_name || (int) $page->post_parent !== 0
            || ! has_shortcode( $page->post_content, 'forja_guia_bruxo_2024' )
            || ! shortcode_exists( 'forja_guia_bruxo_2024' )
            || true !== apply_filters( 'forja_d20_guia_bruxo_public_ready', false, (int) $page->ID ) ) {
            return home_url( '/?s=Bruxo' );
        }
        $url = get_permalink( $page );
        $expected = home_url( '/guia-bruxo-5e-2024/' );
        if ( ! is_string( $url ) || $url !== $expected
            || ( function_exists( 'wp_get_canonical_url' ) && wp_get_canonical_url( $page ) !== $url ) ) {
            return home_url( '/?s=Bruxo' );
        }
        return $url;
    }

    private static function default_invocations_url() {
        global $wpdb;

        $needle = '%[' . $wpdb->esc_like( 'forja_guia_invocacoes_bruxo_2024' ) . '%';
        $page_id = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT ID
                 FROM {$wpdb->posts}
                 WHERE post_type = 'page'
                   AND post_status = 'publish'
                   AND post_content LIKE %s
                 ORDER BY post_modified_gmt DESC
                 LIMIT 1",
                $needle
            )
        );

        if ( $page_id ) {
            return get_permalink( (int) $page_id );
        }

        return add_query_arg( 's', 'Invocações Místicas Bruxo', home_url( '/' ) );
    }

    private static function default_spells_url() {
        global $wpdb;

        $needle = '%[' . $wpdb->esc_like( 'forja_guia_magias_bruxo_2024' ) . '%';
        $page_id = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT ID
                 FROM {$wpdb->posts}
                 WHERE post_type = 'page'
                   AND post_status = 'publish'
                   AND post_content LIKE %s
                 ORDER BY post_modified_gmt DESC
                 LIMIT 1",
                $needle
            )
        );

        if ( $page_id ) {
            return get_permalink( (int) $page_id );
        }

        return add_query_arg( 's', 'Melhores Magias para Bruxo D&D 5e 2024', home_url( '/' ) );
    }


    /**
     * Busca a URL real da página publicada com o shortcode do Doutor Destino.
     * Não cria nem pressupõe slug; não expõe página de teste/rascunho.
     */
    private static function find_published_doom_url() {
        global $wpdb;
        if ( ! isset( $wpdb ) || ! isset( $wpdb->posts ) ) { return ''; }
        $pattern = '%[' . $wpdb->esc_like( 'forja_build' ) . '%';
        $rows = $wpdb->get_results( $wpdb->prepare(
            "SELECT ID, post_content
             FROM {$wpdb->posts}
             WHERE post_type = 'page'
               AND post_status = 'publish'
               AND post_content LIKE %s
             ORDER BY post_modified_gmt DESC LIMIT 50",
            $pattern
        ) );
        if ( ! is_array( $rows ) ) { return ''; }
        foreach ( $rows as $row ) {
            if ( empty( $row->post_content ) ) { continue; }
            if ( ! preg_match_all( '/' . get_shortcode_regex( array( 'forja_build' ) ) . '/s', $row->post_content, $matches, PREG_SET_ORDER ) ) { continue; }
            foreach ( $matches as $match ) {
                if ( ! isset( $match[2] ) || 'forja_build' !== $match[2] ) { continue; }
                $attrs = shortcode_parse_atts( $match[3] );
                $name = is_array( $attrs ) ? sanitize_key( $attrs['nome'] ?? '' ) : '';
                if ( 'doutor-destino' === $name ) { return (string) get_permalink( (int) $row->ID ); }
            }
        }
        return '';
    }

    /**
     * Duncan is shown only when the existing canonical page is public
     * and contains the dedicated build shortcode. Never link to a draft.
     */
    private static function find_published_duncan_url() {
        $page = get_post( 426 );
        if ( ! $page || 'page' !== $page->post_type || 'publish' !== $page->post_status
            || 'duncan-o-alto-dnd-5e-build-guerreiro' !== $page->post_name
            || ! empty( $page->post_password )
            || ! has_shortcode( $page->post_content, 'forja_build_duncan' )
            || ! shortcode_exists( 'forja_build_duncan' ) ) {
            return '';
        }
        $url = get_permalink( $page );
        return $url ? esc_url_raw( $url ) : '';
    }

    public static function render_hub( $atts ) {
        $atts = shortcode_atts(
            array(
                'voldemort_url' => '',
                'guia_url'      => '',
                'doom_url'      => '',
            ),
            $atts,
            'forja_builds_hub'
        );

        self::enqueue_assets();

        $hub_build_url = ! empty( $atts['voldemort_url'] )
            ? esc_url_raw( $atts['voldemort_url'] )
            : home_url( '/voldemort-dnd-5e-build-bruxo/' );

        $hub_guide_url = ! empty( $atts['guia_url'] )
            ? esc_url_raw( $atts['guia_url'] )
            : self::default_guide_url();

        $hub_doom_url = ! empty( $atts['doom_url'] )
            ? esc_url_raw( $atts['doom_url'] )
            : self::find_published_doom_url();

        $hub_duncan_url = self::find_published_duncan_url();

        $doom_hub_css = FMB_PATH . 'assets/css/doom-hub.css';
        if ( file_exists( $doom_hub_css ) ) {
            wp_enqueue_style(
                'forja-mineira-builds-doom-hub',
                FMB_URL . 'assets/css/doom-hub.css',
                array( 'forja-mineira-builds' ),
                (string) filemtime( $doom_hub_css )
            );
        }

        ob_start();
        include FMB_PATH . 'templates/builds-hub.php';
        return ob_get_clean();
    }

    public static function render_home_featured_guide( $atts ) {
        $atts = shortcode_atts(
            array(
                'guide_url'          => '',
                'guide_image'        => '',
                'invocations_url'    => '',
                'invocations_image'  => '',
                'spells_url'         => '',
                'spells_image'       => '',
            ),
            $atts,
            'forja_home_featured_guide'
        );

        self::enqueue_assets( 'home' );

        $featured_guide_url = ! empty( $atts['guide_url'] )
            ? esc_url_raw( $atts['guide_url'] )
            : '';

        $featured_guide_image = ! empty( $atts['guide_image'] )
            ? esc_url_raw( $atts['guide_image'] )
            : FMB_URL . 'assets/images/home-featured-guide-warlock-items.webp?ver=' . FMB_VERSION;

        $featured_invocations_url = ! empty( $atts['invocations_url'] )
            ? esc_url_raw( $atts['invocations_url'] )
            : self::default_invocations_url();

        $featured_invocations_image = ! empty( $atts['invocations_image'] )
            ? esc_url_raw( $atts['invocations_image'] )
            : FMB_URL . 'assets/images/home-featured-guide-invocacoes.webp?ver=' . FMB_VERSION;

        $featured_spells_url = ! empty( $atts['spells_url'] )
            ? esc_url_raw( $atts['spells_url'] )
            : self::default_spells_url();

        $featured_spells_image = ! empty( $atts['spells_image'] )
            ? esc_url_raw( $atts['spells_image'] )
            : FMB_URL . 'assets/images/home-featured-guide-magias.webp?ver=' . FMB_VERSION;

        ob_start();
        include FMB_PATH . 'templates/home-featured-guide.php';
        return ob_get_clean();
    }

    public static function render_home_build_cycle( $atts ) {
        $atts = shortcode_atts(
            array(
                'current_url'   => '',
                'current_image' => '',
                'next_image'    => '',
                'guts_image'    => '',
                'duncan_image'  => '',
                'trevor_image'  => '',
            ),
            $atts,
            'forja_home_build_cycle'
        );

        self::enqueue_assets( 'home' );

        $cycle_current_url = ! empty( $atts['current_url'] )
            ? esc_url_raw( $atts['current_url'] )
            : home_url( '/voldemort-dnd-5e-build-bruxo/' );

        $cycle_current_image = ! empty( $atts['current_image'] )
            ? esc_url_raw( $atts['current_image'] )
            : FMB_URL . 'assets/images/voldemort-l17-img1-bffe22434a23.webp?ver=' . FMB_VERSION;

        $cycle_next_image = ! empty( $atts['next_image'] )
            ? esc_url_raw( $atts['next_image'] )
            : FMB_URL . 'assets/images/home-next-build-mystery-final.webp?ver=' . FMB_VERSION;

        $cycle_guts_image = ! empty( $atts['guts_image'] )
            ? esc_url_raw( $atts['guts_image'] )
            : FMB_URL . 'assets/images/home-vote-guts.webp?ver=' . FMB_VERSION;

        $cycle_duncan_image = ! empty( $atts['duncan_image'] )
            ? esc_url_raw( $atts['duncan_image'] )
            : FMB_URL . 'assets/images/home-vote-duncan.webp?ver=' . FMB_VERSION;

        $cycle_trevor_image = ! empty( $atts['trevor_image'] )
            ? esc_url_raw( $atts['trevor_image'] )
            : FMB_URL . 'assets/images/home-vote-trevor.webp?ver=' . FMB_VERSION;

        $cycle_poll_id       = class_exists( 'FMB_Build_Voting' ) ? FMB_Build_Voting::get_poll_id() : 1;
        $cycle_poll_open     = class_exists( 'FMB_Build_Voting' ) ? FMB_Build_Voting::is_open() : true;
        $cycle_vote_endpoint = class_exists( 'FMB_Build_Voting' ) ? FMB_Build_Voting::endpoint() : '';

        ob_start();
        include FMB_PATH . 'templates/home-build-cycle.php';
        return ob_get_clean();
    }

    public static function render_home_next_build( $atts ) {
        self::enqueue_assets( 'home' );

        ob_start();
        include FMB_PATH . 'templates/home-next-build.php';
        return ob_get_clean();
    }

    public static function render_home_hero( $atts ) {
        $atts = shortcode_atts(
            array(
                'build_url'      => '',
                'builds_url'     => '',
                'tools_url'       => '',
                'guide_url'       => '',
                'invocations_url' => '',
                'spells_url'      => '',
            ),
            $atts,
            'forja_home_hero'
        );

        self::enqueue_assets( 'home' );

        $home_build_url = ! empty( $atts['build_url'] )
            ? esc_url_raw( $atts['build_url'] )
            : home_url( '/voldemort-dnd-5e-build-bruxo/' );

        $home_builds_url = ! empty( $atts['builds_url'] )
            ? esc_url_raw( $atts['builds_url'] )
            : home_url( '/builds/' );

        $home_tools_url = ! empty( $atts['tools_url'] )
            ? esc_url_raw( $atts['tools_url'] )
            : home_url( '/ferramentas/' );

        $home_guide_url = ! empty( $atts['guide_url'] )
            ? esc_url_raw( $atts['guide_url'] )
            : home_url( '/melhores-itens-para-bruxo-dnd-5e/' );

        $home_invocations_url = ! empty( $atts['invocations_url'] )
            ? esc_url_raw( $atts['invocations_url'] )
            : self::default_invocations_url();

        $home_spells_url = ! empty( $atts['spells_url'] )
            ? esc_url_raw( $atts['spells_url'] )
            : self::default_spells_url();

        ob_start();
        include FMB_PATH . 'templates/home-hero.php';
        return ob_get_clean();
    }

    public static function render_home_featured( $atts ) {
        $atts = shortcode_atts(
            array(
                'build_url'  => '',
                'builds_url' => '',
            ),
            $atts,
            'forja_home_featured_build'
        );

        self::enqueue_assets( 'home' );

        $home_build_url = ! empty( $atts['build_url'] )
            ? esc_url_raw( $atts['build_url'] )
            : home_url( '/voldemort-dnd-5e-build-bruxo/' );

        $home_builds_url = ! empty( $atts['builds_url'] )
            ? esc_url_raw( $atts['builds_url'] )
            : home_url( '/builds/' );

        ob_start();
        include FMB_PATH . 'templates/home-featured-build.php';
        return ob_get_clean();
    }

    public static function render( $atts ) {
        $atts = shortcode_atts(
            array(
                'nome'     => 'voldemort',
                'guia_url' => '',
            ),
            $atts,
            'forja_build'
        );

        // STAGE2: renderização isolada para Doutor Destino. O caminho
        // anterior de Voldemort permanece intacto abaixo deste bloco.
        if ( 'doutor-destino' === sanitize_key( $atts['nome'] ) ) {
            self::enqueue_assets();
            $doom_css = FMB_PATH . 'assets/css/doom-build.css';
            $doom_js  = FMB_PATH . 'assets/js/doom-build.js';
            wp_enqueue_style(
                'forja-mineira-builds-doom-stage2',
                FMB_URL . 'assets/css/doom-build.css',
                array( 'forja-mineira-builds' ),
                file_exists( $doom_css ) ? (string) filemtime( $doom_css ) : FMB_VERSION
            );
            wp_enqueue_script(
                'forja-mineira-builds-doom-stage2',
                FMB_URL . 'assets/js/doom-build.js',
                array(),
                file_exists( $doom_js ) ? (string) filemtime( $doom_js ) : FMB_VERSION,
                true
            );
            ob_start();
            include FMB_PATH . 'templates/doutor-destino-stage2.php';
            return ob_get_clean();
        }

        if ( 'voldemort' !== sanitize_key( $atts['nome'] ) ) {
            return current_user_can( 'edit_posts' )
                ? '<div class="fmb-notice">Build não encontrada.</div>'
                : '';
        }

        self::enqueue_assets();
        $guide_url = ! empty( $atts['guia_url'] ) ? esc_url_raw( $atts['guia_url'] ) : self::default_guide_url();

        ob_start();
        include FMB_PATH . 'templates/voldemort.php';

        // Slot estrutural do cluster de Bruxo. Se o plugin Clusters estiver
        // desativado, do_action() não produz saída e a Build segue funcional.
        do_action( 'forja_d20_cluster_slot', 'bruxo', 'voldemort' );

        return ob_get_clean();
    }
}
