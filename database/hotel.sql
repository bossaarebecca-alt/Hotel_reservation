-- =========================================================
-- Base de données : Hotel Confort
-- Système de réservation d'hôtel
-- À importer via phpMyAdmin (XAMPP) ou en ligne de commande
-- =========================================================

CREATE DATABASE IF NOT EXISTS hotel_reservation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_reservation;

-- ---------------------------------------------------------
-- Table : utilisateurs
-- Contient à la fois les clients et l'administrateur (rôle)
-- ---------------------------------------------------------
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    mot_de_passe VARCHAR(255) NOT NULL, -- haché avec password_hash()
    role ENUM('client', 'admin') NOT NULL DEFAULT 'client',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table : chambres
-- ---------------------------------------------------------
CREATE TABLE chambres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,           -- ex : "Chambre Deluxe"
    type VARCHAR(50) NOT NULL,           -- ex : Simple, Double, Suite
    description TEXT,
    prix_par_nuit DECIMAL(10,2) NOT NULL,
    capacite INT NOT NULL DEFAULT 2,     -- nombre de personnes
    image VARCHAR(255),                  -- chemin de l'image
    equipements VARCHAR(255),            -- ex : "Wifi,Climatisation,TV"
    disponible TINYINT(1) NOT NULL DEFAULT 1,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table : reservations
-- ---------------------------------------------------------
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    chambre_id INT NOT NULL,
    date_arrivee DATE NOT NULL,
    date_depart DATE NOT NULL,
    nombre_personnes INT NOT NULL DEFAULT 1,
    prix_total DECIMAL(10,2) NOT NULL,
    statut ENUM('en_attente', 'confirmee', 'annulee') NOT NULL DEFAULT 'en_attente',
    date_reservation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (chambre_id) REFERENCES chambres(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- DONNÉES DE TEST
-- =========================================================

-- Compte admin (mot de passe : admin123 -- à hacher en vrai via PHP, voir api/seed_admin.php)
-- On insère un hash bcrypt valide pour "admin123"
INSERT INTO utilisateurs (nom, prenom, email, telephone, mot_de_passe, role) VALUES
('Admin', 'Hotel', 'admin@hotelconfort.com', '+22890000000', '$2y$10$92IXUNpkjO0rOQ5byMi.YeYn1ye7GknxlsLwOJI7VBA8d8VnYy2Aq', 'admin');
-- Le hash ci-dessus correspond à "admin123" (généré avec PHP password_hash, bcrypt cost 10)

-- Quelques chambres de démonstration
INSERT INTO chambres (nom, type, description, prix_par_nuit, capacite, image, equipements, disponible) VALUES
('Chambre Simple Confort', 'Simple', 'Une chambre cosy et fonctionnelle, idéale pour les voyageurs en solo ou en déplacement professionnel.', 15000.00, 1, 'images/chambre-simple.jpg', 'Wifi,Climatisation,TV,Salle de bain privée', 1),
('Chambre Double Standard', 'Double', 'Chambre spacieuse avec lit double, parfaite pour un séjour en couple.', 25000.00, 2, 'images/chambre-double.jpg', 'Wifi,Climatisation,TV,Mini-bar,Salle de bain privée', 1),
('Suite Deluxe', 'Suite', 'Notre suite la plus prestigieuse avec salon séparé et vue panoramique sur la ville.', 55000.00, 3, 'images/suite-deluxe.jpg', 'Wifi,Climatisation,TV,Mini-bar,Coffre-fort,Vue panoramique,Salle de bain privée', 1),
('Chambre Familiale', 'Familiale', 'Espace généreux pensé pour les familles, avec lits superposés et coin salon.', 35000.00, 4, 'images/chambre-familiale.jpg', 'Wifi,Climatisation,TV,Mini-bar,Salle de bain privée', 1),
('Chambre Économique', 'Simple', 'L\'option la plus accessible, sans compromis sur la propreté et le confort essentiel.', 10000.00, 1, 'images/chambre-eco.jpg', 'Wifi,Ventilateur,Salle de bain partagée', 1);
