<?php
/**
 * register.php
 * Traite la soumission du formulaire d'inscription.
 */
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../inscription.php');
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$motDePasse = $_POST['mot_de_passe'] ?? '';
$confirmation = $_POST['confirmation'] ?? '';

// --- Validation ---
if (!$nom || !$prenom || !$email || !$motDePasse) {
    $_SESSION['erreur_inscription'] = "Merci de remplir tous les champs obligatoires.";
    header('Location: ../inscription.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['erreur_inscription'] = "Adresse email invalide.";
    header('Location: ../inscription.php');
    exit;
}

if (strlen($motDePasse) < 6) {
    $_SESSION['erreur_inscription'] = "Le mot de passe doit contenir au moins 6 caractères.";
    header('Location: ../inscription.php');
    exit;
}

if ($motDePasse !== $confirmation) {
    $_SESSION['erreur_inscription'] = "Les mots de passe ne correspondent pas.";
    header('Location: ../inscription.php');
    exit;
}

// --- Vérification que l'email n'est pas déjà utilisé ---
$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = :email");
$stmt->execute([':email' => $email]);

if ($stmt->fetch()) {
    $_SESSION['erreur_inscription'] = "Cette adresse email est déjà utilisée.";
    header('Location: ../inscription.php');
    exit;
}

// --- Création du compte ---
$hash = password_hash($motDePasse, PASSWORD_BCRYPT);

$stmtInsert = $pdo->prepare("
    INSERT INTO utilisateurs (nom, prenom, email, telephone, mot_de_passe, role)
    VALUES (:nom, :prenom, :email, :telephone, :mot_de_passe, 'client')
");
$stmtInsert->execute([
    ':nom' => $nom,
    ':prenom' => $prenom,
    ':email' => $email,
    ':telephone' => $telephone,
    ':mot_de_passe' => $hash,
]);

$nouvelId = $pdo->lastInsertId();

// Connexion automatique après inscription
$_SESSION['utilisateur_id'] = $nouvelId;
$_SESSION['nom'] = $nom;
$_SESSION['prenom'] = $prenom;
$_SESSION['role'] = 'client';

header('Location: ../mon-compte.php');
exit;
