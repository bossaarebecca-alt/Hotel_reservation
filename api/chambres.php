<?php
/**
 * chambres.php (api)
 * CRUD des chambres, réservé à l'administrateur.
 */
require_once 'config.php';

redirigerSi(!estConnecte() || !estAdmin(), '../admin/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/gerer-chambres.php');
    exit;
}

$action = $_POST['action'] ?? '';

switch ($action) {

    case 'ajouter':
        $stmt = $pdo->prepare("
            INSERT INTO chambres (nom, type, description, prix_par_nuit, capacite, image, equipements, disponible)
            VALUES (:nom, :type, :description, :prix, :capacite, :image, :equipements, :disponible)
        ");
        $stmt->execute([
            ':nom' => trim($_POST['nom'] ?? ''),
            ':type' => trim($_POST['type'] ?? ''),
            ':description' => trim($_POST['description'] ?? ''),
            ':prix' => (float) ($_POST['prix_par_nuit'] ?? 0),
            ':capacite' => (int) ($_POST['capacite'] ?? 1),
            ':image' => trim($_POST['image'] ?? ''),
            ':equipements' => trim($_POST['equipements'] ?? ''),
            ':disponible' => isset($_POST['disponible']) ? 1 : 0,
        ]);
        $_SESSION['succes_admin'] = "Chambre ajoutée avec succès.";
        break;

    case 'modifier':
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("
            UPDATE chambres
            SET nom = :nom, type = :type, description = :description,
                prix_par_nuit = :prix, capacite = :capacite, image = :image,
                equipements = :equipements, disponible = :disponible
            WHERE id = :id
        ");
        $stmt->execute([
            ':nom' => trim($_POST['nom'] ?? ''),
            ':type' => trim($_POST['type'] ?? ''),
            ':description' => trim($_POST['description'] ?? ''),
            ':prix' => (float) ($_POST['prix_par_nuit'] ?? 0),
            ':capacite' => (int) ($_POST['capacite'] ?? 1),
            ':image' => trim($_POST['image'] ?? ''),
            ':equipements' => trim($_POST['equipements'] ?? ''),
            ':disponible' => isset($_POST['disponible']) ? 1 : 0,
            ':id' => $id,
        ]);
        $_SESSION['succes_admin'] = "Chambre modifiée avec succès.";
        break;

    case 'supprimer':
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM chambres WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $_SESSION['succes_admin'] = "Chambre supprimée.";
        break;
}

header('Location: ../admin/gerer-chambres.php');
exit;
