<?php
$site  = require __DIR__ . '/config.php';
$lifts = require __DIR__ . '/lifts.php';

/** Escape for HTML output. */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** WhatsApp chat link with a prefilled message, or '' when no number is set. */
function whatsapp_link($message)
{
    global $site;
    return $site['whatsapp'] === '' ? '' : 'https://wa.me/' . $site['whatsapp'] . '?text=' . rawurlencode($message);
}
