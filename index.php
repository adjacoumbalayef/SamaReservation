<?php
$titrePage = 'Tableau de bord';
$pageActive = 'accueil';

require __DIR__ . '/includes/header.php';
?>

<section class="bienvenue">
    <div class="bienvenue-contenu">
        <span class="etiquette">VOTRE ESPACE DE TRANSPORT</span>

        <h2>Bienvenue sur Sama Réservation 👋</h2>

        <p>
            Réservez vos déplacements en bus ou en bateau depuis une seule
            plateforme. Retrouvez vos billets, vos reçus et vos réservations
            au même endroit.
        </p>
    </div>

    <div class="bienvenue-decoration">✈</div>
</section>

<section class="section-services">
    <div class="titre-section">
        <div>
            <h2>Nos services de transport</h2>
            <p>Choisissez le service qui correspond à votre voyage.</p>
        </div>
    </div>

    <div class="grille-services">

        <!-- SAMABILLET -->
        <article class="carte-service">
            <div class="service-icone bus">🚌</div>

            <span class="service-categorie">
                TRANSPORT TERRESTRE
            </span>

            <h3>SamaBillet</h3>

            <p>
                Accédez à votre application de réservation de bus,
                aux billets électroniques et aux QR codes.
            </p>

            <a
                href="../SamaBillet/index.php"
                class="bouton-service"
            >
                Accéder à SamaBillet <span>→</span>
            </a>
        </article>

        <!-- SAMAVOYAGE -->
        <article class="carte-service">
            <div class="service-icone bateau">🚢</div>

            <span class="service-categorie">
                TRANSPORT MARITIME
            </span>

            <h3>SamaVoyage</h3>

            <p>
                Accédez aux réservations maritimes, aux informations
                de voyage, aux billets et aux reçus.
            </p>

            <a
                href="../SamaVoyage1/index.php"
                class="bouton-service"
            >
                Accéder à SamaVoyage <span>→</span>
            </a>
        </article>

        <!-- GOREE EXPRESS -->
        <article class="carte-service">
            <div class="service-icone goree">⚓</div>

            <span class="service-categorie">
                TRAVERSÉES DE GORÉE
            </span>

            <h3>Gorée Express</h3>

            <p>
                Consultez les traversées Dakar–Gorée et accédez
                aux réservations de billets de chaloupe.
            </p>

            <a
                href="../GoreeExpress/index.php"
                class="bouton-service"
            >
                Accéder à Gorée Express <span>→</span>
            </a>
        </article>

    </div>
</section>

<section class="section-raccourcis">
    <div class="titre-section">
        <div>
            <h2>Accès rapide</h2>
            <p>Retrouvez facilement vos documents de voyage.</p>
        </div>
    </div>

    <div class="grille-raccourcis">

        <a href="billets/index.php" class="raccourci">
            <span class="raccourci-icone">🎫</span>

            <span>
                <strong>Mes billets</strong>
                <small>Retrouver un billet électronique</small>
            </span>

            <span class="fleche">→</span>
        </a>

        <a href="recus/index.php" class="raccourci">
            <span class="raccourci-icone">🧾</span>

            <span>
                <strong>Mes reçus</strong>
                <small>Consulter et imprimer un reçu</small>
            </span>

            <span class="fleche">→</span>
        </a>

        <a href="historique/index.php" class="raccourci">
            <span class="raccourci-icone">◷</span>

            <span>
                <strong>Historique</strong>
                <small>Retrouver ses réservations</small>
            </span>

            <span class="fleche">→</span>
        </a>

    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>