<?php
/** Expects $title and $description; optional $page (current file name). */
require_once __DIR__ . '/functions.php';
$page = $page ?? basename($_SERVER['SCRIPT_NAME']);
$nav = [
    'index.php' => 'Home', 'about.php' => 'About', 'lifts.php' => 'Lifts',
    'services.php' => 'Services', 'gallery.php' => 'Gallery', 'contact.php' => 'Contact',
];
$schema = [
    '@context' => 'https://schema.org', '@type' => 'LocalBusiness',
    'name' => $site['name'], 'telephone' => $site['phone_link'],
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => $site['address'][0], 'addressLocality' => $site['address'][1],
        'addressRegion' => 'Andhra Pradesh', 'postalCode' => '521137', 'addressCountry' => 'IN'],
    'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $site['lat'], 'longitude' => $site['lng']],
    'openingHours' => 'Mo-Sa 09:00-18:00',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#2d0578">
    <link rel="icon" href="assets/img/favicon.png" type="image/png">
    <link rel="preload" href="assets/fonts/archivo.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg" aria-label="Main">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/img/mark-indigo.png" alt="" width="40" height="42">
                <span>Arkas <small>Elevators</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Open menu">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto">
                    <?php foreach ($nav as $file => $label): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $page === $file ? ' active' : '' ?>" href="<?= $file ?>"<?= $page === $file ? ' aria-current="page"' : '' ?>><?= $label ?></a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <a class="btn btn-brand ms-lg-3" href="tel:<?= e($site['phone_link']) ?>"><i class="bi bi-telephone-fill" aria-hidden="true"></i> <?= e($site['phone']) ?></a>
            </div>
        </div>
    </nav>
</header>
<main id="main">
