<?php
if (!defined('ABSPATH')) { exit; }
/** R41: editorial-only bridge. No public registry/relations or URLs. */
final class FMWLK_S14 {
    private static $booted = false;
    const MATRIX = array('invocacoes','magias','talentos');
    public static function enabled() {
        return defined('FMWLK_R41_EDITORIAL_S14') && true === FMWLK_R41_EDITORIAL_S14
            && function_exists('wp_get_environment_type') && 'local' === wp_get_environment_type();
    }
    public static function boot() {
        if (self::$booted || !self::enabled()) { return; }
        self::$booted = true;
        add_filter('forja_d20_cluster_nodes', array(__CLASS__, 'registry'), 20);
    }
    public static function registry($clusters) {
        if (!self::enabled() || !FMWLK_Plugin::can_render() || !FMWLK_Data::load()
            || !isset($clusters['bruxo']['nodes']) || isset($clusters['bruxo']['nodes']['guia_bruxo'])) { return $clusters; }
        // Intentionally omit executable shortcode, page_id and fallback fields.
        // FMC_Resolver must not resolve this editorial-only node.
        $clusters['bruxo']['nodes']['guia_bruxo'] = array(
            'title'=>'Bruxo D&D 5e 2024: Guia Completo da Classe (1–20)',
            'label'=>'Bruxo','role'=>'pillar','publicationReady'=>false,
            'editorial_only'=>true,'proposed_path'=>'/guia-bruxo-5e-2024/',
            'proposed_page_id'=>null,'editorial_shortcode'=>'forja_guia_bruxo_2024',
            'editorial_targets'=>self::MATRIX
        );
        return $clusters;
    }
    public static function available() {
        if (!FMWLK_Plugin::can_render() || !FMWLK_Data::load()) { return false; }
        // On a real host, render the approved inert matrix directly in the temporary draft.
        // Never register a cluster node outside the original local QA opt-in.
        if (!FMWLK_Plugin::is_editorial_draft()) {
            if (!self::enabled() || !class_exists('FMC_Registry')) { return false; }
            $node = FMC_Registry::get_node('bruxo','guia_bruxo');
            if (!is_array($node) || empty($node['editorial_only']) || false !== ($node['publicationReady'] ?? null)
                || self::MATRIX !== ($node['editorial_targets'] ?? null)
                || !empty($node['page_id']) || !empty($node['shortcode']) || !empty($node['fallback_path']) || !empty($node['fallback_query'])) { return false; }
        }
        if (!is_readable(FMWLK_PATH . 'assets/css/pillar-s14.css') || !is_readable(FMWLK_PATH . 'templates/sections/s14-continue-na-forja.php')) { return false; }
        foreach (self::MATRIX as $key) {
            foreach (array('desktop','compacto') as $variant) {
                if (!is_readable(FMWLK_PATH . 'assets/images/' . $key . '-s14-' . $variant . '-aprovada.webp')) { return false; }
            }
        }
        return true;
    }
    public static function enqueue() {
        if (self::available()) { wp_enqueue_style('fmwlk-pillar-s14', FMWLK_URL . 'assets/css/pillar-s14.css', array(FMWLK_Assets::HANDLE), FMWLK_VERSION); }
    }
}
