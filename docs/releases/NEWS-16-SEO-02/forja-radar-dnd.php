<?php
/**
 * Plugin Name: Forja Mineira D20 — Radar D&D
 * Description: Hub editorial Radar D&D e Regras de Mesa: notícias publicadas, filtros, busca e destaque. Não publica conteúdo automaticamente.
 * Version: 0.1.5-R5-CANDIDATO
 * Requires PHP: 8.0
 * Requires at least: 6.6
 * Author: Forja Mineira D20
 * Text Domain: forja-radar-dnd
 */
defined('ABSPATH') || exit;

/** Isola template e estilos na futura página canônica do Radar. */
function frd05g_is_hub() {
    return !is_admin() && is_page('radar-dnd');
}

/** Evita impressão tardia de estilos após wp_head(). */
function frd05g_enqueue() {
    if (!frd05g_is_hub()) { return; }
    wp_enqueue_style(
        'forja-radar-dnd',
        plugins_url('assets/radar.css', __FILE__),
        [],
        '0.1.5-R5-CANDIDATO'
    );
}
add_action('wp_enqueue_scripts', 'frd05g_enqueue', 20);

/** Não muda outros templates do tema, nem intercepta posts individuais. */
function frd05g_template_include($template) {
    if (!frd05g_is_hub()) { return $template; }
    $candidate = plugin_dir_path(__FILE__) . 'templates/page-radar-dnd.php';
    return is_readable($candidate) ? $candidate : $template;
}
add_filter('template_include', 'frd05g_template_include', 50);

/** Campos GET simples, tipados e com limites. Nenhum cookie, AJAX ou SQL customizado. */
function frd05g_inputs() {
    // Filtro editorial por tipo de conteúdo, não tags de assunto.
    $topics = [
        'noticias' => 'Notícias',
        'playtests' => 'Playtests',
        'regras-de-mesa' => 'Regras de Mesa',
    ];
    $raw_topic = isset($_GET['radar_topic']) && is_string($_GET['radar_topic'])
        ? sanitize_key(wp_unslash($_GET['radar_topic'])) : 'todos';
    $topic = array_key_exists($raw_topic, $topics) ? $raw_topic : 'todos';
    $raw_search = isset($_GET['radar_q']) && is_string($_GET['radar_q'])
        ? sanitize_text_field(wp_unslash($_GET['radar_q'])) : '';
    $search = function_exists('mb_substr') ? mb_substr($raw_search, 0, 100) : substr($raw_search, 0, 100);
    $raw_page = isset($_GET['radar_page']) && is_scalar($_GET['radar_page'])
        ? absint($_GET['radar_page']) : 1;
    $page = max(1, min(1000, $raw_page));
    return ['topic'=>$topic, 'topics'=>$topics, 'search'=>$search, 'page'=>$page];
}

/** O Radar indexa só duas categorias editoriais; nenhum post de outros guias entra por acidente. */
function frd_r5_category_ids() {
    $ids=[];
    foreach (['noticias-dnd', 'noticias-de-warcraft', 'regras-de-mesa'] as $slug) {
        $term = get_category_by_slug($slug);
        if ($term && !is_wp_error($term)) { $ids[] = (int) $term->term_id; }
    }
    return $ids;
}

/** Ordenação de precedência para posts classificados simultaneamente: HOME BREW > PLAYTEST > NOTÍCIA. */
function frd_r5_type($post_id) {
    $post_id=absint($post_id);
    if (!$post_id || get_post_type($post_id)!=='post' || get_post_status($post_id)!=='publish') { return ''; }
    if (has_category('regras-de-mesa', $post_id)) { return 'regras-de-mesa'; }
    if (!has_category(['noticias-dnd', 'noticias-de-warcraft'], $post_id) || has_tag('homebrew', $post_id)) { return ''; }
    if (has_tag('playtest', $post_id)) { return 'playtests'; }
    return 'noticias';
}

function frd_r5_is_eligible_post($post_id) { return frd_r5_type($post_id)!==''; }

/** Apenas posts publicados nas categorias autorizadas. Tipos formam partições mutuamente exclusivas. */
function frd_r5_tax_query($topic='todos') {
    $news=['taxonomy'=>'category','field'=>'slug','terms'=>['noticias-dnd','noticias-de-warcraft'],'operator'=>'IN'];
    $mesa=['taxonomy'=>'category','field'=>'slug','terms'=>['regras-de-mesa'],'operator'=>'IN'];
    $not_mesa=['taxonomy'=>'category','field'=>'slug','terms'=>['regras-de-mesa'],'operator'=>'NOT IN'];
    $playtest=['taxonomy'=>'post_tag','field'=>'slug','terms'=>['playtest'],'operator'=>'IN'];
    $not_playtest=['taxonomy'=>'post_tag','field'=>'slug','terms'=>['playtest'],'operator'=>'NOT IN'];
    $not_homebrew=['taxonomy'=>'post_tag','field'=>'slug','terms'=>['homebrew'],'operator'=>'NOT IN'];
    if ($topic==='noticias') { return ['relation'=>'AND',$news,$not_mesa,$not_playtest,$not_homebrew]; }
    if ($topic==='playtests') { return ['relation'=>'AND',$news,$not_mesa,$playtest,$not_homebrew]; }
    if ($topic==='regras-de-mesa') { return [$mesa]; }
    return ['relation'=>'OR',['relation'=>'AND',$news,$not_homebrew],$mesa];
}

/** Destaque pode usar qualquer post real, elegível e publicado do feed único. */
function frd05g_pick_featured($category_ids, $hub_id) {
    if (!$category_ids) { return null; }
    $preferred_id = absint(get_post_meta($hub_id, '_frd_featured_post_id', true));
    if (frd_r5_is_eligible_post($preferred_id)) { return get_post($preferred_id); }
    $recent = get_posts([
        'post_type'=>'post','post_status'=>'publish','tax_query'=>frd_r5_tax_query('todos'),
        'numberposts'=>1,'orderby'=>'date','order'=>'DESC','ignore_sticky_posts'=>true,
    ]);
    foreach ($recent as $post) {
        if (frd_r5_is_eligible_post($post->ID)) { return $post; }
    }
    return null;
}

/** Radar semanal é um subtipo de NOTÍCIA, não uma área isolada do feed. */
function frd05g_pick_weekly($category_ids) {
    if (!$category_ids) { return null; }
    $items = get_posts([
        'post_type'=>'post','post_status'=>'publish','tax_query'=>frd_r5_tax_query('noticias'),
        'tag'=>'radar-semanal','numberposts'=>1,'orderby'=>'date','order'=>'DESC',
        'ignore_sticky_posts'=>true,
    ]);
    foreach ($items as $post) {
        if (frd_r5_type($post->ID)==='noticias') { return $post; }
    }
    return null;
}

function frd05g_link($permalink, $topic, $search, $page = 1) {
    $args = [];
    if ($topic !== 'todos') { $args['radar_topic'] = $topic; }
    if ($search !== '') { $args['radar_q'] = $search; }
    if ($page > 1) { $args['radar_page'] = $page; }
    return $args ? add_query_arg($args, $permalink) : $permalink;
}

/**
 * Política proposta: parâmetros de filtro e busca ficam não indexáveis.
 * A regra só atua no Rank Math, quando carregado. Confirmar HTML final em staging.
 * Não altera canonical do hub limpo e não interfere em outros destinos.
 */
function frd05g_rankmath_robots($robots) {
    if (!frd05g_is_hub() || !is_array($robots)) { return $robots; }
    if (empty($_GET['radar_topic']) && empty($_GET['radar_q']) && empty($_GET['radar_page'])) {
        return $robots;
    }
    unset($robots['index'], $robots['nofollow']);
    $robots['noindex'] = 'noindex';
    $robots['follow'] = 'follow';
    return $robots;
}
add_filter('rank_math/frontend/robots', 'frd05g_rankmath_robots');

/** Orientação editorial sem criar página, categorias ou posts ao ativar. */
function frd05g_admin_setup_notice() {
    if (!current_user_can('manage_options') || !is_admin()) { return; }
    $page = get_page_by_path('radar-dnd', OBJECT, 'page');
    if ($page) { return; }
    echo '<div class="notice notice-info"><p><strong>Radar D&amp;D:</strong> plugin instalado. Crie uma página com o slug <code>radar-dnd</code> (pode deixá-la como rascunho para validar). O tema será preservado; nenhum post será publicado automaticamente.</p></div>';
}
add_action('admin_notices', 'frd05g_admin_setup_notice');

/** Imagem local aprovada de N09, se o post estiver publicado sem thumbnail cadastrada. */
function frd05g_editorial_image($post_id, $size='card') {
    if (get_post_type($post_id) !== 'post' || get_post_status($post_id) !== 'publish') { return ''; }
    if (get_post_field('post_name', $post_id) !== 'medidas-desesperadas-dnd-2024-brennan') { return ''; }
    $alt = 'Guerreiro gravemente ferido apoia-se na espada entre ruínas em chamas, diante de um inimigo de armadura sombria.';
    return '<img class="frd-img" loading="'.($size==='feature' ? 'eager' : 'lazy').'" decoding="async" src="'.esc_url(plugins_url('assets/radar-dnd-medidas-desesperadas-aprovada.webp', __FILE__)).'" alt="'.esc_attr($alt).'" width="1672" height="941">';
}

/** Identifica matérias perenes como Regras de Mesa, não como notícias oficiais. */
function frd05g_editorial_label($post_id) {
    $type = frd_r5_type($post_id);
    return $type==='regras-de-mesa' ? 'HOME BREW · REGRA NÃO OFICIAL'
        : ($type==='playtests' ? 'PLAYTEST · REGRAS EM TESTE' : 'NOTÍCIA');
}


/** Página individual para posts publicados das DUAS categorias editoriais. */
function frd_r2_is_article() {
    return !is_admin() && is_single() && get_post_type(get_queried_object_id()) === 'post'
        && has_category(['noticias-dnd', 'regras-de-mesa'], get_queried_object_id())
        && frd_r5_is_eligible_post(get_queried_object_id());
}
function frd_r2_article_assets() {
    if (!frd_r2_is_article()) { return; }
    wp_enqueue_style('forja-radar-artigo', plugins_url('assets/article-r2.css', __FILE__), [], '0.1.5-R5-CANDIDATO');
    wp_enqueue_script('forja-radar-artigo', plugins_url('assets/article-r2.js', __FILE__), [], '0.1.5-R5-CANDIDATO', true);
}
add_action('wp_enqueue_scripts', 'frd_r2_article_assets', 21);
function frd_r2_article_template($template) {
    if (!frd_r2_is_article()) { return $template; }
    $candidate = plugin_dir_path(__FILE__) . 'templates/single-radar-dnd.php';
    return is_readable($candidate) ? $candidate : $template;
}
add_filter('single_template', 'frd_r2_article_template', 30);
