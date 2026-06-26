<?php
/**
 * admin_guard.php
 * À inclure en haut de chaque page admin (après config.php).
 * Bloque l'accès si l'utilisateur n'est pas connecté en tant qu'admin.
 */
require_once __DIR__ . '/../api/config.php';

if (!estConnecte() || !estAdmin()) {
    header('Location: login.php');
    exit;
}
