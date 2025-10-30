<?php
// config.php

// Timezone used for logs and scheduled tasks.
date_default_timezone_set('America/Recife');

// Derive BASE_URL dynamically (supports proxies/CDN headers).
define('BASE_URL', (function () {
    $https = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    );
    $scheme = $https ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $base   = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\');
    return rtrim("$scheme://$host$base", '/');
})());

// ------------------------------------------------------------------
// WhatsApp / Meta configuration (always load from environment vars).
// ------------------------------------------------------------------
$whatsappToken        = getenv('WHATSAPP_TOKEN')        ?: '';
$whatsappPhoneId      = getenv('WHATSAPP_PHONE_ID')     ?: '';
$whatsappWabaId       = getenv('WHATSAPP_WABA_ID')      ?: '';
$whatsappVerifyToken  = getenv('WHATSAPP_VERIFY_TOKEN') ?: '';
$metaAppSecret        = getenv('META_APP_SECRET')       ?: '';
$metaGraphVersion     = getenv('META_GRAPH_VERSION')    ?: 'v20.0';

define('WHATSAPP_TOKEN',        $whatsappToken);
define('WHATSAPP_PHONE_ID',     $whatsappPhoneId);
define('WHATSAPP_WABA_ID',      $whatsappWabaId);
define('WHATSAPP_VERIFY_TOKEN', $whatsappVerifyToken);
define('META_APP_SECRET',       $metaAppSecret);
define('META_GRAPH_VERSION',    $metaGraphVersion);

// Mirror constants back into environment variables for legacy scripts.
if ($whatsappToken !== '') {
    putenv('META_ACCESS_TOKEN=' . $whatsappToken);
}
if ($whatsappVerifyToken !== '') {
    putenv('META_VERIFY_TOKEN=' . $whatsappVerifyToken);
}
if ($metaAppSecret !== '') {
    putenv('META_APP_SECRET=' . $metaAppSecret);
}
putenv('META_GRAPH_VERSION=' . META_GRAPH_VERSION);

if ($whatsappToken === '') {
    error_log('[config.php] WHATSAPP_TOKEN is empty. Configure your environment variables.');
}
