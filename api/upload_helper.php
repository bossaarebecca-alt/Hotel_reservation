<?php
/**
 * upload_helper.php
 * Fonctions utilitaires pour gérer l'upload d'images de chambres en toute sécurité.
 */

// Configuration de l'upload
define('UPLOAD_DIR', __DIR__ . '/../images/chambres/');   // chemin physique sur le serveur
define('UPLOAD_URL_PREFIX', 'images/chambres/');          // chemin utilisé dans le HTML/BDD
define('MAX_UPLOAD_SIZE', 3 * 1024 * 1024);               // 3 Mo max
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

/**
 * Traite l'upload d'une image de chambre.
 *
 * @param array $fichier Le tableau $_FILES['nom_du_champ']
 * @return array ['succes' => bool, 'chemin' => string|null, 'erreur' => string|null]
 */
function traiterUploadImage(array $fichier): array {
    // Aucun fichier envoyé : pas une erreur, on garde l'image existante (cas d'une modification)
    if (!isset($fichier['error']) || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
        return ['succes' => true, 'chemin' => null, 'erreur' => null];
    }

    // Erreurs PHP d'upload (taille serveur dépassée, etc.)
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        return ['succes' => false, 'chemin' => null, 'erreur' => "Erreur lors de l'envoi du fichier (code {$fichier['error']})."];
    }

    // Vérification de la taille
    if ($fichier['size'] > MAX_UPLOAD_SIZE) {
        return ['succes' => false, 'chemin' => null, 'erreur' => "L'image dépasse la taille maximale autorisée (3 Mo)."];
    }

    // Vérification de l'extension
    $nomOriginal = $fichier['name'];
    $extension = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));

    if (!in_array($extension, ALLOWED_EXTENSIONS, true)) {
        return ['succes' => false, 'chemin' => null, 'erreur' => "Format non autorisé. Utilisez JPG, PNG ou WEBP."];
    }

    // Vérification que c'est une vraie image (et pas un fichier renommé en .jpg)
    $infosImage = @getimagesize($fichier['tmp_name']);
    if ($infosImage === false) {
        return ['succes' => false, 'chemin' => null, 'erreur' => "Le fichier envoyé n'est pas une image valide."];
    }

    // Création du dossier si besoin
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    // Nom de fichier unique pour éviter les conflits/écrasements
    $nomFichier = uniqid('chambre_', true) . '.' . $extension;
    $cheminComplet = UPLOAD_DIR . $nomFichier;

    if (!move_uploaded_file($fichier['tmp_name'], $cheminComplet)) {
        return ['succes' => false, 'chemin' => null, 'erreur' => "Impossible d'enregistrer l'image sur le serveur."];
    }

    return ['succes' => true, 'chemin' => UPLOAD_URL_PREFIX . $nomFichier, 'erreur' => null];
}

/**
 * Supprime physiquement une image de chambre (utilisé lors d'une suppression/remplacement).
 * Ne supprime jamais les images placeholder externes (URL http).
 */
function supprimerImageChambre(?string $cheminRelatif): void {
    if (!$cheminRelatif) return;
    if (str_starts_with($cheminRelatif, 'http')) return; // image externe, on ne touche pas

    $cheminComplet = __DIR__ . '/../' . $cheminRelatif;
    if (is_file($cheminComplet)) {
        @unlink($cheminComplet);
    }
}
