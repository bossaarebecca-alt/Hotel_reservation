<?php
/**
 * supprimer-utilisateur.php
 * Permet à l'admin de supprimer un compte client.
 */
require_once 'config.php';

redirigerSi(!estConnecte() || !estAdmin(), '../admin/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/gerer-utilisateurs.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

// Sécurité : on ne supprime jamais un admin, ni soi-même, via cette route
$stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = :id AND role = 'client'");
$stmt->execute([':id' => $id]);

header('Location: ../admin/gerer-utilisateurs.php');
exit;
