<?php require_once 'admin_guard.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les chambres — Hotel Confort</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php
$chambres = $pdo->query("SELECT * FROM chambres ORDER BY id DESC")->fetchAll();
$succes = $_SESSION['succes_admin'] ?? '';
unset($_SESSION['succes_admin']);
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <div class="admin-header">
            <h1>Gestion des chambres</h1>
            <p>Ajoutez, modifiez ou retirez des chambres du catalogue.</p>
        </div>

        <?php if ($succes): ?>
            <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
        <?php endif; ?>

        <div class="admin-toolbar">
            <span style="color: var(--text-muted); font-size: 0.9rem;"><?= count($chambres) ?> chambre(s) au total</span>
            <button class="btn btn-primary" onclick="ouvrirModaleAjout()">+ Ajouter une chambre</button>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Prix / nuit</th>
                        <th>Capacité</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($chambres)): ?>
                        <tr><td colspan="6" style="text-align:center; color:var(--text-muted);">Aucune chambre enregistrée.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($chambres as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['nom']) ?></td>
                        <td><?= htmlspecialchars($c['type']) ?></td>
                        <td><?= number_format($c['prix_par_nuit'], 0, ',', ' ') ?> FCFA</td>
                        <td><?= (int) $c['capacite'] ?> pers.</td>
                        <td>
                            <span class="badge <?= $c['disponible'] ? 'badge-confirmee' : 'badge-annulee' ?>">
                                <?= $c['disponible'] ? 'Disponible' : 'Indisponible' ?>
                            </span>
                        </td>
                        <td>
                            <div class="table-actions">
                                <button class="btn btn-outline btn-sm" onclick='ouvrirModaleEdition(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Modifier</button>
                                <form action="../api/chambres.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm confirm-delete">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Modale d'ajout / édition -->
<div class="modal-overlay" id="modaleChambre">
    <div class="modal-box">
        <h3 id="modaleTitre">Ajouter une chambre</h3>
        <form action="../api/chambres.php" method="POST">
            <input type="hidden" name="action" id="form_action" value="ajouter">
            <input type="hidden" name="id" id="form_id" value="">

            <div class="form-group">
                <label for="form_nom">Nom de la chambre</label>
                <input type="text" id="form_nom" name="nom" required>
            </div>

            <div class="form-group">
                <label for="form_type">Type</label>
                <select id="form_type" name="type" required>
                    <option value="Simple">Simple</option>
                    <option value="Double">Double</option>
                    <option value="Suite">Suite</option>
                    <option value="Familiale">Familiale</option>
                </select>
            </div>

            <div class="form-group">
                <label for="form_description">Description</label>
                <textarea id="form_description" name="description" rows="3" required></textarea>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="form-group">
                    <label for="form_prix">Prix / nuit (FCFA)</label>
                    <input type="number" id="form_prix" name="prix_par_nuit" min="0" step="500" required>
                </div>
                <div class="form-group">
                    <label for="form_capacite">Capacité (personnes)</label>
                    <input type="number" id="form_capacite" name="capacite" min="1" max="10" required>
                </div>
            </div>

            <div class="form-group">
                <label for="form_image">URL de l'image</label>
                <input type="text" id="form_image" name="image" placeholder="images/chambre.jpg">
            </div>

            <div class="form-group">
                <label for="form_equipements">Équipements (séparés par des virgules)</label>
                <input type="text" id="form_equipements" name="equipements" placeholder="Wifi,Climatisation,TV">
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" id="form_disponible" name="disponible" value="1" checked style="width:auto; margin-right:8px;">
                    Disponible à la réservation
                </label>
            </div>

            <div class="modal-close-row">
                <button type="button" class="btn btn-outline" onclick="fermerModale()">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/script.js"></script>
<script>
function ouvrirModaleAjout() {
    document.getElementById('modaleTitre').textContent = 'Ajouter une chambre';
    document.getElementById('form_action').value = 'ajouter';
    document.getElementById('form_id').value = '';
    document.querySelector('#modaleChambre form').reset();
    document.getElementById('modaleChambre').classList.add('open');
}

function ouvrirModaleEdition(chambre) {
    document.getElementById('modaleTitre').textContent = 'Modifier la chambre';
    document.getElementById('form_action').value = 'modifier';
    document.getElementById('form_id').value = chambre.id;
    document.getElementById('form_nom').value = chambre.nom;
    document.getElementById('form_type').value = chambre.type;
    document.getElementById('form_description').value = chambre.description;
    document.getElementById('form_prix').value = chambre.prix_par_nuit;
    document.getElementById('form_capacite').value = chambre.capacite;
    document.getElementById('form_image').value = chambre.image;
    document.getElementById('form_equipements').value = chambre.equipements;
    document.getElementById('form_disponible').checked = chambre.disponible == 1;
    document.getElementById('modaleChambre').classList.add('open');
}

function fermerModale() {
    document.getElementById('modaleChambre').classList.remove('open');
}
</script>

</body>
</html>
