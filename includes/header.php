<?php
// includes/header.php - Shared page top: document head, brand row, card start, and flash banner.

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Atrium') ?> | Atrium</title>
    <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="page">
        <div class="brand">
            <img class="brand-logo" src="assets/img/logo.svg" alt="" width="28" height="28">
            <span class="brand-name">Atrium</span>
        </div>
        <section class="card">
<?php if ($flash !== null): ?>
            <?= alert($flash['type'], $flash['message']) ?>
<?php endif; ?>
