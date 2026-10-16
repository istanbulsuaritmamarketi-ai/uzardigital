<?php

/**
 * Laravel Built-in Web Server Router
 * Emulates Apache's mod_rewrite functionality
 */
$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// Statik dosyaları (CSS, JS, resimler vb.) doğrudan sun
if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';
