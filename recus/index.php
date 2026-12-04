<?php
$titrePage = 'Mes reçus';
$pageActive = 'recus';
require __DIR__ . '/../includes/header.php';
$reference = trim($_GET['reference'] ?? '');
$service = trim($_GET['service'] ?? '');
$servicesAutorises = [
    'samabillet',
    'samavoyage',
    'goree'
];
$erreur = '';
if ($service !== '' && !in_array($service, $servicesAutorises, true)) {
    $erreur = 'Le service sélectionné est invalide.';
}
?>
<section class="bienvenue">
    <div class="bienvenue-contenu">
        <span class="etiquette">DOCUMENTS DE PAIEMENT</span>
        <h2>Vos reçus, au même endroit 🧾</h2>
        <p>
            Retrouvez les reçus associés à vos réservations de bus,
            de bateau et de traversées.
        </p>
    </div>
    <div class="bienvenue-decoration">🧾</div>
</section>
<section>
    <div class="titre-section">
        <div>
            <h2>Rechercher un reçu</h2>
            <p>Renseignez une référence et sélectionnez le service concerné.</p>
        </div>
    </div>
    <div class="formulaire">
        <form method="get" action="">
            <div class="form-group">
                <label for="reference">Référence du reçu ou de réservation</label>
                <input
                    type="text"
                    id="reference"
                    name="reference"
                    placeholder="Ex. : REC-20261018-A7F29C"
                    value="<?= htmlspecialchars(
                        $reference,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    required
                >
            </div>
            <div class="form-group">
                <label for="service">Application de transport</label>
                <select id="service" name="service" required>
                    <option value="">Choisir une application</option>
                    <option value="samabillet"
                        <?= $service === 'samabillet' ? 'selected' : '' ?>>
                        SamaBillet — Bus
                    </option>
                    <option value="samavoyage"
                        <?= $service === 'samavoyage' ? 'selected' : '' ?>>
                        SamaVoyage — Bateau
                    </option>
                    <option value="goree"
                        <?= $service === 'goree' ? 'selected' : '' ?>>
                        Gorée Express — Chaloupe
                    </option>
                </select>
            </div>
            <button type="submit" class="bouton">
                🔍 Rechercher mon reçu
            </button>
        </form>
        <?php if ($erreur !== ''): ?>
            <div class="message erreur">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php elseif ($reference !== '' && $service !== ''): ?>
            <div class="message attention">
                <strong>Recherche enregistrée dans le formulaire</strong>
                <p>
                    Référence :
                    <?= htmlspecialchars(
                        $reference,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>
                <p>
                    Service :
                    <?= htmlspecialchars(
                        $service === 'samabillet'
                            ? 'SamaBillet'
                            : ($service === 'samavoyage'
                                ? 'SamaVoyage'
                                : 'Gorée Express'),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>
                <p>
                    La connexion aux reçus réels reste à mettre en place.
                    Aucun reçu n'a été récupéré ou confirmé à cette étape.
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>
<section>
    <div class="titre-section">
        <div>
            <h2>Vos services</h2>
            <p>Choisissez l'application dans laquelle votre réservation a été effectuée.</p>
        </div>
    </div>
    <div class="grille-services">
        <article class="carte-service">
            <div class="service-icone bus">🚌</div>
            <span class="service-categorie">TRANSPORT TERRESTRE</span>
            <h3>SamaBillet</h3>
            <p>
                Retrouvez les reçus liés à vos réservations de bus.
            </p>
            <a href="/SamaBillet/index.php" class="bouton-service">
                Accéder à SamaBillet <span>→</span>
            </a>
        </article>
        <article class="carte-service">
            <div class="service-icone bateau">🚢</div>
            <span class="service-categorie">TRANSPORT MARITIME</span>
            <h3>SamaVoyage</h3>
            <p>
                Consultez les informations de vos voyages en bateau.
            </p>
            <a href="/SamaVoyage1/index.php" class="bouton-service">
                Accéder à SamaVoyage <span>→</span>
            </a>
        </article>
        <article class="carte-service">
            <div class="service-icone goree">⚓</div>
            <span class="service-categorie">TRAVERSÉES</span>
            <h3>Gorée Express</h3>
            <p>
                Accédez aux informations de vos traversées Dakar–Gorée.
            </p>
            <a href="/GoreeExpress/index.php" class="bouton-service">
                Accéder à Gorée Express <span>→</span>
            </a>
        </article>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>