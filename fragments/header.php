<?php // Début commun des pages ; $pageTitle est défini avant l'inclusion. ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> · Ateliers</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<header>
    <p><a href="<?= BASE_URL ?>/index.php">Programme des ateliers</a></p>
    <nav>
        <a href="<?= BASE_URL ?>/index.php">Programme</a>
    </nav>
</header>
    <main>
