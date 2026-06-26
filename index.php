<?php require_once 'api/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Confort — Accueil</title>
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
            <a href="index.php" class="active">Accueil</a>
            <a href="chambres.php">Chambres</a>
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

<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">Bienvenue à Lomé</span>
        <h1>Votre séjour commence par un confort sans compromis</h1>
        <p>Réservez votre chambre en quelques clics et profitez d'un service attentionné, au cœur de la ville.</p>
        <div class="hero-actions">
            <a href="chambres.php" class="btn btn-accent">Voir les chambres</a>
            <a href="a-propos.php" class="btn btn-outline" style="border-color:#fff;color:#fff;">En savoir plus</a>
        </div>
    </div>
</section>

<div class="container">
    <div class="search-box">
        <form action="chambres.php" method="GET">
            <div class="field">
                <label for="arrivee">Arrivée</label>
                <input type="date" id="arrivee" name="date_arrivee">
            </div>
            <div class="field">
                <label for="depart">Départ</label>
                <input type="date" id="depart" name="date_depart">
            </div>
            <div class="field">
                <label for="personnes">Personnes</label>
                <select id="personnes" name="personnes">
                    <option value="1">1 personne</option>
                    <option value="2" selected>2 personnes</option>
                    <option value="3">3 personnes</option>
                    <option value="4">4 personnes et +</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </form>
    </div>
</div>

<section class="bg-soft">
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">Nos hébergements</span>
            <h2>Chambres les plus demandées</h2>
            <p>Un aperçu de nos chambres, du confort essentiel à la suite la plus prestigieuse.</p>
        </div>
        <div class="rooms-grid">
            <?php
            $stmt = $pdo->query("SELECT * FROM chambres WHERE disponible = 1 ORDER BY id LIMIT 3");
            $chambres = $stmt->fetchAll();

            foreach ($chambres as $chambre):
                $equipements = explode(',', $chambre['equipements']);
            ?>
            <div class="room-card">
                <div class="room-img">
                    <img src="<?= htmlspecialchars($chambre['image']) ?>" alt="<?= htmlspecialchars($chambre['nom']) ?>" onerror="this.src='https://via.placeholder.com/400x300/f7f5f2/1a3c34?text=Hotel+Confort'">
                </div>
                <div class="room-body">
                    <span class="room-type-tag"><?= htmlspecialchars($chambre['type']) ?></span>
                    <h3><?= htmlspecialchars($chambre['nom']) ?></h3>
                    <p class="room-desc"><?= htmlspecialchars(substr($chambre['description'], 0, 90)) ?>...</p>
                    <div class="room-amenities">
                        <?php foreach (array_slice($equipements, 0, 3) as $eq): ?>
                            <span><?= htmlspecialchars(trim($eq)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="room-footer">
                        <div class="room-price"><?= number_format($chambre['prix_par_nuit'], 0, ',', ' ') ?> FCFA <span>/ nuit</span></div>
                        <a href="chambre-detail.php?id=<?= $chambre['id'] ?>" class="btn btn-primary btn-sm">Réserver</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center; margin-top: 40px;">
            <a href="chambres.php" class="btn btn-outline">Voir toutes les chambres</a>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">Pourquoi nous choisir</span>
            <h2>L'expérience Hotel Confort</h2>
        </div>
        <div class="features-grid">
            <div class="feature-item">
                <div class="icon">🛏️</div>
                <h4>Confort garanti</h4>
                <p>Des chambres soigneusement entretenues pour un séjour reposant.</p>
            </div>
            <div class="feature-item">
                <div class="icon">📍</div>
                <h4>Emplacement central</h4>
                <p>Au cœur de Lomé, proche des commerces et des axes principaux.</p>
            </div>
            <div class="feature-item">
                <div class="icon">💳</div>
                <h4>Réservation simple</h4>
                <p>Réservez en ligne en quelques minutes, sans complications.</p>
            </div>
            <div class="feature-item">
                <div class="icon">☎️</div>
                <h4>Support 24/7</h4>
                <p>Une équipe disponible à tout moment pour vous accompagner.</p>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>Hotel Confort</h4>
                <p>Votre adresse de confiance pour un séjour confortable à Lomé.</p>
            </div>
            <div class="footer-col">
                <h4>Liens rapides</h4>
                <a href="chambres.php">Nos chambres</a>
                <a href="a-propos.php">À propos</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <p>Lomé, Togo</p>
                <p>+228 90 00 00 00</p>
                <p>contact@hotelconfort.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?= date('Y') ?> Hotel Confort. Tous droits réservés.
        </div>
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>
