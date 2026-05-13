-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS rh_system CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE rh_system;

-- Table: departements
CREATE TABLE departements (
  id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: types_conge
CREATE TABLE types_conge (
  id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(100) NOT NULL,
  jours_annuels INT(11) NOT NULL,
  deductible TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: employes
CREATE TABLE employes (
  id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('employe','rh','admin') DEFAULT 'employe',
  departement_id INT(11) UNSIGNED,
  date_embauche DATE NOT NULL,
  actif TINYINT(1) DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (departement_id) REFERENCES departements(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: soldes
CREATE TABLE soldes (
  id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employe_id INT(11) UNSIGNED NOT NULL,
  type_conge_id INT(11) UNSIGNED NOT NULL,
  annee INT(4) NOT NULL,
  jours_attribues DECIMAL(5,2) NOT NULL,
  jours_pris DECIMAL(5,2) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (employe_id) REFERENCES employes(id) ON DELETE CASCADE,
  FOREIGN KEY (type_conge_id) REFERENCES types_conge(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: conges
CREATE TABLE conges (
  id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employe_id INT(11) UNSIGNED NOT NULL,
  type_conge_id INT(11) UNSIGNED NOT NULL,
  date_debut DATE NOT NULL,
  date_fin DATE NOT NULL,
  nb_jours DECIMAL(5,2) NOT NULL,
  motif TEXT,
  statut ENUM('en_attente','approuvee','refusee','annulee') DEFAULT 'en_attente',
  commentaire_rh TEXT,
  traite_par INT(11) UNSIGNED,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (employe_id) REFERENCES employes(id) ON DELETE CASCADE,
  FOREIGN KEY (type_conge_id) REFERENCES types_conge(id) ON DELETE CASCADE,
  FOREIGN KEY (traite_par) REFERENCES employes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert departements
INSERT INTO departements (nom, description) VALUES
('Ressources Humaines', 'Département des ressources humaines'),
('Informatique', 'Département informatique et développement'),
('Finance', 'Département finance et comptabilité'),
('Ventes', 'Département ventes et commercial'),
('Logistique', 'Département logistique et approvisionnement');

-- Insert types_conge
INSERT INTO types_conge (libelle, jours_annuels, deductible) VALUES
('Congé annuel', 25, 1),
('Congé maladie', 10, 0),
('Congé maternité', 112, 0),
('Permission', 5, 1);

-- Insert employes (passwords: hashed with bcrypt)
-- admin@techmada.fr: admin123
-- marie.dupont@techmada.fr: rh123
-- jean.martin@techmada.fr: emp123
-- paul.bernard@techmada.fr: emp123
-- sophie.durand@techmada.fr: emp123
-- pierre.lemoine@techmada.fr: emp123

INSERT INTO employes (nom, prenom, email, password, role, departement_id, date_embauche, actif) VALUES
('Admin', 'Administrateur', 'admin@techmada.fr', '$2y$12$5vNwwzyZokY3AUowSbsXN.Wb6R04mp6h2Ei8RN6toSuGXnPUbNQTu', 'admin', 1, '2020-01-01', 1),
('Dupont', 'Marie', 'marie.dupont@techmada.fr', '$2y$12$ZdAyO4iUjVGJDAdwFdyq4OIrm1ZHPvTMT1iAzVQTDtwM6bse3nNES', 'rh', 1, '2020-03-15', 1),
('Martin', 'Jean', 'jean.martin@techmada.fr', '$2y$12$A7HFYIjAGHZFW7DK5B9Ejeu8b3Jl6N0Yuth.gtczWhWnDVeBN8PU.', 'employe', 2, '2021-06-01', 1),
('Bernard', 'Paul', 'paul.bernard@techmada.fr', '$2y$12$A7HFYIjAGHZFW7DK5B9Ejeu8b3Jl6N0Yuth.gtczWhWnDVeBN8PU.', 'employe', 2, '2021-08-15', 1),
('Durand', 'Sophie', 'sophie.durand@techmada.fr', '$2y$12$A7HFYIjAGHZFW7DK5B9Ejeu8b3Jl6N0Yuth.gtczWhWnDVeBN8PU.', 'employe', 3, '2022-01-10', 1),
('Lemoine', 'Pierre', 'pierre.lemoine@techmada.fr', '$2y$12$A7HFYIjAGHZFW7DK5B9Ejeu8b3Jl6N0Yuth.gtczWhWnDVeBN8PU.', 'employe', 4, '2022-03-01', 1);

-- Insert soldes
INSERT INTO soldes (employe_id, type_conge_id, annee, jours_attribues, jours_pris) VALUES
-- Admin
(1, 1, 2026, 25, 0),
(1, 2, 2026, 10, 0),
-- RH
(2, 1, 2026, 25, 2),
(2, 2, 2026, 10, 0),
-- Employé 1
(3, 1, 2026, 25, 0),
(3, 2, 2026, 10, 0),
-- Employé 2
(4, 1, 2026, 25, 5),
(4, 2, 2026, 10, 0),
-- Employé 3
(5, 1, 2026, 25, 0),
(5, 2, 2026, 10, 1),
-- Employé 4
(6, 1, 2026, 25, 3),
(6, 2, 2026, 10, 0);
