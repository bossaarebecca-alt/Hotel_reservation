<?php
/**
 * facture-pdf.php
 * Génère et télécharge un reçu PDF pour une réservation donnée.
 * Accessible par le CLIENT propriétaire de la réservation, ou par l'ADMIN pour n'importe quelle réservation.
 *
 * Utilisation : facture-pdf.php?id=12
 */
require_once 'config.php';
require_once __DIR__ . '/../lib/FPDF/fpdf.php';

redirigerSi(!estConnecte(), '../connexion.php');

$reservationId = (int) ($_GET['id'] ?? 0);

if (!$reservationId) {
    header('Location: ../mon-compte.php');
    exit;
}

// Récupération de la réservation avec les infos chambre + client
$stmt = $pdo->prepare("
    SELECT r.*, c.nom AS chambre_nom, c.type AS chambre_type,
           u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email, u.telephone AS client_telephone
    FROM reservations r
    JOIN chambres c ON r.chambre_id = c.id
    JOIN utilisateurs u ON r.utilisateur_id = u.id
    WHERE r.id = :id
");
$stmt->execute([':id' => $reservationId]);
$reservation = $stmt->fetch();

if (!$reservation) {
    header('Location: ../mon-compte.php');
    exit;
}

// --- Sécurité : seul le client propriétaire OU un admin peut télécharger ce reçu ---
$estProprietaire = $reservation['utilisateur_id'] == $_SESSION['utilisateur_id'];
if (!$estProprietaire && !estAdmin()) {
    header('Location: ../mon-compte.php');
    exit;
}

/**
 * Convertit une chaîne UTF-8 en ISO-8859-1, requis par FPDF pour afficher
 * correctement les caractères accentués français.
 */
function utf8_vers_latin1(string $texte): string {
    return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $texte) ?: $texte;
}

$nuits = (new DateTime($reservation['date_arrivee']))->diff(new DateTime($reservation['date_depart']))->days;

// --- Génération du PDF ---
$pdf = new FPDF();
$pdf->AddPage();

// En-tête
$pdf->SetFont('Helvetica', 'B', 20);
$pdf->SetTextColor(26, 60, 52); // vert Hotel Confort
$pdf->Cell(0, 12, utf8_vers_latin1('Hotel Confort'), 0, 1);

$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(107, 116, 112);
$pdf->Cell(0, 6, utf8_vers_latin1('Lomé, Togo'), 0, 1);
$pdf->Cell(0, 6, 'bossaarebecca@gmail.com', 0, 1);
$pdf->Ln(8);

// Titre du document
$pdf->SetFont('Helvetica', 'B', 14);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 10, utf8_vers_latin1("Reçu de réservation N°" . str_pad($reservation['id'], 5, '0', STR_PAD_LEFT)), 0, 1);
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(107, 116, 112);
$pdf->Cell(0, 6, utf8_vers_latin1('Émis le ' . date('d/m/Y')), 0, 1);
$pdf->Ln(6);

// Ligne de séparation
$pdf->SetDrawColor(229, 226, 221);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
$pdf->Ln(8);

// Informations client
$pdf->SetFont('Helvetica', 'B', 11);
$pdf->SetTextColor(26, 60, 52);
$pdf->Cell(0, 7, utf8_vers_latin1('Client'), 0, 1);
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 6, utf8_vers_latin1($reservation['client_prenom'] . ' ' . $reservation['client_nom']), 0, 1);
$pdf->Cell(0, 6, utf8_vers_latin1($reservation['client_email']), 0, 1);
if ($reservation['client_telephone']) {
    $pdf->Cell(0, 6, utf8_vers_latin1($reservation['client_telephone']), 0, 1);
}
$pdf->Ln(8);

// Détails de la réservation (tableau)
$pdf->SetFont('Helvetica', 'B', 11);
$pdf->SetTextColor(26, 60, 52);
$pdf->Cell(0, 7, utf8_vers_latin1('Détails de la réservation'), 0, 1);
$pdf->Ln(2);

$pdf->SetFillColor(247, 245, 242); // bg-soft
$pdf->SetTextColor(107, 116, 112);
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->Cell(70, 9, utf8_vers_latin1('Chambre'), 1, 0, 'L', true);
$pdf->Cell(40, 9, utf8_vers_latin1('Type'), 1, 0, 'L', true);
$pdf->Cell(40, 9, utf8_vers_latin1('Nuits'), 1, 0, 'C', true);
$pdf->Cell(40, 9, utf8_vers_latin1('Statut'), 1, 1, 'C', true);

$labelsStatut = [
    'en_attente' => 'En attente',
    'confirmee' => 'Confirmée',
    'annulee' => 'Annulée',
];

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Helvetica', '', 9);
$pdf->Cell(70, 9, utf8_vers_latin1($reservation['chambre_nom']), 1, 0, 'L');
$pdf->Cell(40, 9, utf8_vers_latin1($reservation['chambre_type']), 1, 0, 'L');
$pdf->Cell(40, 9, (string) $nuits, 1, 0, 'C');
$pdf->Cell(40, 9, utf8_vers_latin1($labelsStatut[$reservation['statut']] ?? $reservation['statut']), 1, 1, 'C');

$pdf->Ln(4);
$pdf->SetFont('Helvetica', '', 10);
$pdf->Cell(95, 7, utf8_vers_latin1('Date d\'arrivée'), 0, 0);
$pdf->Cell(95, 7, date('d/m/Y', strtotime($reservation['date_arrivee'])), 0, 1);
$pdf->Cell(95, 7, utf8_vers_latin1('Date de départ'), 0, 0);
$pdf->Cell(95, 7, date('d/m/Y', strtotime($reservation['date_depart'])), 0, 1);
$pdf->Cell(95, 7, utf8_vers_latin1('Nombre de personnes'), 0, 0);
$pdf->Cell(95, 7, (string) $reservation['nombre_personnes'], 0, 1);

$pdf->Ln(8);
$pdf->SetDrawColor(229, 226, 221);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
$pdf->Ln(8);

// Total
$pdf->SetFont('Helvetica', 'B', 13);
$pdf->SetTextColor(26, 60, 52);
$pdf->Cell(140, 10, utf8_vers_latin1('Montant total'), 0, 0, 'R');
$pdf->Cell(50, 10, number_format($reservation['prix_total'], 0, ',', ' ') . ' FCFA', 0, 1, 'R');

$pdf->Ln(15);
$pdf->SetFont('Helvetica', 'I', 8);
$pdf->SetTextColor(107, 116, 112);
$pdf->Cell(0, 6, utf8_vers_latin1('Merci de votre confiance — Hotel Confort'), 0, 1, 'C');

// Téléchargement direct du PDF
$pdf->Output('D', 'recu-reservation-' . $reservation['id'] . '.pdf');
exit;
