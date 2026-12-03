<?php
// Local loopback only, with production-shaped canonical URLs.
$_SERVER['HTTPS']='on';$_SERVER['SERVER_PORT']='443';$_SERVER['HTTP_HOST']='forjamineirad20.com.br';
$p=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if($p!=='/'&&is_file(__DIR__.$p))return false;
require __DIR__.'/index.php';
