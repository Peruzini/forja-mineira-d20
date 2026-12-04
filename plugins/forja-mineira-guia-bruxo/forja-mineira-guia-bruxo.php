<?php
/**
 * Plugin Name: Forja Mineira D20 — Guia Definitivo de Bruxo
 * Description: Candidata isolada R41, somente para avaliação editorial. Não publicar.
 * Version: 0.1.4-candidate
 * Requires PHP: 7.4
 * Author: Forja Mineira D20
 * Text Domain: forja-mineira-guia-bruxo
 */
if (!defined('ABSPATH') || PHP_VERSION_ID < 70400) { exit; }
if (defined('FMWLK_VERSION') || class_exists('FMWLK_Plugin', false)) { return; }
define('FMWLK_VERSION', '0.1.4-candidate');
define('FMWLK_PATH', plugin_dir_path(__FILE__));
define('FMWLK_URL', plugin_dir_url(__FILE__));
foreach (array('data', 'assets', 'renderer', 'plugin', 'integration', 's14') as $part) {
    require_once FMWLK_PATH . 'includes/class-' . $part . '.php';
}
FMWLK_Plugin::boot();
FMWLK_Integration::boot();
FMWLK_S14::boot();
