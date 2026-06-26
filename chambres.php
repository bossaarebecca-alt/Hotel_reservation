<?php
require_once 'api/config.php';

// Récupération des critères de recherche (optionnels)
$dateArrivee = $_GET['date_arrivee'] ?? '';
$dateDepart = $_GET['date_depart'] ?? '';
$personnes = $_GET['personnes'] ?? '';

// Construction de la requête selon les filtres
$sql = "SELECT * FROM chambres WHERE disponible = 1";
$params = [];

if ($personnes !== '') {
    $sql .= " AND capacite >= :personnes";
    $params[':personnes'] = (int) $personnes;
}

// Si des dates sont fournies, on exclut les chambres déjà réservées sur cette période
if ($dateArrivee && $dateDepart) {
    $sql .= " AND id NOT IN (
        SELECT chambre_id FROM reservations
        WHERE statut != 'annulee'
        AND date_arrivee < :date_depart
        AND date_depart > :date_arrivee
    )";
    $params[':date_arrivee'] = $dateArrivee;
    $params[':date_depart'] = $dateDepart;
}

$sql .= " ORDER BY prix_par_nuit ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$chambres = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos chambres — Hotel Confort</title>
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
            <a href="chambres.php" class="active">Chambres</a>
            <a href="a-propos.php">À propos</a>
            <a href="contact.php">Contact</a>
            <?php if (estConnecte()): ?>
                <a href="mon-compte.php">Mon compte</a>
                <a href="api/logout.php" class="btn btn-outline btn-sm">Déconnexion</a>
            <?php else: ?>
                <a href="connexion.php" class="btn btn-outline btn-sm">Connexion</a>
                <a href="inscription.php" class="btn btn-primary btn-sm">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<section style="padding: 50px 0 20px;">
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">Catalogue</span>
            <h2>Toutes nos chambres</h2>
        </div>

        <div class="search-box" style="margin: 0 auto 40px;">
            <form action="chambres.php" method="GET">
                <div class="field">
                    <label for="arrivee">Arrivée</label>
                    <input type="date" id="arrivee" name="date_arrivee" value="<?= htmlspecialchars($dateArrivee) ?>">
                </div>
                <div class="field">
                    <label for="depart">Départ</label>
                    <input type="date" id="depart" name="date_depart" value="<?= htmlspecialchars($dateDepart) ?>">
                </div>
                <div class="field">
                    <label for="personnes">Personnes</label>
                    <select id="personnes" name="personnes">
                        <option value="">Toutes</option>
                        <option value="1" <?= $personnes == '1' ? 'selected' : '' ?>>1 personne</option>
                        <option value="2" <?= $personnes == '2' ? 'selected' : '' ?>>2 personnes</option>
                        <option value="3" <?= $personnes == '3' ? 'selected' : '' ?>>3 personnes</option>
                        <option value="4" <?= $personnes == '4' ? 'selected' : '' ?>>4 personnes et +</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Filtrer</button>
            </form>
        </div>
    </div>
</section>

<section style="padding-top: 0;">
    <div class="container">
        <?php if ($dateArrivee && $dateDepart): ?>
            <p style="margin-bottom: 24px; color: var(--text-muted);">
                Disponibilités du <strong><?= htmlspecialchars($dateArrivee) ?></strong>
                au <strong><?= htmlspecialchars($dateDepart) ?></strong>
                — <?= count($chambres) ?> chambre(s) trouvée(s)
            </p>
        <?php endif; ?>

        <?php if (empty($chambres)): ?>
            <div class="alert alert-error" style="max-width: 500px; margin: 40px auto; text-align: center;">
                Aucune chambre disponible pour ces critères. Essayez d'autres dates.
            </div>
        <?php else: ?>
        <div class="rooms-grid">
            <?php foreach ($chambres as $chambre):
                $equipements = explode(',', $chambre['equipements']);
            ?>
            <div class="room-card">
                <div class="room-img">
                    <img src="<?= htmlspecialchars($chambre['image']) ?>" alt="<?= htmlspecialchars($chambre['nom']) ?>" onerror="this.src='https://via.placeholder.com/400x300/f7f5f2/1a3c34?text=Hotel+Confort'">
                </div>
                <div class="room-body">
                    <span class="room-type-tag"><?= htmlspecialchars($chambre['type']) ?></span>
                    <h3><?= htmlspecialchars($chambre['nom']) ?></h3>
                    <p class="room-desc"><?= htmlspecialchars(substr($chambre['description'], 0, 100)) ?>...</p>
                    <div class="room-amenities">
                        <?php foreach (array_slice($equipements, 0, 3) as $eq): ?>
                            <span><?= htmlspecialchars(trim($eq)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="room-footer">
                        <div class="room-price"><?= number_format($chambre['prix_par_nuit'], 0, ',', ' ') ?> FCFA <span>/ nuit</span></div>
                        <a href="chambre-detail.php?id=<?= $chambre['id'] ?>&date_arrivee=<?= urlencode($dateArrivee) ?>&date_depart=<?= urlencode($dateDepart) ?>" class="btn btn-primary btn-sm">Voir / Réserver</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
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
