<?php
// Executed exclusively by WP-CLI in an empty, disposable test installation.
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'http://localhost:8080' !== untrailingslashit( home_url() ) ) {
    throw new RuntimeException( 'Isolated WordPress required' );
}
function arq_check( $label, $ok ) {
    if ( ! $ok ) { WP_CLI::error( $label ); }
    WP_CLI::log( 'PASS: ' . $label );
}
function arq_page( $id, $slug, $content, $status = 'publish', $date = '2026-01-01 12:00:00' ) {
    $old = $id ? get_post( $id ) : get_page_by_path( $slug );
    $args = array(
        'post_type' => 'page', 'post_status' => $status, 'post_name' => $slug,
        'post_title' => $slug, 'post_content' => $content, 'post_date' => $date,
        'post_date_gmt' => $date,
    );
    if ( $old ) { $args['ID'] = $old->ID; }
    elseif ( $id ) { $args['import_id'] = $id; }
    $actual = wp_insert_post( $args, true );
    arq_check( 'fixture ' . $slug, ! is_wp_error( $actual ) && $actual > 0 && ( ! $id || $actual === $id ) );
    return $actual;
}
function arq_cards( $expected, $label ) {
    $html = do_shortcode( '[forja_guias_hub]' );
    $count = substr_count( $html, 'class="fmg-guides-hub__guide-card"' );
    if ( $count !== $expected ) {
        foreach ( array(318 => 'forja_guia_talentos_bruxo_2024', 334 => 'forja_itens_conjuradores_2024') as $id => $shortcode ) {
            $p = get_post($id); $u = get_permalink($id);
            WP_CLI::log('DIAG id=' . $id . ' status=' . ($p ? $p->post_status : 'missing') . ' type=' . ($p ? $p->post_type : 'missing') . ' shortcode=' . (int) ($p && has_shortcode($p->post_content, $shortcode)) . ' permalink=' . $u . ' validated=' . var_export(wp_http_validate_url($u),true) . ' canonical=' . get_post_meta($id, 'rank_math_canonical_url', true));
        }
        WP_CLI::log('DIAG actual cards=' . $count . ' expected=' . $expected . ' home=' . get_option('home') . ' siteurl=' . get_option('siteurl'));
    }
    arq_check( $label . ' (' . $expected . ' cards)', $count === $expected );
    arq_check( 'featured Invocations unchanged', strpos( $html, 'id="fmg-featured-title">Melhores Invocações Místicas para Bruxo' ) !== false );
    return $html;
}
$expected = getenv( 'ARQ_GUIAS_VERSION' );
arq_check( 'Guias version ' . $expected, FMG_VERSION === $expected );
arq_check( 'Builds 2.3.33', defined('FMB_VERSION') && FMB_VERSION === '2.3.33' );
arq_check( 'Clusters 1.0.7-CANDIDATA', defined('FMC_VERSION') && FMC_VERSION === '1.0.7-CANDIDATA' );
arq_check( 'Rank Math active', fmg_rank_math_active() && defined('RANK_MATH_VERSION') );
WP_CLI::log( 'ENV: WP=' . get_bloginfo('version') . ' PHP=' . PHP_VERSION . ' RankMath=' . RANK_MATH_VERSION );
foreach ( array('forja_guias_hub','forja_guia_itens_bruxo_1_5','forja_build','forja_builds_hub','forja_cluster') as $shortcode ) {
    arq_check( 'registered ' . $shortcode, shortcode_exists( $shortcode ) );
}
arq_check( 'Clusters action registered', false !== has_action('forja_d20_cluster_slot', array('FMC_Renderer','render_action')) );
$hub = arq_page( 300, 'guias', '[forja_guias_hub]' );
arq_page( 139, 'melhores-itens-para-bruxo-dnd-5e', '[forja_guia_itens_bruxo_1_5]' );
arq_page( 156, 'melhores-invocacoes-para-bruxo-dnd-2024', '[forja_guia_invocacoes_bruxo_2024]' );
arq_page( 157, 'melhores-magias-para-bruxo-dd-5e-2024', '[forja_guia_magias_bruxo_2024]' );
arq_page( 74, 'builds', '[forja_builds_hub]' );
arq_page( 75, 'voldemort-dnd-5e-build-bruxo', '[forja_build nome="voldemort"]' );
arq_page( 318, 'melhores-talentos-para-bruxo-dnd-2024', '[forja_guia_talentos_bruxo_2024]', 'draft', '2026-02-01 12:00:00' );
arq_page( 334, 'itens-conjuradores', '[forja_itens_conjuradores_2024]', 'draft', '2026-01-15 12:00:00' );
delete_post_meta(318, 'rank_math_canonical_url');
delete_post_meta(334, 'rank_math_canonical_url');
arq_cards(3, 'both draft');
$pub = wp_update_post(array('ID'=>334, 'post_status'=>'publish', 'post_date'=>'2026-01-15 12:00:00','post_date_gmt'=>'2026-01-15 12:00:00','edit_date'=>true), true);
arq_check('conjurers transition stored', !is_wp_error($pub) && get_post_status(334)==='publish');
arq_cards(4, 'conjurers published');
$pub = wp_update_post(array('ID'=>318, 'post_status'=>'publish','post_date'=>'2026-02-01 12:00:00','post_date_gmt'=>'2026-02-01 12:00:00','edit_date'=>true), true);
arq_check('feats transition stored', !is_wp_error($pub) && get_post_status(318)==='publish');
$html = arq_cards(5, 'both published');
arq_check('actual feats permalink', strpos($html, esc_url(get_permalink(318))) !== false);
arq_check('actual conjurers permalink', strpos($html, esc_url(get_permalink(334))) !== false);
arq_check('newest published card first', strpos($html, 'data-title="Melhores Talentos') < strpos($html, 'data-title="10 Melhores Itens'));
update_post_meta(318, 'rank_math_canonical_url', home_url('/invalid-canonical/'));
arq_cards(4, 'divergent canonical excluded');
delete_post_meta(318, 'rank_math_canonical_url');
update_post_meta(334, 'rank_math_canonical_url', home_url('/invalid-canonical/'));
arq_cards(4, 'conjurers divergent canonical excluded');
delete_post_meta(334, 'rank_math_canonical_url');
wp_update_post(array('ID'=>318, 'post_content'=>'invalid shortcode'));
arq_cards(4, 'invalid shortcode excluded');
wp_update_post(array('ID'=>318, 'post_content'=>'[forja_guia_talentos_bruxo_2024]'));
arq_cards(5, 'correct shortcode restored');
arq_check('Rank Math analysis includes published feats', strpos(fmg_get_guides_hub_analysis_content(), esc_url(get_permalink(318))) !== false);
arq_check('Rank Math analysis includes published conjurers', strpos(fmg_get_guides_hub_analysis_content(), esc_url(get_permalink(334))) !== false);
$items = do_shortcode('[forja_guia_itens_bruxo_1_5]');
arq_check('Items guide renders integrated Clusters', strpos($items, 'Continue explorando seu Bruxo') !== false);
$builds = do_shortcode('[forja_builds_hub]');
arq_check('Builds hub renders', strlen($builds) > 1000);
arq_check('Hub JS enqueued with correct cache version', wp_scripts()->registered['forja-mineira-guias-hub']->ver === FMG_VERSION);
arq_check('Hub CSS enqueued with correct cache version', wp_styles()->registered['forja-mineira-guias-hub']->ver === FMG_VERSION);
WP_CLI::success('ARQ real WordPress integration phase ' . $expected);
