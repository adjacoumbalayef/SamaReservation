<?php
$titrePage = $titrePage ?? 'Tableau de bord';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?>
        | Sama Réservation
    </title>
    <link rel="stylesheet" href="/SamaReservation/css/style.css?v=3">
</head>
<body>
<div class="application">
    <?php require __DIR__ . '/menu.php'; ?>
    <div class="zone-principale">
        <header class="barre-haute">
            <div class="barre-titre">
                <span class="petit-titre">ESPACE TRANSPORT</span>
                <h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></h1>
            </div>
            <div class="profil-utilisateur">
                <div class="avatar">SR</div>
                <div class="profil-texte">
                    <strong>Bienvenue</strong>
                    <span>Votre espace de transport</span>
                </div>
            </div>
        </header>
        <main class="contenu">