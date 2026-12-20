<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$clean = rtrim($uri, '/');
if ($clean === '') $clean = '/';
$base = preg_replace('/\.(php|html?|htm)$/i', '', $clean);

$unauthorizedRoutes = [
  '/partnerships',
  '/investors-desk',
  '/care',
  '/careers',
  '/chat',
  '/gernt',
  '/cohort-095',
  '/node-95',
  '/tussuruct',
  '/sib-rt',
  '/internal',
  '/admin',
  '/login',
  '/portal',
  '/employee',
  '/vault',
  '/logs',
  '/telemetry',
  '/trials',
  '/sb-104',
  '/sb-182',
  '/sb-219',
  '/sb-275',
  '/sb-301',
  '/sb-388',
  '/sb-440',
  '/redmond',
  '/legal',
  '/sealed',
];

if (in_array($base, $unauthorizedRoutes, true)) {
  http_response_code(401);
  require __DIR__ . '/401.php';
  return true;
}

$file = __DIR__ . $uri;
if ($uri !== '/' && is_dir($file)) {
  if (is_file($file . '/index.html')) {
    header('Content-Type: text/html; charset=utf-8');
    readfile($file . '/index.html');
    return true;
  }
  if (is_file($file . '/index.php')) {
    require $file . '/index.php';
    return true;
  }
}
if ($uri !== '/' && is_file($file)) {
  return false;
}
if ($uri === '/') {
  require __DIR__ . '/index.php';
  return true;
}
if (is_file(__DIR__ . $base . '.php')) {
  require __DIR__ . $base . '.php';
  return true;
}
if (is_file(__DIR__ . $base . '.html')) {
  header('Content-Type: text/html; charset=utf-8');
  readfile(__DIR__ . $base . '.html');
  return true;
}

http_response_code(404);
require __DIR__ . '/404.php';
