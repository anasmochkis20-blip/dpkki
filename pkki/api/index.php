<?php
error_reporting(0);
ini_set('display_errors', 0);

$baseDir = __DIR__ . '/dkk/dk2';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (strpos($uri, '/pages/') === 0) {
    $newUri = str_replace('/pages/', '/', $uri);
    header("Location: " . $newUri, true, 301);
    exit;
}

// توجيه الرابط الرئيسي مباشرة إلى login.php بدلاً من index.php المحذوف
if ($uri === '/' || $uri === '') {
    $loginFile = file_exists($baseDir . '/login.php') ? $baseDir . '/login.php' : $baseDir . '/pages/login.php';
    chdir(dirname($loginFile));
    require $loginFile;
    exit;
}

$file = $baseDir . $uri;
if (!file_exists($file) && file_exists($baseDir . '/pages' . $uri)) {
    $file = $baseDir . '/pages' . $uri;
}

if (file_exists($file) && !is_dir($file)) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    
    if ($ext === 'php') {
        chdir(dirname($file));
        require $file;
        exit;
    }

    // إرسال الصور وملفات CSS/JS بشكل صحيح لبيئة Vercel
    $mimeTypes = [
        'svg'  => 'image/svg+xml',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'ico'  => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2'
    ];

    header('Content-Type: ' . ($mimeTypes[$ext] ?? 'application/octet-stream'));
    readfile($file);
    exit;
}

// في حال عدم وجود الرابط، يفتح login.php
$loginFile = file_exists($baseDir . '/login.php') ? $baseDir . '/login.php' : $baseDir . '/pages/login.php';
chdir(dirname($loginFile));
require $loginFile;
exit;
