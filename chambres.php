<?php
require_once 'api/config.php';

// Récupération des critères de recherche (optionnels)
$dateArrivee = $_GET['date_arrivee'] ?? '';
$dateDepart = $_GET['date_depart'] ?? '';
$personnes = $_GET['personnes'] ?? '';
$type = $_GET['type'] ?? '';
$prixMin = $_GET['prix_min'] ?? '';
$prixMax = $_GET['prix_max'] ?? '';
$tri = $_GET['tri'] ?? 'prix_asc';

// Construction de la requête selon les filtres
$sql = "SELECT * FROM chambres WHERE disponible = 1";
$params = [];

if ($personnes !== '') {
    $sql .= " AND capacite >= :personnes";
    $params[':personnes'] = (int) $personnes;
}

if ($type !== '') {
    $sql .= " AND type = :type";
    $params[':type'] = $type;
}

if ($prixMin !== '') {
    $sql .= " AND prix_par_nuit >= :prix_min";
    $params[':prix_min'] = (float) $prixMin;
}

if ($prixMax !== '') {
    $sql .= " AND prix_par_nuit <= :prix_max";
    $params[':prix_max'] = (float) $prixMax;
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

// Tri
switch ($tri) {
    case 'prix_desc':
        $sql .= " ORDER BY prix_par_nuit DESC";
        break;
    case 'nom_asc':
        $sql .= " ORDER BY nom ASC";
        break;
    case 'prix_asc':
    default:
        $sql .= " ORDER BY prix_par_nuit ASC";
        break;
}

// --- Pagination ---
$parPage = 6; // nombre de chambres affichées par page
$pageActuelle = max(1, (int) ($_GET['page'] ?? 1));

// On compte d'abord le nombre total de résultats (sans LIMIT) pour calculer le nombre de pages
$sqlCompte = str_replace('SELECT *', 'SELECT COUNT(*)', $sql);
// On retire le ORDER BY pour le comptage (inutile et peut gêner certaines versions de MySQL)
$sqlCompte = preg_replace('/ORDER BY.*$/i', '', $sqlCompte);
$stmtCompte = $pdo->prepare($sqlCompte);
$stmtCompte->execute($params);
$totalResultats = (int) $stmtCompte->fetchColumn();
$totalPages = max(1, (int) ceil($totalResultats / $parPage));

// On s'assure que la page demandée reste dans les bornes valides
$pageActuelle = min($pageActuelle, $totalPages);
$offset = ($pageActuelle - 1) * $parPage;

$sql .= " LIMIT :limite OFFSET :offset";

$stmt = $pdo->prepare($sql);
foreach ($params as $cle => $valeur) {
    $stmt->bindValue($cle, $valeur);
}
$stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$chambres = $stmt->fetchAll();

/**
 * Construit l'URL de pagination en conservant tous les filtres actuels,
 * en changeant uniquement le numéro de page.
 */
function urlPage(int $numeroPage): string {
    $params = $_GET;
    $params['page'] = $numeroPage;
    return 'chambres.php?' . http_build_query($params);
}

// Liste des types disponibles (pour le menu déroulant), tirée de la base
$typesDisponibles = $pdo->query("SELECT DISTINCT type FROM chambres ORDER BY type")->fetchAll(PDO::FETCH_COLUMN);

// Vérifie si au moins un filtre est actif (pour afficher le bouton "Réinitialiser")
$filtresActifs = $dateArrivee || $dateDepart || $personnes !== '' || $type !== '' || $prixMin !== '' || $prixMax !== '';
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

        <div class="search-box" style="margin: 0 auto 20px;">
            <form action="chambres.php" method="GET">
                <input type="hidden" name="page" value="1">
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
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </form>
        </div>

        <div class="search-box" style="margin: 0 auto 40px; padding: 22px 28px;">
            <form action="chambres.php" method="GET">
                <!-- On conserve les critères de dates/personnes déjà choisis -->
                <input type="hidden" name="page" value="1">
                <input type="hidden" name="date_arrivee" value="<?= htmlspecialchars($dateArrivee) ?>">
                <input type="hidden" name="date_depart" value="<?= htmlspecialchars($dateDepart) ?>">
                <input type="hidden" name="personnes" value="<?= htmlspecialchars($personnes) ?>">

                <div class="field">
                    <label for="type">Type de chambre</label>
                    <select id="type" name="type">
                        <option value="">Tous les types</option>
                        <?php foreach ($typesDisponibles as $t): ?>
                            <option value="<?= htmlspecialchars($t) ?>" <?= $type === $t ? 'selected' : '' ?>><?= htmlspecialchars($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="prix_min">Prix min (FCFA)</label>
                    <input type="number" id="prix_min" name="prix_min" min="0" step="500" placeholder="0" value="<?= htmlspecialchars($prixMin) ?>">
                </div>
                <div class="field">
                    <label for="prix_max">Prix max (FCFA)</label>
                    <input type="number" id="prix_max" name="prix_max" min="0" step="500" placeholder="Aucun max" value="<?= htmlspecialchars($prixMax) ?>">
                </div>
                <div class="field">
                    <label for="tri">Trier par</label>
                    <select id="tri" name="tri">
                        <option value="prix_asc" <?= $tri === 'prix_asc' ? 'selected' : '' ?>>Prix croissant</option>
                        <option value="prix_desc" <?= $tri === 'prix_desc' ? 'selected' : '' ?>>Prix décroissant</option>
                        <option value="nom_asc" <?= $tri === 'nom_asc' ? 'selected' : '' ?>>Nom (A-Z)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-accent">Filtrer</button>
            </form>
            <?php if ($filtresActifs): ?>
                <div style="text-align:center; margin-top: 14px;">
                    <a href="chambres.php" style="color: var(--text-muted); font-size: 0.85rem; text-decoration: underline;">&times; Réinitialiser tous les filtres</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section style="padding-top: 0;">
    <div class="container">
        <?php if ($filtresActifs): ?>
            <p style="margin-bottom: 24px; color: var(--text-muted);">
                <?= $totalResultats ?> chambre(s) trouvée(s)
                <?php if ($dateArrivee && $dateDepart): ?>
                    pour le séjour du <strong><?= htmlspecialchars($dateArrivee) ?></strong> au <strong><?= htmlspecialchars($dateDepart) ?></strong>
                <?php endif; ?>
            </p>
        <?php endif; ?>

        <?php if (empty($chambres)): ?>
            <div class="alert alert-error" style="max-width: 500px; margin: 40px auto; text-align: center;">
                Aucune chambre disponible pour ces critères. Essayez d'élargir votre recherche.
            </div>
        <?php else: ?>
        <div class="rooms-grid">
            <?php foreach ($chambres as $chambre):
                $equipements = explode(',', $chambre['equipements']);
            ?>
            <div class="room-card">
                <div class="room-img">
                    <img src="<?= htmlspecialchars($chambre['image']) ?>" alt="<?= htmlspecialchars($chambre['nom']) ?>" onerror="this.src='images/placeholder-chambre.svg'">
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

        <?php if ($totalPages > 1): ?>
        <div style="display:flex; justify-content:center; align-items:center; gap:8px; margin-top:40px; flex-wrap:wrap;">
            <?php if ($pageActuelle > 1): ?>
                <a href="<?= htmlspecialchars(urlPage($pageActuelle - 1)) ?>" class="btn btn-outline btn-sm">&larr; Précédent</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $pageActuelle): ?>
                    <span class="btn btn-primary btn-sm" style="cursor:default;"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= htmlspecialchars(urlPage($i)) ?>" class="btn btn-outline btn-sm"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($pageActuelle < $totalPages): ?>
                <a href="<?= htmlspecialchars(urlPage($pageActuelle + 1)) ?>" class="btn btn-outline btn-sm">Suivant &rarr;</a>
            <?php endif; ?>
        </div>
        <p style="text-align:center; color: var(--text-muted); font-size: 0.85rem; margin-top: 14px;">
            Page <?= $pageActuelle ?> sur <?= $totalPages ?> — <?= $totalResultats ?> chambre(s) au total
        </p>
        <?php endif; ?>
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
