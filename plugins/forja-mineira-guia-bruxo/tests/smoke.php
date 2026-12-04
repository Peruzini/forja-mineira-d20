<?php
// Stubs isolados, não carregam WordPress.
define('ABSPATH', __DIR__);
class WP_Post {
    public $ID = 123;
    public $post_type = 'page';
    public $post_content = '[forja_guia_bruxo_2024]';
}
$scenario = $argv[1] ?? 'editor';
$post = new WP_Post();
$shortcode_tags = array();
$actions = array();
$filters = array();
$styles = array();
$scripts = array();
$checks = 0;
if ('collision' === $scenario) { $shortcode_tags['forja_guia_bruxo_2024'] = 'existing_callback'; }
if ('absent' === $scenario) { $post->post_content = 'Outro conteúdo'; }
if ('wrongtype' === $scenario) { $post->post_type = 'post'; }
if ('zeroid' === $scenario) { $post->ID = 0; }
if ('nopost' === $scenario) { $post = null; }
function plugin_dir_path($file) { return dirname($file) . '/'; }
function plugin_dir_url($file) { return 'https://example.invalid/plugins/forja-mineira-guia-bruxo/'; }
function add_action($hook, $callback, $priority = 10) { $GLOBALS['actions'][$hook][] = $callback; }
function add_filter($hook, $callback, $priority = 10) { $GLOBALS['filters'][$hook][] = $callback; }
function shortcode_exists($tag) { return isset($GLOBALS['shortcode_tags'][$tag]); }
function add_shortcode($tag, $callback) { $GLOBALS['shortcode_tags'][$tag] = $callback; }
function is_singular($type) { return 'nonsingular' !== $GLOBALS['scenario'] && 'page' === $type; }
function get_queried_object() { return $GLOBALS['post']; }
function has_shortcode($content, $tag) { return false !== strpos($content, '[' . $tag . ']'); }
function current_user_can($cap, $id) { return 'public' !== $GLOBALS['scenario'] && 'edit_post' === $cap && 123 === $id; }
function wp_enqueue_style($h, $src, $dep, $ver) { $GLOBALS['styles'][] = array($h, $src, $dep, $ver); }
function wp_enqueue_script($h, $src, $dep, $ver, $footer) { $GLOBALS['scripts'][] = array($h, $src, $dep, $ver, $footer); }
function esc_attr($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function esc_html($value) { return esc_attr($value); }
function esc_url($value) { return esc_attr($value); }
function check($ok, $label) { if (!$ok) { fwrite(STDERR, "FAIL: $label\n"); exit(1); } ++$GLOBALS['checks']; }
require dirname(__DIR__) . '/forja-mineira-guia-bruxo.php';
FMWLK_Plugin::boot(); FMWLK_Integration::boot();
check(count($actions['init']) === 1 && count($actions['wp_enqueue_scripts']) === 2 && count($actions['template_redirect']) === 1, 'idempotent hooks');
check(count($actions) === 3 && count($filters) === 5, 'scoped integration hooks only');
FMWLK_Plugin::register(); FMWLK_Plugin::register();
if ('replace' === $scenario) { $shortcode_tags['forja_guia_bruxo_2024'] = 'other_callback'; }
$editor = 'editor' === $scenario;
check(FMWLK_Plugin::can_render() === $editor, 'target and capability');
$target = $editor || 'public' === $scenario;
check(FMWLK_Plugin::is_target_page() === $target, 'target independent of capability');
$robots = FMWLK_Integration::robots(array('index'=>true,'follow'=>true));
check($target ? isset($robots['noindex'],$robots['nofollow'],$robots['noarchive']) && !isset($robots['index'],$robots['follow']) : isset($robots['index'],$robots['follow']) && !isset($robots['noindex']), 'scoped robots');
$rank = FMWLK_Integration::rank_math_robots(array('index'=>'index','follow'=>'follow','archive'=>'archive','max-snippet'=>'max-snippet:-1'));
check($rank['index'] === ($target ? 'noindex' : 'index') && $rank['follow'] === ($target ? 'nofollow' : 'follow') && $rank['archive'] === ($target ? 'noarchive' : 'archive') && $rank['max-snippet']==='max-snippet:-1', 'scoped Rank Math robots');
if ('collision' === $scenario) { check('existing_callback' === $shortcode_tags['forja_guia_bruxo_2024'], 'collision intact'); }
elseif ('replace' === $scenario) { check('other_callback' === $shortcode_tags['forja_guia_bruxo_2024'], 'replacement intact'); }
else { check(array('FMWLK_Renderer','render') === $shortcode_tags['forja_guia_bruxo_2024'], 'shortcode registered'); }
FMWLK_Plugin::enqueue(); FMWLK_Plugin::enqueue();
$html = FMWLK_Renderer::render(array('qa'=>'1','url'=>'https://example.invalid'));
check($editor ? false !== strpos($html, 'data-fmwlk-root') : '' === $html, 'render restricted');
check('' === FMWLK_Renderer::render(), 'no duplicate');
check(count($styles) === ($editor ? 1 : 0) && count($scripts) === ($editor ? 1 : 0), 'conditional assets once');
check(false === strpos($html,'continue-na-forja') && false === strpos($html,'<main') && false === strpos($html,'<script'), 'no cluster or nested main or inline script');
$data = FMWLK_Data::load();
check(is_array($data) && count($data['anchors']) === 16, 'contract loaded');
foreach (array('publicRuntime','cluster','c09') as $key) {
    $bad = $data; $bad['gates'][$key] = true;
    check(!FMWLK_Data::validate($bad), 'gate rejects ' . $key);
}
$bad = $data; $bad['anchors'][] = 'duplicate';
check(!FMWLK_Data::validate($bad), 'anchors exact');
check(!FMWLK_Data::validate(null), 'invalid data rejected');
if ($editor) {
    check($scripts[0][4] === true, 'footer script');
    check($styles[0][3] === FMWLK_VERSION && $scripts[0][3] === FMWLK_VERSION, 'asset version');
}
echo "PASS $scenario: $checks checks\n";
