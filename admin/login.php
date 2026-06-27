<?php
require_once '../api/config.php';

// Si déjà connecté en admin, direct au dashboard
if (estConnecte() && estAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$erreur = $_SESSION['erreur_connexion'] ?? '';
unset($_SESSION['erreur_connexion']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin — Hotel Confort</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="form-page" style="background: var(--primary);">
    <div class="form-card">
        <h2>Espace Administrateur</h2>
        <p class="subtitle">Connectez-vous pour gérer l'hôtel.</p>

        <?php if ($erreur): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form action="../api/login.php" method="POST">
            <input type="hidden" name="redirect" value="admin/dashboard.php">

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
            <a href="../index.php">&larr; Retour au site</a>
        </p>
    </div>
</div>

<script src="../js/script.js"></script>
</body>
</html>
