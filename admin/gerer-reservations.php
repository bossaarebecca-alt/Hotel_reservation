<?php require_once 'admin_guard.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les réservations — Hotel Confort</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php
// Filtre par statut (optionnel)
$filtreStatut = $_GET['statut'] ?? '';

$sql = "
    SELECT r.*, c.nom AS chambre_nom, u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email
    FROM reservations r
    JOIN chambres c ON r.chambre_id = c.id
    JOIN utilisateurs u ON r.utilisateur_id = u.id
";
$params = [];
if ($filtreStatut) {
    $sql .= " WHERE r.statut = :statut";
    $params[':statut'] = $filtreStatut;
}
$sql .= " ORDER BY r.date_reservation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reservations = $stmt->fetchAll();

$labelsStatut = [
    'en_attente' => ['En attente', 'badge-attente'],
    'confirmee' => ['Confirmée', 'badge-confirmee'],
    'annulee' => ['Annulée', 'badge-annulee'],
];
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <div class="admin-header">
            <h1>Gestion des réservations</h1>
            <p>Confirmez ou annulez les réservations des clients.</p>
        </div>

        <div class="admin-toolbar">
            <form method="GET">
                <select name="statut" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" <?= $filtreStatut === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                    <option value="confirmee" <?= $filtreStatut === 'confirmee' ? 'selected' : '' ?>>Confirmée</option>
                    <option value="annulee" <?= $filtreStatut === 'annulee' ? 'selected' : '' ?>>Annulée</option>
                </select>
            </form>
            <span style="color: var(--text-muted); font-size: 0.9rem;"><?= count($reservations) ?> résultat(s)</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Chambre</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reservations)): ?>
                        <tr><td colspan="7" style="text-align:center; color:var(--text-muted);">Aucune réservation trouvée.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($reservations as $r):
                        [$label, $badgeClass] = $labelsStatut[$r['statut']];
                    ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($r['client_prenom'] . ' ' . $r['client_nom']) ?><br>
                            <span style="color:var(--text-muted); font-size:0.8rem;"><?= htmlspecialchars($r['client_email']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($r['chambre_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_arrivee'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_depart'])) ?></td>
                        <td><?= number_format($r['prix_total'], 0, ',', ' ') ?> FCFA</td>
                        <td><span class="badge <?= $badgeClass ?>"><?= $label ?></span></td>
                        <td>
                            <div class="table-actions">
                                <a href="../api/facture-pdf.php?id=<?= $r['id'] ?>" class="btn btn-outline btn-sm" target="_blank">PDF</a>
                                <?php if ($r['statut'] === 'en_attente'): ?>
                                    <form action="../api/maj-statut-reservation.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                        <input type="hidden" name="statut" value="confirmee">
                                        <button type="submit" class="btn btn-primary btn-sm">Confirmer</button>
                                    </form>
                                <?php endif; ?>
                                <?php if ($r['statut'] !== 'annulee'): ?>
                                    <form action="../api/maj-statut-reservation.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                        <input type="hidden" name="statut" value="annulee">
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
    </main>
</div>

<script src="../js/script.js"></script>
</body>
</html>
