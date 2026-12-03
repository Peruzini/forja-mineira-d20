<?php
/**
 * Plugin Name: Forja Mineira D20 — Home V2 (candidata)
 * Description: Complemento reversível da Home. Preserva B5, votação e Radar existentes.
 * Version: 0.9.0-rc.1
 * Requires PHP: 7.4
 */
if (!defined('ABSPATH')) { exit; }
final class Forja_Home_V2_Candidate {
 const VERSION = '0.9.0-rc.1';
 public static function init() {
  add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue'), 200);
  add_filter('do_shortcode_tag', array(__CLASS__, 'replace'), 200, 4);
 }
 private static function front() { return !is_admin() && is_front_page(); }
 public static function enqueue() {
  if (!self::front()) return;
  wp_enqueue_style('forja-home-v2-candidate', plugins_url('assets/home-v2.css', __FILE__), array(), self::VERSION);
  wp_enqueue_script('forja-home-v2-candidate', plugins_url('assets/home-v2.js', __FILE__), array(), self::VERSION, true);
 }
 private static function read($name) {
  $path = __DIR__ . '/' . $name;
  return is_readable($path) ? file_get_contents($path) : false;
 }
 private static function published($url) {
  $path = wp_parse_url($url, PHP_URL_PATH);
  if (!is_string($path) || $path === '') return false;
  $id = url_to_postid(home_url($path));
  return $id && 'publish' === get_post_status($id);
 }
 public static function replace($output, $tag, $atts, $m) {
  if (!self::front()) return $output;
  if ('forja_home_hero' === $tag) {
   $fragment = self::read('now.html');
   if (!$fragment || !self::published(home_url('/duncan-o-alto-dnd-5e-build-guerreiro/')) || !self::published(home_url('/melhores-talentos-para-bruxo-dnd-2024/')) || !self::published(home_url('/melhores-magias-para-bruxo-dd-5e-2024/'))) return $output;
   $pattern = '~(<div class="fmb-forja-now-list">)(?:\s*<a\b.*?</a>)+\s*(</div>)~s';
   $count = 0;
   $result = preg_replace_callback($pattern, static function($matches) use ($fragment) {return $matches[1] . $fragment . $matches[2];}, $output, 1, $count);
   return $count === 1 && is_string($result) ? $result : $output;
  }
  if ('forja_home_featured_guide' !== $tag) return $output;
  $fragment = self::read('library.html');
  $raw = self::read('guides.json');
  if (!$fragment || !$raw) return $output;
  $guides = json_decode($raw, true);
  if (!is_array($guides) || count($guides) !== 5) return $output;
  foreach ($guides as $guide) { if (empty($guide['url']) || !self::published($guide['url'])) return $output; }
  foreach (array('/calculadora-de-atributos/', '/ferramentas/chance-no-d20/', '/ferramentas/gerador-de-npcs/') as $path) { if (!self::published(home_url($path))) return $output; }
  $base = trailingslashit(plugins_url('', __FILE__));
  $fragment = str_replace('%%ASSET_BASE%%', esc_url($base), $fragment);
  foreach ($guides as &$guide) { $guide['src'] = str_replace('%%ASSET_BASE%%', $base, $guide['src']); } unset($guide);
  $json = wp_json_encode($guides, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
  if (!$json) return $output;
  return $fragment . '<script type="application/json" id="fv2-data">' . $json . '</script><noscript><style>#biblioteca .fv2-filters,#biblioteca .fv2-result{display:none}</style></noscript>';
 }
}
Forja_Home_V2_Candidate::init();
