<?php require_once 'api/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos — Hotel Confort</title>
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
            <a href="a-propos.php" class="active">À propos</a>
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

<section>
    <div class="container" style="max-width: 800px;">
        <div class="section-title" style="text-align:left;">
            <span class="eyebrow">Notre histoire</span>
            <h2>À propos de Hotel Confort</h2>
        </div>
        <p style="margin-bottom: 18px;">
            Hotel Confort est un établissement situé au cœur de Lomé, pensé pour offrir à chaque visiteur
            un séjour à la fois simple, chaleureux et sans complications. Que vous soyez en voyage d'affaires,
            en escapade en famille ou simplement de passage, notre équipe s'efforce de rendre votre séjour aussi
            agréable que possible.
        </p>
        <p style="margin-bottom: 18px;">
            Notre plateforme de réservation en ligne vous permet de consulter la disponibilité de nos chambres
            en temps réel, de comparer les types d'hébergement et de réserver en toute simplicité, sans appel
            téléphonique ni démarche compliquée.
        </p>
        <p>
            Ce projet a été conçu et développé dans le cadre d'un travail académique, illustrant une architecture
            complète de réservation en ligne : catalogue dynamique, gestion des disponibilités, espace client et
            back-office administrateur.
        </p>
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
