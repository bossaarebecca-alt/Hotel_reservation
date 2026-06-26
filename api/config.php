<?php
/**
 * config.php
 * Connexion à la base de données + démarrage de session.
 * Ce fichier doit être inclus en haut de chaque script PHP qui a besoin
 * de la base de données ou des informations de session.
 */

// Démarrage de la session (pour gérer la connexion utilisateur/admin)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Paramètres de connexion à la base de données (XAMPP par défaut) ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'hotel_reservation');
define('DB_USER', 'root');
define('DB_PASS', ''); // XAMPP : mot de passe vide par défaut

// --- Connexion PDO ---
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // En développement on affiche l'erreur, à retirer en production
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

/**
 * Vérifie si un utilisateur est connecté
 */
function estConnecte() {
    return isset($_SESSION['utilisateur_id']);
}

/**
 * Vérifie si l'utilisateur connecté est admin
 */
function estAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Redirige vers une page si la condition n'est pas remplie
 */
function redirigerSi($condition, $url) {
    if ($condition) {
        header("Location: $url");
        exit;
    }
}
