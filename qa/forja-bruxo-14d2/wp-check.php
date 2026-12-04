<?php
// Run only inside the disposable WP instance using PHP CLI after fixture setup.
if (!defined('ABSPATH') || !class_exists('FMWLK_S14') || !class_exists('FMC_Registry')) { throw new RuntimeException('missing plugin'); }
function r41check($condition,$label) { if (!$condition) { throw new RuntimeException($label); } echo "PASS ".$label.PHP_EOL; }
$page = get_page_by_path('guia-bruxo-5e-2024');
$editor = get_user_by('login','qaeditor');
$subscriber = get_user_by('login','qasub');
if (!$page || !$editor || !$subscriber) { throw new RuntimeException('missing fixtures'); }
$GLOBALS['wp_query'] = new WP_Query(array('page_id'=>$page->ID));
$GLOBALS['wp_the_query'] = $GLOBALS['wp_query'];
wp_set_current_user($editor->ID);
r41check(FMWLK_Plugin::can_render(),'editor can render');
r41check(FMWLK_Data::load()['gates'] === array('publicRuntime'=>false,'cluster'=>false,'c09'=>false) || (FMWLK_Data::load()['gates']['publicRuntime']===false && FMWLK_Data::load()['gates']['cluster']===false && FMWLK_Data::load()['gates']['c09']===false),'all three gates false');
$raw = require FMC_PATH.'clusters/bruxo.php';
$node = FMC_Registry::get_node('bruxo','guia_bruxo');
if (FMWLK_S14::enabled()) {
  r41check(FMWLK_S14::available(),'S14 available');
  r41check($node['editorial_targets']===array('invocacoes','magias','talentos') && $node['publicationReady']===false,'approved matrix and closed node');
  r41check(!isset($node['page_id'],$node['shortcode']) && empty($node['fallback_path']) && empty($node['fallback_query']),'no resolver identity');
  $resolved=FMC_Resolver::resolve('bruxo','guia_bruxo');
  r41check(empty($resolved['url']) && false===$resolved['published'],'FMC resolver cannot resolve pillar');
  r41check(FMC_Renderer::render('bruxo','guia_bruxo')==='','generic renderer does not create pillar cards');
} else {
  r41check(!FMWLK_S14::available() && !$node,'off by default or non-local');
}
$filtered=FMC_Registry::get_cluster('bruxo');
unset($filtered['nodes']['guia_bruxo']);
r41check($filtered===$raw,'existing registry and all matrices untouched');
r41check(!isset(FMC_Relations::effective_matrix('bruxo')['guia_bruxo']),'no live relation');
wp_set_current_user($subscriber->ID);
r41check(!FMWLK_S14::available() && !FMC_Registry::get_node('bruxo','guia_bruxo'),'subscriber denied');
wp_set_current_user(0);
r41check(!FMWLK_S14::available() && !FMC_Registry::get_node('bruxo','guia_bruxo'),'anonymous denied');
