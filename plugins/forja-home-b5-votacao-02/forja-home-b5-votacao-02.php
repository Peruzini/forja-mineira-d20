<?php
/**
 * Plugin Name: Forja Mineira D20 — Home B5 (Votação 02)
 * Description: Substitui somente o shortcode de ciclo de builds na Home, com Duncan, Dr. Destino, votação 02 e Radar D&D. Mantém cabeçalho/footer do tema e os demais shortcodes B3.
 * Version: 1.0.2
 * Author: Forja Mineira D20
 * Requires PHP: 7.4
 * Text Domain: forja-home-b5
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'FORJA_HOME_B5_VERSION', '1.0.2' );
define( 'FORJA_HOME_B5_PATH', plugin_dir_path( __FILE__ ) );
define( 'FORJA_HOME_B5_URL', plugin_dir_url( __FILE__ ) );

final class Forja_Home_B5 {
    const PAGE_OPTION = 'forja_b5_duncan_page_id';
    const OPEN_OPTION = 'forja_b5_poll_02_open';
    const POLL_ID = 2;
    const COOKIE = 'forja_b5_voter';
    const CANDIDATES = array( 'link' => 'Link', 'sauron' => 'Sauron', 'percy' => 'Percy Jackson' );

    public static function init() {
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 25 );
        // B3 substitui o shortcode em 20, B4 troca o vencedor em 80. B5 processa depois.
        add_filter( 'do_shortcode_tag', array( __CLASS__, 'home_shortcode' ), 120, 4 );
        add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
        add_action( 'admin_menu', array( __CLASS__, 'admin_menu' ), 30 );
        add_action( 'admin_post_forja_b5_settings', array( __CLASS__, 'save_settings' ) );
    }

    private static function table() { global $wpdb; return $wpdb->prefix . 'forja_b5_votes_02'; }

    public static function activate() {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $table = self::table();
        $collate = $wpdb->get_charset_collate();
        dbDelta( "CREATE TABLE {$table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            voter_hash char(64) NOT NULL,
            candidate varchar(24) NOT NULL,
            created_at datetime NOT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY voter_hash (voter_hash),
            KEY candidate (candidate)
        ) {$collate};" );
        add_option( self::OPEN_OPTION, '1', '', false );
        add_option( self::PAGE_OPTION, 0, '', false );
    }

    private static function duncan_post() {
        $id = absint( get_option( self::PAGE_OPTION, 0 ) );
        if ( ! $id ) { return null; }
        $post = get_post( $id );
        if ( ! $post || 'publish' !== $post->post_status || ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
            return null;
        }
        return $post;
    }
    private static function ready() {
        return null !== self::duncan_post() && class_exists( 'FMB_Build_Voting' );
    }

    public static function enqueue() {
        if ( ! is_front_page() || ! self::ready() ) { return; }
        wp_enqueue_style( 'forja-home-b5', FORJA_HOME_B5_URL . 'assets/css/home-b5.css', array(), FORJA_HOME_B5_VERSION );
        wp_enqueue_script( 'forja-home-b5', FORJA_HOME_B5_URL . 'assets/js/home-b5.js', array(), FORJA_HOME_B5_VERSION, true );
    }

    public static function home_shortcode( $output, $tag, $atts, $m ) {
        if ( 'forja_home_build_cycle' !== $tag || ! is_front_page() || ! self::ready() ) { return $output; }
        $duncan_post = self::duncan_post();
        $template = FORJA_HOME_B5_PATH . 'templates/home-b5.php';
        if ( ! $duncan_post || ! is_readable( $template ) ) { return $output; }
        ob_start();
        try {
            include $template;
            return ob_get_clean();
        } catch ( Throwable $e ) {
            ob_end_clean();
            error_log( '[Forja Home B5] Falha de renderização: ' . $e->getMessage() );
            return $output;
        }
    }

    public static function routes() {
        register_rest_route( 'forja-home-b5/v1', '/vote', array(
            array( 'methods' => WP_REST_Server::READABLE, 'callback' => array( __CLASS__, 'status' ), 'permission_callback' => '__return_true' ),
            array( 'methods' => WP_REST_Server::CREATABLE, 'callback' => array( __CLASS__, 'vote' ), 'permission_callback' => '__return_true',
                'args' => array(
                    'candidate' => array( 'required' => true, 'sanitize_callback' => 'sanitize_key' ),
                    'poll_id' => array( 'required' => true, 'sanitize_callback' => 'absint' ),
                ),
            ),
        ) );
    }

    private static function cookie_id() {
        $value = isset( $_COOKIE[ self::COOKIE ] ) ? (string) wp_unslash( $_COOKIE[ self::COOKIE ] ) : '';
        if ( preg_match( '/^[a-f0-9]{48}$/D', $value ) ) { return $value; }
        $value = bin2hex( random_bytes( 24 ) );
        if ( ! headers_sent() ) {
            setcookie( self::COOKIE, $value, array(
                'expires' => time() + YEAR_IN_SECONDS,
                'path' => COOKIEPATH ? COOKIEPATH : '/',
                'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax',
            ) );
        }
        $_COOKIE[ self::COOKIE ] = $value;
        return $value;
    }
    private static function voter_hash() {
        return hash_hmac( 'sha256', 'forja-b5-round-02:' . self::cookie_id(), wp_salt( 'auth' ) );
    }
    private static function already_voted() {
        global $wpdb;
        return (bool) $wpdb->get_var( $wpdb->prepare( 'SELECT 1 FROM ' . self::table() . ' WHERE voter_hash = %s LIMIT 1', self::voter_hash() ) );
    }
    private static function open() {
        return self::ready() && '0' !== (string) get_option( self::OPEN_OPTION, '1' );
    }
    public static function status() {
        nocache_headers();
        return rest_ensure_response( array(
            'poll_id' => self::POLL_ID, 'open' => self::open(),
            'has_voted' => self::already_voted(),
        ) );
    }
    private static function error( $code, $message, $status ) {
        return new WP_REST_Response( array( 'registered' => false, 'code' => $code, 'message' => $message ), $status );
    }
    public static function vote( WP_REST_Request $request ) {
        global $wpdb;
        nocache_headers();
        if ( absint( $request->get_param( 'poll_id' ) ) !== self::POLL_ID ) {
            return self::error( 'poll_changed', 'A rodada foi atualizada. Recarregue a página.', 409 );
        }
        if ( ! self::open() ) { return self::error( 'poll_closed', 'Esta rodada ainda não está disponível ou já foi encerrada.', 403 ); }
        $candidate = sanitize_key( (string) $request->get_param( 'candidate' ) );
        if ( ! isset( self::CANDIDATES[ $candidate ] ) ) { return self::error( 'invalid_candidate', 'Candidato inválido.', 400 ); }
        $origin = get_http_origin();
        if ( $origin && wp_parse_url( $origin, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
            return self::error( 'forbidden_origin', 'Solicitação não autorizada.', 403 );
        }
        $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
        $rate_key = 'forja_b5_limit_' . substr( hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) ), 0, 32 );
        if ( (int) get_transient( $rate_key ) >= 20 ) { return self::error( 'rate_limit', 'Limite temporário de votos nesta rede. Tente novamente amanhã.', 429 ); }
        if ( self::already_voted() ) { return self::error( 'already_voted', 'Este navegador já registrou um voto nesta rodada.', 409 ); }
        $ok = $wpdb->insert( self::table(), array(
            'voter_hash' => self::voter_hash(), 'candidate' => $candidate,
            'created_at' => current_time( 'mysql', true ),
        ), array( '%s', '%s', '%s' ) );
        if ( ! $ok ) {
            if ( self::already_voted() ) { return self::error( 'already_voted', 'Este navegador já registrou um voto nesta rodada.', 409 ); }
            return self::error( 'save_failed', 'Não foi possível salvar o voto. Tente novamente.', 500 );
        }
        set_transient( $rate_key, (int) get_transient( $rate_key ) + 1, DAY_IN_SECONDS );
        return rest_ensure_response( array( 'registered' => true, 'poll_id' => self::POLL_ID, 'candidate' => $candidate, 'message' => 'Voto registrado com sucesso.' ) );
    }

    public static function admin_menu() {
        add_submenu_page( 'forja-mineira-votacao', 'Rodada 02 — Home B5', 'Rodada 02 — Home B5', 'manage_options', 'forja-home-b5', array( __CLASS__, 'admin_page' ) );
        // Fallback caso o menu principal do Builds seja removido no futuro.
        if ( ! class_exists( 'FMB_Build_Voting' ) ) {
            add_options_page( 'Forja Home B5', 'Forja Home B5', 'manage_options', 'forja-home-b5', array( __CLASS__, 'admin_page' ) );
        }
    }
    public static function save_settings() {
        if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Permissão insuficiente.' ); }
        check_admin_referer( 'forja_b5_settings' );
        $id = isset( $_POST['duncan_page_id'] ) ? absint( wp_unslash( $_POST['duncan_page_id'] ) ) : 0;
        if ( $id ) {
            $post = get_post( $id );
            if ( ! $post || ! in_array( $post->post_type, array( 'post', 'page' ), true ) ) {
                wp_die( 'ID inválido: informe o ID de uma página ou publicação de Duncan.' );
            }
        }
        update_option( self::PAGE_OPTION, $id, false );
        update_option( self::OPEN_OPTION, ! empty( $_POST['poll_open'] ) ? '1' : '0', false );
        wp_safe_redirect( add_query_arg( array( 'page' => 'forja-home-b5', 'updated' => 1 ), admin_url( 'admin.php' ) ) );
        exit;
    }
    public static function admin_page() {
        if ( ! current_user_can( 'manage_options' ) ) { return; }
        global $wpdb;
        $results = $wpdb->get_results( 'SELECT candidate, COUNT(*) AS total FROM ' . self::table() . ' GROUP BY candidate', ARRAY_A );
        $counts = array_fill_keys( array_keys( self::CANDIDATES ), 0 );
        foreach ( (array) $results as $entry ) { if ( isset( $counts[ $entry['candidate'] ] ) ) { $counts[ $entry['candidate'] ] = absint( $entry['total'] ); } }
        $duncan = self::duncan_post();
        ?>
        <div class="wrap"><h1>Forja Mineira D20 — Home B5 · Rodada 02</h1>
        <?php if ( isset( $_GET['updated'] ) ) : ?><div class="notice notice-success"><p>Configuração salva.</p></div><?php endif; ?>
        <p>Substituição reversível do shortcode <code>[forja_home_build_cycle]</code>. Não modifica cabeçalho/footer do tema, B3, B4 ou guias.</p>
        <p><strong>Estado de publicação:</strong> <?php echo $duncan ? '<span style="color:green">PRONTA: build de Duncan publicada e vinculada</span>' : '<span style="color:#b32d2e">EM ESPERA: vincule uma página publicada de Duncan para exibir a B5</span>'; ?></p>
        <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
            <input type="hidden" name="action" value="forja_b5_settings" /><?php wp_nonce_field( 'forja_b5_settings' ); ?>
            <table class="form-table"><tr><th scope="row"><label for="duncan_page_id">ID da página de Duncan</label></th><td>
                <input type="number" min="0" id="duncan_page_id" name="duncan_page_id" value="<?php echo esc_attr( absint( get_option( self::PAGE_OPTION, 0 ) ) ); ?>" class="regular-text" />
                <p class="description">Use o ID real da página publicada. Até isso acontecer, a Home B3/B4 permanece visível. Nenhuma URL fictícia é criada.</p></td></tr>
                <tr><th scope="row">Votação 02</th><td><label><input type="checkbox" name="poll_open" value="1" <?php checked( '1', get_option( self::OPEN_OPTION, '1' ) ); ?>/> Aceitar votos enquanto a B5 estiver publicada</label></td></tr></table>
            <?php submit_button( 'Salvar configuração' ); ?></form>
        <hr><h2>Resultados privados — Rodada 02</h2><p>Parciais não são exibidas na Home.</p>
        <table class="widefat striped" style="max-width:600px"><thead><tr><th>Candidato</th><th>Votos</th></tr></thead><tbody>
        <?php foreach ( self::CANDIDATES as $key => $name ) : ?><tr><td><?php echo esc_html( $name ); ?></td><td><?php echo esc_html( $counts[ $key ] ); ?></td></tr><?php endforeach; ?>
        <tr><th>Total</th><th><?php echo esc_html( array_sum( $counts ) ); ?></th></tr></tbody></table>
        <p>Um voto por identificador de navegador, com limite de frequência por rede. Isso reduz duplicações, mas não equivale a autenticação individual.</p>
        </div>
        <?php
    }
}
register_activation_hook( __FILE__, array( 'Forja_Home_B5', 'activate' ) );
Forja_Home_B5::init();
