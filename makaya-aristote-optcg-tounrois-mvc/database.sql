-- ============================================
-- Base de données : nom_prenom_optcg_mvc
-- Gestion des tournois One Piece TCG
-- Un joueur peut s'inscrire à plusieurs tournois (relation N,N)
-- ============================================

SET NAMES utf8mb4;

-- On supprime la base si elle existe déjà, pour repartir d'une base
-- propre à chaque exécution de ce script (utile en phase de test).
DROP DATABASE IF EXISTS nom_prenom_optcg_mvc;

CREATE DATABASE nom_prenom_optcg_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nom_prenom_optcg_mvc;

-- Table des joueurs
CREATE TABLE joueur (
    id_joueur INT PRIMARY KEY AUTO_INCREMENT,
    pseudo_joueur VARCHAR(50) UNIQUE NOT NULL,
    nom_joueur VARCHAR(100) NOT NULL,
    prenom_joueur VARCHAR(100) NOT NULL,
    mail_joueur VARCHAR(100) UNIQUE NOT NULL
);

-- Table des tournois.
-- Le lieu est décomposé en adresse / code postal / ville, comme on
-- décompose toujours une adresse en base de données : cela permet par
-- exemple de rechercher ou trier facilement par ville ou code postal.
CREATE TABLE tournoi (
    id_tournoi INT PRIMARY KEY AUTO_INCREMENT,
    nom_tournoi VARCHAR(100) NOT NULL,
    date_tournoi DATE NOT NULL,
    nb_places_max INT NOT NULL,
    adresse_tournoi VARCHAR(150) NOT NULL,
    cp_tournoi VARCHAR(5) NOT NULL,
    ville_tournoi VARCHAR(100) NOT NULL
);

-- Table d'association : résout la relation N,N entre joueur et tournoi.
-- Clé primaire composite (id_joueur, id_tournoi) : empêche naturellement
-- un joueur de s'inscrire deux fois au même tournoi.
CREATE TABLE inscrire (
    id_joueur INT NOT NULL,
    id_tournoi INT NOT NULL,
    PRIMARY KEY (id_joueur, id_tournoi),
    FOREIGN KEY (id_joueur) REFERENCES joueur(id_joueur),
    FOREIGN KEY (id_tournoi) REFERENCES tournoi(id_tournoi)
);

-- Table des administrateurs
CREATE TABLE admin (
    id_admin INT PRIMARY KEY AUTO_INCREMENT,
    login_admin VARCHAR(50) UNIQUE NOT NULL,
    password_admin VARCHAR(255) NOT NULL
);

-- ============================================
-- Données de test
-- ============================================

-- Un administrateur de test (mot de passe "admin123" haché avec Bcrypt)
INSERT INTO admin (login_admin, password_admin) VALUES
('admin', '$2b$10$.licCheRRnITuFm7aBYIO.eNmAeI2tat3dffxoXzbxG.C1gGh9Kam');

-- 3 tournois, limités à 8 places pour faciliter les tests :
-- - id_tournoi = 1 : sera COMPLET (8/8)
-- - id_tournoi = 2 : presque complet (7/8, il restera 1 place)
-- - id_tournoi = 3 : vide (0/8)
INSERT INTO tournoi (nom_tournoi, date_tournoi, nb_places_max, adresse_tournoi, cp_tournoi, ville_tournoi) VALUES
('Local Paris - Manga Café', '2026-10-04', 8, '12 rue de la Convention', '75015', 'Paris'),
('Regional Lyon', '2026-10-18', 8, '8 place Bellecour', '69002', 'Lyon'),
('Online Qualifier', '2026-11-01', 8, '5 avenue des Sports', '31000', 'Toulouse');

-- 13 joueurs de test
-- (id_joueur = 1 pour StrawHatKing, 2 pour RedHairFan, etc., dans l'ordre)
INSERT INTO joueur (pseudo_joueur, nom_joueur, prenom_joueur, mail_joueur) VALUES
('StrawHatKing', 'Dupont', 'Lucas', 'lucas.dupont@email.fr'),
('RedHairFan', 'Martin', 'Emma', 'emma.martin@email.fr'),
('PirateHunter', 'Bernard', 'Hugo', 'hugo.bernard@email.fr'),
('KidGamer', 'Petit', 'Léa', 'lea.petit@email.fr'),
('SurgeonOfDeath', 'Robert', 'Nathan', 'nathan.robert@email.fr'),
('Joker92', 'Richard', 'Chloé', 'chloe.richard@email.fr'),
('BeastKingTCG', 'Durand', 'Enzo', 'enzo.durand@email.fr'),
('DesertSpider', 'Moreau', 'Manon', 'manon.moreau@email.fr'),
('SweetCommander', 'Simon', 'Sarah', 'sarah.simon@email.fr'),
('GhostPrincess', 'Laurent', 'Inès', 'ines.laurent@email.fr'),
('SnakePrincess', 'Michel', 'Camille', 'camille.michel@email.fr'),
('FireFistJr', 'Garcia', 'Nolan', 'nolan.garcia@email.fr'),
('IceAdmiral', 'David', 'Jade', 'jade.david@email.fr');

-- Tournoi 1 : Local Paris — 8 inscriptions (COMPLET)
INSERT INTO inscrire (id_joueur, id_tournoi) VALUES
(1, 1), (2, 1), (3, 1), (4, 1), (5, 1), (6, 1), (7, 1), (8, 1);

-- Tournoi 2 : Regional Lyon — 7 inscriptions (places restantes : 1).
-- Les joueurs 1 et 2 sont déjà inscrits au tournoi 1 : cela illustre
-- qu'un même joueur peut s'inscrire à plusieurs tournois différents.
INSERT INTO inscrire (id_joueur, id_tournoi) VALUES
(9, 2), (10, 2), (11, 2), (12, 2), (13, 2), (1, 2), (2, 2);

-- Tournoi 3 : Online Qualifier — 0 inscription (aucun joueur pour l'instant)
