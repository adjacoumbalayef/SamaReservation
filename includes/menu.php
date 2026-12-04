<?php
$pageActive = $pageActive ?? 'accueil';
$menus = [
    [
        'id' => 'accueil',
        'nom' => 'Accueil',
        'icone' => '⌂',
        'url' => '/SamaReservation/index.php'
    ],
    [
        'id' => 'samabillet',
        'nom' => 'SamaBillet',
        'icone' => '🚌',
        'url' => '/SamaBillet/index.php'
    ],
    [
        'id' => 'samavoyage',
        'nom' => 'SamaVoyage',
        'icone' => '🚢',
        'url' => '/SamaVoyage1/index.php'
    ],
    [
        'id' => 'goree',
        'nom' => 'Gorée Express',
        'icone' => '⚓',
        'url' => '/GoreeExpress/index.php'
    ],
    [
        'id' => 'billets',
        'nom' => 'Mes billets',
        'icone' => '🎫',
        'url' => '/SamaReservation/billets/index.php'
    ],
    [
        'id' => 'recus',
        'nom' => 'Mes reçus',
        'icone' => '🧾',
        'url' => '/SamaReservation/recus/index.php'
    ],
    [
        'id' => 'historique',
        'nom' => 'Historique',
        'icone' => '◷',
        'url' => '/SamaReservation/historique/index.php'
    ]
];
?>
<nav class="navigation-principale">
    <a href="/SamaReservation/index.php" class="logo-navigation">
        <span class="logo-sr">SR</span>
        <span class="logo-texte">
            <strong>Sama Réservation</strong>
            <small>Transport au Sénégal</small>
        </span>
    </a>
    <button
        type="button"
        class="bouton-menu"
        id="boutonMenu"
        aria-label="Afficher le menu"
        aria-expanded="false"
        aria-controls="liensNavigation"
    >
        ☰
    </button>
    <div class="liens-navigation" id="liensNavigation">
        <?php foreach ($menus as $lien): ?>
            <a
                href="<?= htmlspecialchars($lien['url'], ENT_QUOTES, 'UTF-8') ?>"
                class="lien-navigation <?= $pageActive === $lien['id'] ? 'actif' : '' ?>"
                <?= $pageActive === $lien['id'] ? 'aria-current="page"' : '' ?>
            >
                <span class="navigation-icone"><?= $lien['icone'] ?></span>
                <span><?= htmlspecialchars($lien['nom'], ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</nav>