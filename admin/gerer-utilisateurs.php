<?php require_once 'admin_guard.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les utilisateurs — Hotel Confort</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php
$utilisateurs = $pdo->query("
    SELECT u.*, COUNT(r.id) AS nb_reservations
    FROM utilisateurs u
    LEFT JOIN reservations r ON r.utilisateur_id = u.id
    GROUP BY u.id
    ORDER BY u.date_creation DESC
")->fetchAll();
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <div class="admin-header">
            <h1>Gestion des utilisateurs</h1>
            <p>Liste des clients et administrateurs inscrits.</p>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Rôle</th>
                        <th>Réservations</th>
                        <th>Inscrit le</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['telephone'] ?: '—') ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'badge-confirmee' : 'badge-attente' ?>">
                                <?= $u['role'] === 'admin' ? 'Admin' : 'Client' ?>
                            </span>
                        </td>
                        <td><?= (int) $u['nb_reservations'] ?></td>
                        <td><?= date('d/m/Y', strtotime($u['date_creation'])) ?></td>
                        <td>
                            <?php if ($u['id'] != $_SESSION['utilisateur_id'] && $u['role'] !== 'admin'): ?>
                            <form action="../api/supprimer-utilisateur.php" method="POST">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm confirm-delete">Supprimer</button>
                            </form>
                            <?php endif; ?>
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
