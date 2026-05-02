<?php
// includes/header.php - Inclure en haut de chaque page
// Usage : include 'includes/header.php'; (depuis racine)
//         include '../includes/header.php'; (depuis sous-dossier)
if (!defined('PAGE_TITLE')) define('PAGE_TITLE', 'HerVoice');
if (!defined('BASE_PATH')) define('BASE_PATH', '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(PAGE_TITLE) ?> — HerVoice</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_PATH ?>assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="<?= BASE_PATH ?>index.php" class="logo">Her<span>Voice</span></a>
    <div class="nav-links">
        <a href="<?= BASE_PATH ?>index.php">Accueil</a>
        <a href="<?= BASE_PATH ?>temoignages.php">Témoignages</a>
        <a href="<?= BASE_PATH ?>statistiques.php">Statistiques</a>
        <a href="<?= BASE_PATH ?>ressources.php">Ressources</a>
    </div>
    <a href="<?= BASE_PATH ?>soumettre.php" class="btn-nav">Partager ✦</a>
    <button class="burger" onclick="toggleMenu()">☰</button>
</nav>
<div class="nav-mobile" id="navMobile">
    <a href="<?= BASE_PATH ?>index.php">Accueil</a>
    <a href="<?= BASE_PATH ?>temoignages.php">Témoignages</a>
    <a href="<?= BASE_PATH ?>statistiques.php">Statistiques</a>
    <a href="<?= BASE_PATH ?>ressources.php">Ressources</a>
    <a href="<?= BASE_PATH ?>soumettre.php">Partager</a>
</div>
