<?php
/**
 * login.php
 * Traite la soumission du formulaire de connexion.
 */
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../connexion.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$motDePasse = $_POST['mot_de_passe'] ?? '';
$redirect = $_POST['redirect'] ?? '';

if (!$email || !$motDePasse) {
    $_SESSION['erreur_connexion'] = "Merci de remplir tous les champs.";
    header('Location: ../connexion.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
$stmt->execute([':email' => $email]);
$utilisateur = $stmt->fetch();

if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
    $_SESSION['erreur_connexion'] = "Email ou mot de passe incorrect.";
    header('Location: ../connexion.php');
    exit;
}

// --- Connexion réussie ---
$_SESSION['utilisateur_id'] = $utilisateur['id'];
$_SESSION['nom'] = $utilisateur['nom'];
$_SESSION['prenom'] = $utilisateur['prenom'];
$_SESSION['role'] = $utilisateur['role'];

// Redirection : admin -> dashboard, sinon -> page demandée ou compte
if ($utilisateur['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
} elseif ($redirect) {
    header('Location: ../' . $redirect);
} else {
    header('Location: ../mon-compte.php');
}
exit;
