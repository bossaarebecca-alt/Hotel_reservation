<?php
require_once 'api/config.php';
$erreur = $_SESSION['erreur_connexion'] ?? '';
unset($_SESSION['erreur_connexion']);
$redirect = $_GET['redirect'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Hotel Confort</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="navbar">
        <a href="index.php" class="logo">Hotel <span>Confort</span></a>
        <nav class="nav-links">
            <a href="index.php">Accueil</a>
            <a href="chambres.php">Chambres</a>
            <a href="a-propos.php">À propos</a>
            <a href="contact.php">Contact</a>
        </nav>
    </div>
</header>

<div class="form-page">
    <div class="form-card">
        <h2>Connexion</h2>
        <p class="subtitle">Connectez-vous pour accéder à votre espace et gérer vos réservations.</p>

        <?php if ($erreur): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['inscrit'])): ?>
            <div class="alert alert-success">Compte créé avec succès. Vous pouvez vous connecter.</div>
        <?php endif; ?>

        <form action="api/login.php" method="POST">
            <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <div class="password-field">
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                    <button type="button" class="password-toggle" aria-label="Afficher le mot de passe">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
        </form>

        <p class="form-footer-link">
            Pas encore de compte ? <a href="inscription.php">S'inscrire</a>
        </p>
        <p class="form-footer-link" style="margin-top: 8px; font-size: 0.8rem;">
            <a href="admin/login.php">Accès administrateur</a>
        </p>
    </div>
</div>

<script src="js/script.js"></script>
</body>
</html>
