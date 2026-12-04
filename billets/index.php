<?php
$titrePage = 'Mes billets';
$pageActive = 'billets';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../config/connexion_samabillet.php';

$reference = trim($_GET['reference'] ?? '');
$billet = null;
$message = '';
$erreur = '';

if ($reference !== '') {
    try {
        $sql = "
            SELECT
                id,
                reference,
                numero_billet,
                nom,
                prenom,
                telephone,
                email,
                depart,
                destination,
                date_depart,
                nombre_places,
                prix_unitaire,
                montant_total,
                mode_paiement,
                statut_paiement,
                expiration,
                date_creation
            FROM billets
            WHERE reference = :reference
               OR numero_billet = :numero_billet
            LIMIT 1
        ";

        $requete = $pdoSamaBillet->prepare($sql);

        $requete->execute([
            'reference' => $reference,
            'numero_billet' => $reference
        ]);

        $billet = $requete->fetch();

        if (!$billet) {
            $message = 'Aucun billet trouvé avec cette référence ou ce numéro.';
        }

    } catch (PDOException $e) {
        error_log('Erreur recherche billet : ' . $e->getMessage());
        $erreur = 'Une erreur est survenue pendant la recherche. Vérifie la structure de la base de données.';
    }
}
?>

<section class="bienvenue">
    <div class="bienvenue-contenu">
        <span class="etiquette">VOS DOCUMENTS DE VOYAGE</span>
        <h2>Retrouvez vos billets 🎫</h2>
        <p>
            Recherchez un billet enregistré dans SamaBillet
            à partir de sa référence ou de son numéro.
        </p>
    </div>

    <div class="bienvenue-decoration">🎟️</div>
</section>

<section>
    <div class="titre-section">
        <div>
            <h2>Rechercher un billet</h2>
            <p>Exemple de référence : SB-9079284A55</p>
        </div>
    </div>

    <div class="formulaire">
        <form method="get" action="">
            <div class="form-group">
                <label for="reference">Référence ou numéro du billet</label>

                <input
                    type="text"
                    id="reference"
                    name="reference"
                    placeholder="Ex. : SB-9079284A55 ou BIL-123A39A6C3"
                    value="<?= htmlspecialchars(
                        $reference,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    required
                >
            </div>

            <button type="submit" class="bouton">
                🔍 Rechercher mon billet
            </button>
        </form>
    </div>
</section>

<?php if ($erreur !== ''): ?>
    <div class="message erreur">
        <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
    </div>

<?php elseif ($message !== ''): ?>
    <div class="message attention">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<?php if ($billet): ?>

    <section>
        <div class="titre-section">
            <div>
                <h2>Billet trouvé</h2>
                <p>Informations enregistrées dans SamaBillet.</p>
            </div>

            <span class="badge succes">Enregistrement trouvé</span>
        </div>

        <article class="billet">

            <div class="billet-entete">
                <h2>SamaBillet — Billet de transport</h2>

                <p>
                    Référence :
                    <?= htmlspecialchars(
                        $billet['reference'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>
            </div>

            <div class="billet-corps">

                <div class="grille-services">

                    <div>
                        <label>Numéro du billet</label>
                        <strong>
                            <?= htmlspecialchars(
                                $billet['numero_billet'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </div>

                    <div>
                        <label>Voyageur</label>
                        <strong>
                            <?= htmlspecialchars(
                                $billet['prenom'] . ' ' . $billet['nom'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </div>

                    <div>
                        <label>Téléphone</label>
                        <strong>
                            <?= htmlspecialchars(
                                $billet['telephone'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </div>

                    <div>
                        <label>Adresse e-mail</label>
                        <strong>
                            <?= htmlspecialchars(
                                $billet['email'] ?? 'Non renseignée',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </div>

                </div>

                <div class="billet-trajet">

                    <div>
                        <small>Départ</small>
                        <h3>
                            <?= htmlspecialchars(
                                $billet['depart'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </h3>
                    </div>

                    <span>→</span>

                    <div>
                        <small>Destination</small>
                        <h3>
                            <?= htmlspecialchars(
                                $billet['destination'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </h3>
                    </div>

                </div>

                <div class="grille-services">

                    <div>
                        <label>Date de départ</label>
                        <strong>
                            <?= htmlspecialchars(
                                $billet['date_depart'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </div>

                    <div>
                        <label>Nombre de places</label>
                        <strong>
                            <?= (int) $billet['nombre_places'] ?>
                        </strong>
                    </div>

                    <div>
                        <label>Prix unitaire</label>
                        <strong>
                            <?= number_format(
                                (float) $billet['prix_unitaire'],
                                0,
                                ',',
                                ' '
                            ) ?> FCFA
                        </strong>
                    </div>

                    <div>
                        <label>Montant total</label>
                        <strong>
                            <?= number_format(
                                (float) $billet['montant_total'],
                                0,
                                ',',
                                ' '
                            ) ?> FCFA
                        </strong>
                    </div>

                    <div>
                        <label>Mode de paiement</label>
                        <strong>
                            <?= htmlspecialchars(
                                $billet['mode_paiement'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </div>

                    <div>
                        <label>Statut du paiement</label>
                        <strong>
                            <?= htmlspecialchars(
                                $billet['statut_paiement'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </div>

                    <div>
                        <label>Expiration</label>
                        <strong>
                            <?= htmlspecialchars(
                                $billet['expiration'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </div>

                    <div>
                        <label>Date de création</label>
                        <strong>
                            <?= htmlspecialchars(
                                $billet['date_creation'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
                    </div>

                </div>
            </div>

            <div class="qr-section">
                <p>
                    Pour consulter le QR code, utilise la page du billet
                    dans SamaBillet. Son affichage pourra être intégré
                    directement ici dans une prochaine amélioration.
                </p>

                <button
                    type="button"
                    class="bouton"
                    onclick="window.print()"
                >
                    🖨️ Imprimer cette page
                </button>
            </div>

        </article>
    </section>

<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>