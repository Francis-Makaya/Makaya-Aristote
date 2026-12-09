-- Schéma de la base nom_prenom_jo2028 (MPD – 8 tables)
-- En local : créer la base dans phpMyAdmin puis l'importer. Sur Infinity Free : créer la base depuis le panneau, puis importer ce fichier.
-- CREATE DATABASE IF NOT EXISTS nom_prenom_jo2028 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE nom_prenom_jo2028;

SET NAMES utf8mb4;
DROP TABLE IF EXISTS participer, epreuve, athlete, administrateur, lieu, sport, pays, genre;

CREATE TABLE administrateur (
  id_admin     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom_admin    VARCHAR(50)  NOT NULL,
  prenom_admin VARCHAR(50)  NOT NULL,
  login        VARCHAR(50)  NOT NULL,
  password     VARCHAR(255) NOT NULL,           -- hash Bcrypt (password_hash)
  PRIMARY KEY (id_admin),
  UNIQUE KEY uq_admin_login (login)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sport (
  id_sport  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom_sport VARCHAR(80) NOT NULL,
  PRIMARY KEY (id_sport),
  UNIQUE KEY uq_sport_nom (nom_sport)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lieu (
  id_lieu      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom_lieu     VARCHAR(100) NOT NULL,
  adresse_lieu VARCHAR(150) NOT NULL,
  cp_lieu      CHAR(5)      NOT NULL,
  ville_lieu   VARCHAR(80)  NOT NULL,
  PRIMARY KEY (id_lieu),
  UNIQUE KEY uq_lieu_nom (nom_lieu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pays (
  id_pays  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom_pays VARCHAR(80) NOT NULL,
  PRIMARY KEY (id_pays),
  UNIQUE KEY uq_pays_nom (nom_pays)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE genre (
  id_genre  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom_genre VARCHAR(40) NOT NULL,
  PRIMARY KEY (id_genre),
  UNIQUE KEY uq_genre_nom (nom_genre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE athlete (
  id_athlete     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom_athlete    VARCHAR(60) NOT NULL,
  prenom_athlete VARCHAR(60) NOT NULL,
  id_pays        INT UNSIGNED NOT NULL,
  id_genre       INT UNSIGNED NOT NULL,
  PRIMARY KEY (id_athlete),
  UNIQUE KEY uq_athlete (nom_athlete, prenom_athlete, id_pays),
  CONSTRAINT fk_athlete_pays  FOREIGN KEY (id_pays)  REFERENCES pays(id_pays),
  CONSTRAINT fk_athlete_genre FOREIGN KEY (id_genre) REFERENCES genre(id_genre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE epreuve (
  id_epreuve    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  date_epreuve  DATE NOT NULL,
  heure_epreuve TIME NOT NULL,
  id_lieu       INT UNSIGNED NOT NULL,
  id_sport      INT UNSIGNED NOT NULL,
  PRIMARY KEY (id_epreuve),
  UNIQUE KEY uq_epreuve (id_sport, id_lieu, date_epreuve, heure_epreuve),
  CONSTRAINT fk_epreuve_lieu  FOREIGN KEY (id_lieu)  REFERENCES lieu(id_lieu),
  CONSTRAINT fk_epreuve_sport FOREIGN KEY (id_sport) REFERENCES sport(id_sport)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE participer (
  id_athlete INT UNSIGNED NOT NULL,
  id_epreuve INT UNSIGNED NOT NULL,
  resultat   VARCHAR(100) NOT NULL,
  PRIMARY KEY (id_athlete, id_epreuve),             -- un seul résultat par couple athlète/épreuve
  CONSTRAINT fk_part_athlete FOREIGN KEY (id_athlete) REFERENCES athlete(id_athlete),
  CONSTRAINT fk_part_epreuve FOREIGN KEY (id_epreuve) REFERENCES epreuve(id_epreuve)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
