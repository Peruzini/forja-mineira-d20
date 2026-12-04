<?php
// Direct rendering test independent of WP; no publication, no browser.
define('ABSPATH', __DIR__);
define('FMWLK_PATH', dirname(__DIR__) . '/');
define('FMWLK_URL', 'https://example.invalid/plugins/forja-mineira-guia-bruxo/');
function esc_attr($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function esc_url($value) { return esc_attr($value); }
require FMWLK_PATH . 'includes/class-data.php';
$checks = 0;
$overlay = json_decode(file_get_contents(FMWLK_PATH . 'data/remediation-11f.json'), true);
function original_hash($path) {
    $raw = file_get_contents(FMWLK_PATH . $path);
    $edit = $GLOBALS['overlay']['edits'][$path] ?? null;
    if ($edit) {
        if (substr_count($raw, $edit['after']) !== 1) { return ''; }
        $raw = str_replace($edit['after'], $edit['before'], $raw);
    }
    return hash('sha256', $raw);
}
function check($ok, $label) { if (!$ok) { fwrite(STDERR, "FAIL: $label\n"); exit(1); } ++$GLOBALS['checks']; }
$contract = FMWLK_Data::load();
check(is_array($contract), 'contract valid');
check($overlay['baseline']==='R25-08E' && count($overlay['edits'])===6, 'explicit reversible remediation overlay');
$manifest = json_decode(file_get_contents(FMWLK_PATH . 'data/migration-09c.json'), true);
check($manifest['baseline'] === 'R25-08E' && $manifest['sourceChecksums'] === 102, 'source manifest');
$integration = json_decode(file_get_contents(FMWLK_PATH . 'data/integration-09d.json'), true);
check($integration['baseline'] === 'R25-08E' && $integration['clusterGate'] === false && $integration['sourceAssetsIdentical'] === true, 'integration manifest');
check(count($integration['files']) === 18, 'integration files');
foreach ($integration['files'] as $path => $sha) {
    check(is_file(FMWLK_PATH . $path) && original_hash($path) === $sha, 'integration hash ' . $path);
}
check(count(glob(FMWLK_PATH . 'assets/images/*.webp')) === 16, '15 frozen WebPs plus one mobile derivative');
$extra=$overlay['additionalAsset'];
check(is_file(FMWLK_PATH.$extra['path']) && hash_file('sha256', FMWLK_PATH.$extra['path'])===$extra['sha256'], 'mobile derivative exact hash');
foreach ($manifest['files'] as $path => $sha) {
    if (in_array($path, $integration['supersedes09C'], true)) { continue; }
    check(is_file(FMWLK_PATH . $path) && original_hash($path) === $sha, 'migration hash ' . $path);
}
$projections = array();
foreach (array(3,4,5,6) as $i) {
    $projections[$i] = json_decode(file_get_contents(FMWLK_PATH . "data/projection-h$i.json"), true);
    check(is_array($projections[$i]), 'projection H' . $i);
}
foreach (array(3=>array('levels'=>20,'progress'=>20,'notes'=>20),4=>array('patrons'=>6,'milestones'=>16,'spells'=>20,'invocations'=>28,'talents'=>40,'items'=>12),5=>array('routes'=>6,'scenarios'=>12,'multiclass'=>7),6=>array('faq'=>16,'glossario'=>38,'referencias'=>15)) as $n=>$counts) {
    foreach ($counts as $key=>$count) { check(count($projections[$n][$key]) === $count, 'projection count ' . $key); }
}
$h5 = $projections[5]; $alts=0; $grants=0; $derived=0; $selections=0;
foreach ($h5['routes'] as $route) {
    check(count($h5['rows'][$route]) === 20, '20 levels ' . $route);
    foreach ($h5['rows'][$route] as $i=>$row) {
        check($row['l'] === $i+1, 'level ' . $route . '-' . ($i+1));
        $alts += count($row['alt']);
    }
    $grants += count($h5['access'][$route][0]); $derived += count($h5['access'][$route][1]); $selections += count($h5['access'][$route][2]);
}
check($alts===191 && $grants===102 && $derived===20 && $selections===12, 'source counts separated');
ob_start(); require FMWLK_PATH . 'templates/guide.php'; $html=ob_get_clean();
preg_match_all('/<section\b[^>]*\bclass="[^"]*\bchapter\b[^"]*"[^>]*\bid="([^"]+)"/', $html, $chapters);
$expected=array_values(array_filter(FMWLK_Data::anchors(), function($x){return 'continue-na-forja'!==$x;}));
check($chapters[1] === $expected, '15 chapter anchors ordered');
preg_match_all('/\sid="([^"]+)"/', $html, $ids);
check(count($ids[1])===count(array_unique($ids[1])), 'unique IDs');
preg_match_all('/\shref="#([^"]+)"/', $html, $links);
foreach ($links[1] as $id) { check(in_array($id, $ids[1], true), 'internal link ' . $id); }
preg_match_all('/\sdata-bp-state="([^"]+)"/', $html, $states);
check(count($states[1])===120 && count(array_unique($states[1]))===120, '120 distinct rendered states');
foreach ($h5['routes'] as $route) { for($level=1;$level<=20;$level++){check(in_array($route.'-'.$level,$states[1],true),'rendered state '.$route.'-'.$level);} }
check(substr_count($html,'<h1>')===1 && strpos($html,'<main')===false, 'standalone one H1 and no nested main');
check(strpos($html,'continue-na-forja')===false && strpos($html,'h6-show-cluster')===false && strpos($html,'<script')===false, 'QA and S14 absent');
check(strpos($html,'src="assets/')===false, 'no relative asset requests');
check(substr_count($html,'<source media="(max-width: 600px)"')===1 && substr_count($html,'hero-mobile-1200w.webp')===1, 'responsive source and fallback');
check(is_file(FMWLK_PATH.'templates/sections/s14-continue-na-forja.php'), 'S14 archived');
check(strpos($html,'<noscript>')!==false && strpos($html,'bp-fallback')!==false, 'static fallbacks preserved');
check(substr_count($html,'data-fmwlk-srd-attribution')===1, 'SRD attribution present once');
check(substr_count($html,'role="group" aria-label=')>=4, 'semantic groups present');
echo "PASS migration: $checks checks\n";
