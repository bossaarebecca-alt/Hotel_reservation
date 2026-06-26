<?php require_once 'admin_guard.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Hotel Confort</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php
// --- Statistiques ---
$nbChambres = $pdo->query("SELECT COUNT(*) FROM chambres")->fetchColumn();
$nbReservationsAttente = $pdo->query("SELECT COUNT(*) FROM reservations WHERE statut = 'en_attente'")->fetchColumn();
$nbReservationsConfirmees = $pdo->query("SELECT COUNT(*) FROM reservations WHERE statut = 'confirmee'")->fetchColumn();
$nbClients = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'client'")->fetchColumn();
$revenuTotal = $pdo->query("SELECT SUM(prix_total) FROM reservations WHERE statut != 'annulee'")->fetchColumn() ?: 0;

$dernieresReservations = $pdo->query("
    SELECT r.*, c.nom AS chambre_nom, u.nom AS client_nom, u.prenom AS client_prenom
    FROM reservations r
    JOIN chambres c ON r.chambre_id = c.id
    JOIN utilisateurs u ON r.utilisateur_id = u.id
    ORDER BY r.date_reservation DESC
    LIMIT 5
")->fetchAll();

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
            <h1>Tableau de bord</h1>
            <p>Bienvenue, <?= htmlspecialchars($_SESSION['prenom']) ?>. Voici l'activité de l'hôtel.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Chambres</span>
                <span class="stat-value"><?= $nbChambres ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Réservations en attente</span>
                <span class="stat-value" style="color: var(--warning);"><?= $nbReservationsAttente ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Réservations confirmées</span>
                <span class="stat-value" style="color: var(--success);"><?= $nbReservationsConfirmees ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Clients inscrits</span>
                <span class="stat-value"><?= $nbClients ?></span>
            </div>
            <div class="stat-card stat-card-wide">
                <span class="stat-label">Revenu total (réservations actives)</span>
                <span class="stat-value"><?= number_format($revenuTotal, 0, ',', ' ') ?> FCFA</span>
            </div>
        </div>

        <div class="admin-section">
            <div class="admin-section-header">
                <h2>Dernières réservations</h2>
                <a href="gerer-reservations.php" class="btn btn-outline btn-sm">Voir tout</a>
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($dernieresReservations)): ?>
                            <tr><td colspan="6" style="text-align:center; color:var(--text-muted);">Aucune réservation pour le moment.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($dernieresReservations as $r):
                            [$label, $badgeClass] = $labelsStatut[$r['statut']];
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($r['client_prenom'] . ' ' . $r['client_nom']) ?></td>
                            <td><?= htmlspecialchars($r['chambre_nom']) ?></td>
                            <td><?= date('d/m/Y', strtotime($r['date_arrivee'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($r['date_depart'])) ?></td>
                            <td><?= number_format($r['prix_total'], 0, ',', ' ') ?> FCFA</td>
                            <td><span class="badge <?= $badgeClass ?>"><?= $label ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>
