<?php
require_once 'api/config.php';

redirigerSi(!estConnecte(), 'connexion.php');

$utilisateurId = $_SESSION['utilisateur_id'];

$stmt = $pdo->prepare("
    SELECT r.*, c.nom AS chambre_nom, c.image AS chambre_image, c.type AS chambre_type
    FROM reservations r
    JOIN chambres c ON r.chambre_id = c.id
    WHERE r.utilisateur_id = :utilisateur_id
    ORDER BY r.date_reservation DESC
");
$stmt->execute([':utilisateur_id' => $utilisateurId]);
$reservations = $stmt->fetchAll();

$labelsStatut = [
    'en_attente' => ['Confirmation en attente', 'badge-attente'],
    'confirmee' => ['Confirmée', 'badge-confirmee'],
    'annulee' => ['Annulée', 'badge-annulee'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte — Hotel Confort</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="navbar">
        <a href="index.php" class="logo">Hotel <span>Confort</span></a>
        <button class="menu-toggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
        <nav class="nav-links">
            <a href="index.php">Accueil</a>
            <a href="chambres.php">Chambres</a>
            <a href="a-propos.php">À propos</a>
            <a href="contact.php">Contact</a>
            <a href="mon-compte.php" class="active">Mon compte</a>
            <a href="api/logout.php" class="btn btn-outline btn-sm">Déconnexion</a>
        </nav>
    </div>
</header>

<section>
    <div class="container">
        <div class="section-title" style="text-align:left; margin-bottom: 30px;">
            <h2>Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?> 👋</h2>
            <p style="margin:0;">Voici l'historique de vos réservations.</p>
        </div>

        <?php if (isset($_GET['succes'])): ?>
            <div class="alert alert-success">Votre réservation a été enregistrée ! Elle est en attente de confirmation par l'hôtel.</div>
        <?php endif; ?>

        <?php if (empty($reservations)): ?>
            <div class="alert alert-error" style="max-width: 500px;">
                Vous n'avez pas encore de réservation. <a href="chambres.php" style="font-weight:700;">Découvrir nos chambres</a>
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Chambre</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Personnes</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $r):
                        [$label, $badgeClass] = $labelsStatut[$r['statut']];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($r['chambre_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_arrivee'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_depart'])) ?></td>
                        <td><?= (int) $r['nombre_personnes'] ?></td>
                        <td><?= number_format($r['prix_total'], 0, ',', ' ') ?> FCFA</td>
                        <td><span class="badge <?= $badgeClass ?>"><?= $label ?></span></td>
                        <td>
                            <div class="table-actions">
                                <a href="api/facture-pdf.php?id=<?= $r['id'] ?>" class="btn btn-outline btn-sm" target="_blank">Reçu PDF</a>
                                <?php if ($r['statut'] !== 'annulee'): ?>
                                <form action="api/annuler-reservation.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="reservation_id" value="<?= $r['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm confirm-delete">Annuler</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</section>

<footer>
    <div class="container">
        <div class="footer-bottom">
            &copy; <?= date('Y') ?> Hotel Confort. Tous droits réservés.
        </div>
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>
