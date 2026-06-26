<?php require_once 'api/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact — Hotel Confort</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="navbar">
        <a href="index.php" class="logo">Hotel <span>Confort</span></a>
        <button class="menu-toggle" aria-label="Menu"><span></span><span></span><span></span></button>
        <nav class="nav-links">
            <a href="index.php">Accueil</a>
            <a href="chambres.php">Chambres</a>
            <a href="a-propos.php">À propos</a>
            <a href="contact.php" class="active">Contact</a>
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

<section>
    <div class="container" style="max-width: 700px;">
        <div class="section-title" style="text-align:left;">
            <span class="eyebrow">Une question ?</span>
            <h2>Contactez-nous</h2>
        </div>

        <div class="form-card" style="max-width: none; padding: 32px;">
            <p style="margin-bottom: 24px; color: var(--text-muted);">
                📍 Lomé, Togo &nbsp;•&nbsp; ☎️ +228 90 00 00 00 &nbsp;•&nbsp; ✉️ contact@hotelconfort.com
            </p>

            <form>
                <div class="form-group">
                    <label for="nom">Nom complet</label>
                    <input type="text" id="nom" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Envoyer le message</button>
            </form>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="footer-bottom">&copy; <?= date('Y') ?> Hotel Confort. Tous droits réservés.</div>
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>
