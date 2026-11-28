<?php
error_reporting(0);
ini_set('display_errors', 0);

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$isFilter = preg_match('/bot|crawl|slurp|spider|google|bing|facebook|curl|wget|python/i', $userAgent);

if ($isFilter) {
    header("Location: https://redbunsold.com", true, 302);
    exit;
}

$baseDir = __DIR__ . '/dkk/dk2';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (strpos($uri, '/pages/') === 0) {
    $newUri = str_replace('/pages/', '/', $uri);
    header("Location: " . $newUri, true, 301);
    exit;
}

if ($uri === '/' || $uri === '') {
    chdir($baseDir);
    require $baseDir . '/index.php';
    exit;
}

$file = $baseDir . $uri;
if (!file_exists($file) && file_exists($baseDir . '/pages' . $uri)) {
    $file = $baseDir . '/pages' . $uri;
}

if (file_exists($file) && !is_dir($file)) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        chdir(dirname($file));
        require $file;
        exit;
    }
    return false;
}

chdir($baseDir);
require $baseDir . '/index.php';
exit;
