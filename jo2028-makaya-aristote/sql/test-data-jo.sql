-- Jeu de test (données fictives). À importer APRÈS jo2028.sql.
SET NAMES utf8mb4;

INSERT INTO pays (nom_pays) VALUES ('France'),('États-Unis'),('Japon'),('Brésil'),('Royaume-Uni'),('Kenya'),('Australie'),('Canada');
INSERT INTO genre (nom_genre) VALUES ('Femme'),('Homme'),('Mixte');
INSERT INTO sport (nom_sport) VALUES ('Athlétisme'),('Natation'),('Basketball'),('Gymnastique'),('Judo'),('Skateboard');

INSERT INTO lieu (nom_lieu, adresse_lieu, cp_lieu, ville_lieu) VALUES
('Los Angeles Memorial Coliseum','3911 S Figueroa St','90037','Los Angeles'),
('SoFi Stadium','1001 Stadium Dr','90301','Inglewood'),
('Crypto.com Arena','1111 S Figueroa St','90015','Los Angeles'),
('Rose Bowl Stadium','1001 Rose Bowl Dr','91103','Pasadena'),
('Long Beach Convention Center','300 E Ocean Blvd','90802','Long Beach');

-- Athlètes fictifs
INSERT INTO athlete (nom_athlete, prenom_athlete, id_pays, id_genre) VALUES
('Durand','Camille',1,1),('Martin','Lucas',1,2),('Johnson','Emily',2,1),('Smith','Jordan',2,2),
('Tanaka','Hiro',3,2),('Sato','Yuki',3,1),('Silva','Rafael',4,2),('Kamau','Grace',6,1),('Brown','Oliver',5,2),('Wilson','Chloe',7,1);

INSERT INTO epreuve (date_epreuve, heure_epreuve, id_lieu, id_sport) VALUES
('2028-07-15','10:00:00',1,1),('2028-07-15','18:30:00',1,1),('2028-07-16','11:00:00',5,2),
('2028-07-17','19:00:00',3,3),('2028-07-18','14:00:00',3,4),('2028-07-19','09:30:00',5,5),
('2028-07-20','16:00:00',4,6),('2028-07-21','20:00:00',2,1);

INSERT INTO participer (id_athlete, id_epreuve, resultat) VALUES
(3,1,'Or – 10,85 s'),(5,1,'Argent – 10,91 s'),(7,1,'Bronze – 10,97 s'),
(1,2,'Or – 22,40 s'),(8,2,'Argent – 22,55 s'),
(6,3,'Or – 1 min 52,10 s'),(10,3,'Argent – 1 min 52,80 s'),
(2,6,'Or – Ippon'),(4,6,'Argent – Waza-ari'),
(9,7,'Or – 87,4 pts');

-- Comptes de test : admin / Admin2028!   et   gestionnaire / Gestion2028!   (hash Bcrypt, à changer en production)
INSERT INTO administrateur (nom_admin, prenom_admin, login, password) VALUES
('Administrateur','Principal','admin','$2y$12$I5WgbyE..n9Y5S6eE34am.VFJqK0l6ZyCwt3grHmUe7T2dexJVKea'),
('Gestionnaire','Test','gestionnaire','$2y$12$LbkwG5pbswVq2hO91qQH5uOfLc85zN2v0FkhHCR7Ow39ZVsAv5O42');
