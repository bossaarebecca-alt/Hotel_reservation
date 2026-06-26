# Hotel Confort — Système de réservation d'hôtel

Application web complète de réservation de chambres d'hôtel, développée en PHP/MySQL avec HTML/CSS/JavaScript.

## Fonctionnalités

**Côté visiteur**
- Catalogue de chambres avec recherche par dates et capacité
- Vérification automatique de disponibilité (anti double-réservation)
- Inscription / connexion client
- Réservation en ligne avec calcul automatique du prix total

**Côté client connecté**
- Historique des réservations
- Annulation de ses propres réservations

**Côté admin** (`/admin`)
- Tableau de bord avec statistiques (chambres, réservations, revenu)
- Gestion complète des chambres (ajouter / modifier / supprimer)
- Gestion des réservations (confirmer / annuler)
- Gestion des utilisateurs (liste, suppression de comptes clients)

## Stack technique

- **Front-end** : HTML5, CSS3, JavaScript vanilla
- **Back-end** : PHP 8 (PDO pour la base de données)
- **Base de données** : MySQL / MariaDB
- **Environnement local** : XAMPP

---

## Installation en local (XAMPP)

### 1. Copier le projet
Place le dossier `hotel-reservation` dans :
```
C:\xampp\htdocs\hotel-reservation
```

### 2. Démarrer XAMPP
Lance le panneau de contrôle XAMPP et démarre **Apache** et **MySQL**.

### 3. Créer la base de données
1. Ouvre `http://localhost/phpmyadmin`
2. Clique sur l'onglet **SQL**
3. Copie-colle le contenu du fichier `database/hotel.sql` et exécute-le

Cela va créer la base `hotel_reservation` avec les tables `utilisateurs`, `chambres`, `reservations`, ainsi que :
- Un compte **admin** de test : `admin@hotelconfort.com` / `admin123`
- 5 chambres de démonstration

### 4. Vérifier la configuration
Le fichier `api/config.php` est déjà configuré pour XAMPP par défaut (`root` sans mot de passe). Si ta configuration MySQL est différente, ajuste les constantes `DB_HOST`, `DB_USER`, `DB_PASS` dans ce fichier.

### 5. Lancer le site
Ouvre dans le navigateur :
```
http://localhost/hotel-reservation/index.php
```

Pour l'espace admin :
```
http://localhost/hotel-reservation/admin/login.php
```

---

## Structure du projet

```
hotel-reservation/
├── index.php              page d'accueil
├── chambres.php            catalogue + recherche
├── chambre-detail.php      détail chambre + formulaire réservation
├── connexion.php / inscription.php
├── mon-compte.php          espace client
├── a-propos.php / contact.php
├── admin/                  back-office (protégé par admin_guard.php)
│   ├── login.php
│   ├── dashboard.php
│   ├── gerer-chambres.php
│   ├── gerer-reservations.php
│   ├── gerer-utilisateurs.php
│   ├── sidebar.php / admin.css / admin_guard.php
├── api/                    logique back-end (PHP)
│   ├── config.php          connexion BDD + sessions
│   ├── login.php / register.php / logout.php
│   ├── reservations.php / annuler-reservation.php / maj-statut-reservation.php
│   ├── chambres.php        CRUD chambres (admin)
│   └── supprimer-utilisateur.php
├── css/style.css
├── js/script.js
├── images/                  (à compléter avec tes propres photos de chambres)
└── database/hotel.sql
```

## Sécurité mise en place
- Mots de passe hachés avec `password_hash()` (bcrypt)
- Requêtes SQL préparées (PDO) contre les injections SQL
- Échappement systématique des sorties avec `htmlspecialchars()` contre le XSS
- Vérification de session pour protéger les pages client (`mon-compte.php`) et admin (`admin_guard.php`)
- Vérification de chevauchement de dates côté serveur (pas seulement côté JS)

## Pistes d'amélioration possibles
- Upload d'images réelles pour les chambres (au lieu d'une URL texte)
- Pagination du catalogue de chambres
- Envoi d'un email de confirmation de réservation (PHPMailer)
- Filtrage par type de chambre / fourchette de prix
- Export PDF des factures de réservation
- Passage à un framework (Laravel) si tu veux aller plus loin

---

## Déploiement en ligne

Ce projet nécessite PHP + MySQL côté serveur, donc **GitHub Pages et Vercel statique ne fonctionnent pas** directement pour la partie back-end. Options recommandées :

- **InfinityFree** ou **000webhost** : hébergement PHP/MySQL gratuit, simple pour un projet académique
- **Railway** ou **Render** : possible avec un buildpack PHP, plus technique
- **Hébergement local pour la démo** : XAMPP + ngrok pour exposer temporairement ton serveur local lors d'une démonstration ou d'un entretien

Pour push le code sur GitHub (le code uniquement, pas besoin d'exporter ta base de données complète) :
```bash
cd hotel-reservation
git init
git add .
git commit -m "Initial commit - Hotel Confort"
git branch -M main
git remote add origin https://github.com/bossaarebecca-alt/hotel-reservation.git
git push -u origin main
```

Pense à ajouter un `.gitignore` pour ne pas pousser de fichiers inutiles si tu ajoutes plus tard des dépendances.
