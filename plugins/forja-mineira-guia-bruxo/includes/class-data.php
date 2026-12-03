<?php
if (!defined('ABSPATH')) { exit; }
final class FMWLK_Data {
    private static $loaded = false;
    private static $data = null;
    public static function anchors() {
        return array('visao-geral','estilos','criacao','progressao','mecanicas','patronos','magias','invocacoes','talentos','equipamentos','como-jogar','multiclasse','blueprints','continue-na-forja','faq','referencias');
    }
    public static function validate($data) {
        return is_array($data) && isset($data['schemaVersion'], $data['baseline'], $data['htmlSha256'], $data['anchors'], $data['gates'])
            && isset($data['stage'], $data['externalHtmlSha256']) && '09D' === $data['stage']
            && 'f0363f3b8d44b77d31ff1d713b8b722fa8988d09cbf946fec98a17e1819eab52' === $data['externalHtmlSha256']
            && 1 === $data['schemaVersion'] && 'R25-08E' === $data['baseline']
            && 'ec21ee6cd1b5c672247c0f8362cb1e42db82af5ed7af63b12a42f624cc7e8e36' === $data['htmlSha256']
            && self::anchors() === $data['anchors']
            && is_array($data['gates'])
            && array_key_exists('publicRuntime', $data['gates']) && false === $data['gates']['publicRuntime']
            && array_key_exists('cluster', $data['gates']) && false === $data['gates']['cluster']
            && array_key_exists('c09', $data['gates']) && false === $data['gates']['c09'];
    }
    public static function verify_projections() {
        $hashes = array(
            'h3' => 'fe53d3d8014e0858ba6ef6412f4b25cd993a31294fc104684cbd0b7fb0f7810c',
            'h4' => '98527383a95474b26ee217c5f40c8f7194fd14e60dc661fc0f8f9905c69f786f',
            'h5' => 'bd8d29d4b1bd660c487f950f6c656555efc3469b0966a3804adb4ccf62b46561',
            'h6' => '5a3a5890b4f84ee8c9ba6f1ae2c3c00e8915c9d781947c965f66cce614fb7392'
        );
        foreach ($hashes as $key => $hash) {
            $path = FMWLK_PATH . 'data/projection-' . $key . '.json';
            if (!is_readable($path) || hash_file('sha256', $path) !== $hash) { return false; }
        }
        return true;
    }
    private static function templates_available() {
        $files = array('guide','hero','factbar','index-access','navigation');
        foreach (self::anchors() as $i => $anchor) {
            if (13 === $i) { continue; } // S14 never included before gate 14.
            $files[] = sprintf('sections/s%02d-%s', $i+1, $anchor);
        }
        foreach (array('rajada','controle','lamina','tomo','corrente','hibrido') as $name) {
            $files[] = 'blueprints/' . $name;
        }
        foreach ($files as $file) {
            if (!is_readable(FMWLK_PATH . 'templates/' . $file . '.php')) { return false; }
        }
        return true;
    }
    public static function load() {
        if (self::$loaded) { return self::$data; }
        self::$loaded = true;
        $path = FMWLK_PATH . 'data/contract.json';
        if (!is_readable($path)) { return null; }
        $raw = file_get_contents($path);
        if (false === $raw) { return null; }
        $data = json_decode($raw, true);
        if (JSON_ERROR_NONE === json_last_error() && self::validate($data) && self::verify_projections() && self::templates_available()) { self::$data = $data; }
        return self::$data;
    }
}
