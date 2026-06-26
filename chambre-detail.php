<?php
require_once 'api/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$dateArrivee = $_GET['date_arrivee'] ?? '';
$dateDepart = $_GET['date_depart'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM chambres WHERE id = :id");
$stmt->execute([':id' => $id]);
$chambre = $stmt->fetch();

if (!$chambre) {
    header('Location: chambres.php');
    exit;
}

$equipements = array_map('trim', explode(',', $chambre['equipements']));
$erreur = $_SESSION['erreur_reservation'] ?? '';
unset($_SESSION['erreur_reservation']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($chambre['nom']) ?> — Hotel Confort</title>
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

<section style="padding: 50px 0;">
    <div class="container">
        <div style="display:grid; grid-template-columns: 1.3fr 1fr; gap: 40px; align-items:start;">

            <!-- Détails de la chambre -->
            <div>
                <div class="room-img" style="border-radius: var(--radius); overflow:hidden; height: 360px; margin-bottom: 24px;">
                    <img src="<?= htmlspecialchars($chambre['image']) ?>" alt="<?= htmlspecialchars($chambre['nom']) ?>" onerror="this.src='https://via.placeholder.com/700x400/f7f5f2/1a3c34?text=Hotel+Confort'">
                </div>

                <span class="room-type-tag"><?= htmlspecialchars($chambre['type']) ?></span>
                <h1 style="color: var(--primary); margin: 12px 0;"><?= htmlspecialchars($chambre['nom']) ?></h1>
                <p style="color: var(--text-muted); margin-bottom: 20px;">
                    Capacité : <?= (int) $chambre['capacite'] ?> personne(s)
                </p>
                <p style="margin-bottom: 24px;"><?= htmlspecialchars($chambre['description']) ?></p>

                <h3 style="margin-bottom: 12px; font-size: 1rem; color: var(--primary);">Équipements inclus</h3>
                <div class="room-amenities" style="margin-bottom: 24px;">
                    <?php foreach ($equipements as $eq): ?>
                        <span><?= htmlspecialchars($eq) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Formulaire de réservation -->
            <div class="form-card" style="position: sticky; top: 100px;">
                <h2 style="font-size:1.3rem;">Réserver cette chambre</h2>
                <p class="subtitle"><?= number_format($chambre['prix_par_nuit'], 0, ',', ' ') ?> FCFA / nuit</p>

                <?php if ($erreur): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
                <?php endif; ?>

                <?php if (!estConnecte()): ?>
                    <div class="alert alert-error">
                        Vous devez être connecté(e) pour réserver.
                        <a href="connexion.php?redirect=chambre-detail.php?id=<?= $chambre['id'] ?>" style="font-weight:700;">Se connecter</a>
                    </div>
                <?php endif; ?>

                <form action="api/reservations.php" method="POST">
                    <input type="hidden" name="chambre_id" value="<?= $chambre['id'] ?>">

                    <div class="form-group">
                        <label for="date_arrivee">Date d'arrivée</label>
                        <input type="date" id="date_arrivee" name="date_arrivee" required
                               value="<?= htmlspecialchars($dateArrivee) ?>"
                               onchange="calculerTotal(<?= $chambre['prix_par_nuit'] ?>)">
                    </div>

                    <div class="form-group">
                        <label for="date_depart">Date de départ</label>
                        <input type="date" id="date_depart" name="date_depart" required
                               value="<?= htmlspecialchars($dateDepart) ?>"
                               onchange="calculerTotal(<?= $chambre['prix_par_nuit'] ?>)">
                    </div>

                    <div class="form-group">
                        <label for="nombre_personnes">Nombre de personnes</label>
                        <select id="nombre_personnes" name="nombre_personnes" required>
                            <?php for ($i = 1; $i <= $chambre['capacite']; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> personne<?= $i > 1 ? 's' : '' ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div id="prix-total-resultat" style="display:none; background: var(--bg-soft); padding: 12px 14px; border-radius: 8px; margin-bottom: 18px; font-size: 0.9rem;"></div>

                    <button type="submit" class="btn btn-primary btn-block" <?= !estConnecte() ? 'disabled' : '' ?>>
                        Confirmer la réservation
                    </button>
                </form>
            </div>

        </div>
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
<script>
    <?php if ($dateArrivee && $dateDepart): ?>
    calculerTotal(<?= $chambre['prix_par_nuit'] ?>);
    <?php endif; ?>
</script>
</body>
</html>
