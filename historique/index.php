<?php
$titrePage = 'Historique général des billets';
$pageActive = 'historique';

require __DIR__ . '/../includes/header.php';

date_default_timezone_set('Africa/Dakar');

$billets = [];
$erreursSources = [];

$recherche = trim($_GET['recherche'] ?? '');
$application = $_GET['application'] ?? 'tous';

/*
|--------------------------------------------------------------------------
| Connexions aux trois bases de données existantes
|--------------------------------------------------------------------------
*/

function connexionHistorique(string $base): PDO
{
    return new PDO(
        "mysql:host=localhost;dbname={$base};charset=utf8mb4",
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
}

/*
|--------------------------------------------------------------------------
| 1. HISTORIQUE SAMABILLET
|--------------------------------------------------------------------------
*/

try {
    $pdo = connexionHistorique('samabillet');

    $sql = "
        SELECT
            b.reference,
            b.numero_billet,
            b.nom,
            b.prenom,
            b.telephone,
            b.depart,
            b.destination,
            b.date_depart,
            b.nombre_places,
            b.montant_total,
            b.mode_paiement,
            b.statut_paiement,
            b.expiration,
            b.date_creation
        FROM billets b
        ORDER BY b.date_creation DESC
    ";

    $stmt = $pdo->query($sql);

    foreach ($stmt->fetchAll() as $ligne) {
        $billets[] = [
            'application' => 'SamaBillet',
            'reference' => $ligne['reference'] ?? '',
            'numero' => $ligne['numero_billet'] ?? '',
            'nom_complet' => trim(
                ($ligne['prenom'] ?? '') . ' ' . ($ligne['nom'] ?? '')
            ),
            'telephone' => $ligne['telephone'] ?? '',
            'depart' => $ligne['depart'] ?? '',
            'destination' => $ligne['destination'] ?? '',
            'date_depart' => $ligne['date_depart'] ?? '',
            'places' => $ligne['nombre_places'] ?? 0,
            'montant' => $ligne['montant_total'] ?? 0,
            'paiement' => $ligne['mode_paiement'] ?? '',
            'statut' => $ligne['statut_paiement'] ?? '',
            'expiration' => $ligne['expiration'] ?? '',
            'date_creation' => $ligne['date_creation'] ?? ''
        ];
    }
} catch (Throwable $e) {
    error_log('Historique SamaBillet : ' . $e->getMessage());
    $erreursSources[] = 'SamaBillet';
}

/*
|--------------------------------------------------------------------------
| 2. HISTORIQUE SAMAVOYAGE
|--------------------------------------------------------------------------
|
| Les informations du voyageur et du trajet sont dans reservations.
| La table billets relie chaque billet à sa réservation par reservation_id.
*/

try {
    $pdo = connexionHistorique('samavoyage1');

    $sql = "
        SELECT
            r.reference,
            b.numero_billet,
            r.nom,
            r.prenom,
            r.telephone,
            r.depart,
            r.destination,
            r.date_depart,
            r.nombre_places,
            r.montant_total,
            r.mode_paiement,
            r.statut_paiement,
            b.expiration,
            b.date_creation
        FROM billets b
        INNER JOIN reservations r
            ON r.id = b.reservation_id
        ORDER BY b.date_creation DESC
    ";

    $stmt = $pdo->query($sql);

    foreach ($stmt->fetchAll() as $ligne) {
        $billets[] = [
            'application' => 'SamaVoyage',
            'reference' => $ligne['reference'] ?? '',
            'numero' => $ligne['numero_billet'] ?? '',
            'nom_complet' => trim(
                ($ligne['prenom'] ?? '') . ' ' . ($ligne['nom'] ?? '')
            ),
            'telephone' => $ligne['telephone'] ?? '',
            'depart' => $ligne['depart'] ?? '',
            'destination' => $ligne['destination'] ?? '',
            'date_depart' => $ligne['date_depart'] ?? '',
            'places' => $ligne['nombre_places'] ?? 0,
            'montant' => $ligne['montant_total'] ?? 0,
            'paiement' => $ligne['mode_paiement'] ?? '',
            'statut' => $ligne['statut_paiement'] ?? '',
            'expiration' => $ligne['expiration'] ?? '',
            'date_creation' => $ligne['date_creation'] ?? ''
        ];
    }
} catch (Throwable $e) {
    error_log('Historique SamaVoyage : ' . $e->getMessage());
    $erreursSources[] = 'SamaVoyage';
}

/*
|--------------------------------------------------------------------------
| 3. HISTORIQUE GOREE EXPRESS
|--------------------------------------------------------------------------
|
| Le billet est relié à la réservation et à la traversée.
*/

try {
    $pdo = connexionHistorique('goree_express1');

    $sql = "
        SELECT
            r.reference,
            b.numero_billet,
            r.nom,
            r.prenom,
            r.telephone,
            t.depart,
            t.destination,
            t.date_depart,
            r.nombre_places,
            r.montant_total,
            r.mode_paiement,
            r.statut_paiement,
            b.expiration,
            b.date_creation
        FROM billets b
        INNER JOIN reservations r
            ON r.id = b.reservation_id
        LEFT JOIN traversees t
            ON t.id = b.traversee_id
        ORDER BY b.date_creation DESC
    ";

    $stmt = $pdo->query($sql);

    foreach ($stmt->fetchAll() as $ligne) {
        $billets[] = [
            'application' => 'Gorée Express',
            'reference' => $ligne['reference'] ?? '',
            'numero' => $ligne['numero_billet'] ?? '',
            'nom_complet' => trim(
                ($ligne['prenom'] ?? '') . ' ' . ($ligne['nom'] ?? '')
            ),
            'telephone' => $ligne['telephone'] ?? '',
            'depart' => $ligne['depart'] ?? '',
            'destination' => $ligne['destination'] ?? '',
            'date_depart' => $ligne['date_depart'] ?? '',
            'places' => $ligne['nombre_places'] ?? 0,
            'montant' => $ligne['montant_total'] ?? 0,
            'paiement' => $ligne['mode_paiement'] ?? '',
            'statut' => $ligne['statut_paiement'] ?? '',
            'expiration' => $ligne['expiration'] ?? '',
            'date_creation' => $ligne['date_creation'] ?? ''
        ];
    }
} catch (Throwable $e) {
    error_log('Historique Gorée Express : ' . $e->getMessage());
    $erreursSources[] = 'Gorée Express';
}

/*
|--------------------------------------------------------------------------
| 4. FILTRAGE ET TRI
|--------------------------------------------------------------------------
*/

$billets = array_values(array_filter(
    $billets,
    function (array $billet) use ($recherche, $application): bool {
        $applicationCorrespond =
            $application === 'tous'
            || $billet['application'] === $application;

        $texte = implode(' ', [
            $billet['reference'],
            $billet['numero'],
            $billet['nom_complet'],
            $billet['telephone']
        ]);

        $rechercheCorrespond =
            $recherche === ''
            || stripos($texte, $recherche) !== false;

        return $applicationCorrespond && $rechercheCorrespond;
    }
));

usort($billets, function (array $a, array $b): int {
    return strcmp(
        (string) $b['date_creation'],
        (string) $a['date_creation']
    );
});

$totalBillets = count($billets);
?>

<section class="bienvenue">
    <div class="bienvenue-contenu">
        <span class="etiquette">TOUTES VOS RÉSERVATIONS</span>
        <h2>Historique général des billets</h2>
        <p>
            Retrouvez vos billets SamaBillet, SamaVoyage
            et Gorée Express depuis une seule page.
        </p>
    </div>
    <div class="bienvenue-decoration">🎫</div>
</section>

<?php if (!empty($erreursSources)): ?>
    <div class="message attention">
        Certaines sources n'ont pas pu être chargées :
        <?= htmlspecialchars(
            implode(', ', $erreursSources),
            ENT_QUOTES,
            'UTF-8'
        ) ?>.
        Vérifie leurs connexions et les colonnes des tables concernées.
        Les résultats affichés peuvent être incomplets.
    </div>
<?php endif; ?>

<section>
    <div class="titre-section">
        <div>
            <h2>Mes billets</h2>
            <p>
                <?= $totalBillets ?>
                résultat(s) trouvé(s).
            </p>
        </div>
    </div>

    <div class="formulaire">
        <form method="get" action="">
            <div class="form-group">
                <label for="application">Application</label>
                <select id="application" name="application">
                    <option value="tous"
                        <?= $application === 'tous' ? 'selected' : '' ?>>
                        Toutes les applications
                    </option>

                    <option value="SamaBillet"
                        <?= $application === 'SamaBillet' ? 'selected' : '' ?>>
                        SamaBillet
                    </option>

                    <option value="SamaVoyage"
                        <?= $application === 'SamaVoyage' ? 'selected' : '' ?>>
                        SamaVoyage
                    </option>

                    <option value="Gorée Express"
                        <?= $application === 'Gorée Express' ? 'selected' : '' ?>>
                        Gorée Express
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="recherche">
                    Nom, téléphone, référence ou numéro du billet
                </label>

                <input
                    type="search"
                    id="recherche"
                    name="recherche"
                    value="<?= htmlspecialchars(
                        $recherche,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    placeholder="Ex. : Awa, 77..., SB-..."
                >
            </div>

            <button type="submit" class="bouton">
                🔍 Rechercher
            </button>

            <a
                href="/SamaReservation/historique/index.php"
                class="bouton"
                style="display:inline-block;text-decoration:none;margin-top:10px;"
            >
                Réinitialiser
            </a>
        </form>
    </div>
</section>

<section>
    <?php if (empty($billets)): ?>
        <div class="message attention">
            Aucun billet ne correspond à ta recherche.
        </div>
    <?php else: ?>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;background:#fff;">
                <thead>
                    <tr style="background:#20294A;color:white;">
                        <th style="padding:12px;text-align:left;">Application</th>
                        <th style="padding:12px;text-align:left;">Référence</th>
                        <th style="padding:12px;text-align:left;">Voyageur</th>
                        <th style="padding:12px;text-align:left;">Trajet</th>
                        <th style="padding:12px;text-align:left;">Départ</th>
                        <th style="padding:12px;text-align:left;">Places</th>
                        <th style="padding:12px;text-align:left;">Montant</th>
                        <th style="padding:12px;text-align:left;">Paiement</th>
                        <th style="padding:12px;text-align:left;">Statut</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($billets as $billet): ?>
                        <tr style="border-bottom:1px solid #E5E8F0;">
                            <td style="padding:12px;">
                                <?= htmlspecialchars(
                                    $billet['application'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td style="padding:12px;">
                                <strong>
                                    <?= htmlspecialchars(
                                        $billet['reference'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </strong>
                                <br>
                                <small>
                                    <?= htmlspecialchars(
                                        $billet['numero'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </small>
                            </td>

                            <td style="padding:12px;">
                                <?= htmlspecialchars(
                                    $billet['nom_complet'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                                <br>
                                <small>
                                    <?= htmlspecialchars(
                                        $billet['telephone'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </small>
                            </td>

                            <td style="padding:12px;">
                                <?= htmlspecialchars(
                                    $billet['depart'] . ' → ' . $billet['destination'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td style="padding:12px;">
                                <?= htmlspecialchars(
                                    $billet['date_depart'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td style="padding:12px;">
                                <?= (int) $billet['places'] ?>
                            </td>

                            <td style="padding:12px;">
                                <?= number_format(
                                    (float) $billet['montant'],
                                    0,
                                    ',',
                                    ' '
                                ) ?> FCFA
                            </td>

                            <td style="padding:12px;">
                                <?= htmlspecialchars(
                                    $billet['paiement'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td style="padding:12px;">
                                <?= htmlspecialchars(
                                    $billet['statut'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>