<?php
// Détermine la page active pour le style de la sidebar
$pageActuelle = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <div class="admin-logo">Hotel <span>Confort</span></div>
    <p class="admin-role-tag">Espace Admin</p>

    <nav class="admin-nav">
        <a href="dashboard.php" class="<?= $pageActuelle === 'dashboard.php' ? 'active' : '' ?>">
            📊 Tableau de bord
        </a>
        <a href="gerer-chambres.php" class="<?= $pageActuelle === 'gerer-chambres.php' ? 'active' : '' ?>">
            🛏️ Chambres
        </a>
        <a href="gerer-reservations.php" class="<?= $pageActuelle === 'gerer-reservations.php' ? 'active' : '' ?>">
            📅 Réservations
        </a>
        <a href="gerer-utilisateurs.php" class="<?= $pageActuelle === 'gerer-utilisateurs.php' ? 'active' : '' ?>">
            👤 Utilisateurs
        </a>
    </nav>

    <div class="admin-sidebar-footer">
        <a href="../index.php">&larr; Voir le site</a>
        <a href="../api/logout.php">Déconnexion</a>
    </div>
</aside>
