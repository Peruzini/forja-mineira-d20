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
            && 1 === $data['schemaVersion'] && 'R25-08E' === $data['baseline']
            && 'ec21ee6cd1b5c672247c0f8362cb1e42db82af5ed7af63b12a42f624cc7e8e36' === $data['htmlSha256']
            && self::anchors() === $data['anchors']
            && is_array($data['gates'])
            && array_key_exists('publicRuntime', $data['gates']) && false === $data['gates']['publicRuntime']
            && array_key_exists('cluster', $data['gates']) && false === $data['gates']['cluster']
            && array_key_exists('c09', $data['gates']) && false === $data['gates']['c09'];
    }
    public static function load() {
        if (self::$loaded) { return self::$data; }
        self::$loaded = true;
        $path = FMWLK_PATH . 'data/contract.json';
        if (!is_readable($path)) { return null; }
        $raw = file_get_contents($path);
        if (false === $raw) { return null; }
        $data = json_decode($raw, true);
        if (JSON_ERROR_NONE === json_last_error() && self::validate($data)) { self::$data = $data; }
        return self::$data;
    }
}
