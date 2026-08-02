CREATE DATABASE IF NOT EXISTS Residence;
USE Residence;

CREATE TABLE IF NOT EXISTS User (
    Id_user INT PRIMARY KEY AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL,
    Prenom VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    Section ENUM('client','admin','employer','directeur') NOT NULL
);

CREATE TABLE IF NOT EXISTS Admin (
    Id_admin INT PRIMARY KEY,
    CONSTRAINT fk_admin FOREIGN KEY (Id_admin) REFERENCES User(Id_user) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Session (
    token VARCHAR(128) PRIMARY KEY,
    Id_user INT NOT NULL,
    Date_connexion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Date_deconnexion DATETIME NULL,
    Actif TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_session_user FOREIGN KEY (Id_user) REFERENCES User(Id_user) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Client (
    CIN VARCHAR(30) PRIMARY KEY,
    Id_user INT NOT NULL UNIQUE,
    Numero VARCHAR(20),
    Adresse VARCHAR(255),
    CONSTRAINT fk_client_user FOREIGN KEY (Id_user) REFERENCES User(Id_user) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Employer (
    CIN VARCHAR(20) PRIMARY KEY,
    Id_user INT NOT NULL UNIQUE,
    Poste VARCHAR(100),
    Salaire DECIMAL(12,2),
    CONSTRAINT fk_employer_user FOREIGN KEY (Id_user) REFERENCES User(Id_user) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Directeur (
    Id_directeur INT PRIMARY KEY,
    CONSTRAINT fk_directeur_user FOREIGN KEY (Id_directeur) REFERENCES User(Id_user) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Logement (
    Id_logement INT PRIMARY KEY,
    Id_admin INT,
    Type_logement VARCHAR(50),
    Numero VARCHAR(20),
    Superficie DECIMAL(8,2),
    Capacite_max INT,
    Capacite_fille INT,
    Capacite_garcon INT,
    Statut VARCHAR(30),
    Prix_jour DECIMAL(10,2),
    Prix_semaine DECIMAL(10,2),
    Prix_mois DECIMAL(10,2),
    CONSTRAINT fk_logement_admin FOREIGN KEY (Id_admin) REFERENCES Admin(Id_admin)
);

CREATE TABLE IF NOT EXISTS Service (
    Id_service INT PRIMARY KEY,
    Id_admin INT,
    Nom VARCHAR(100),
    Heure_service TIME,
    Statut VARCHAR(30),
    Prix DECIMAL(10,2),
    CONSTRAINT fk_service_admin FOREIGN KEY (Id_admin) REFERENCES Admin(Id_admin)
);

-- Id_logement NULL pour réservation service seul
CREATE TABLE IF NOT EXISTS Reservation (
    Id_reservation INT PRIMARY KEY,
    CIN_client VARCHAR(30) NOT NULL,
    Id_logement INT NULL,
    Date_reservation DATE,
    Date_arrivee_prevu DATE,
    Date_depart_prevu DATE,
    Nombre_client INT,
    Statut VARCHAR(30),
    CONSTRAINT fk_reservation_client   FOREIGN KEY (CIN_client)  REFERENCES Client(CIN),
    CONSTRAINT fk_reservation_logement FOREIGN KEY (Id_logement) REFERENCES Logement(Id_logement)
);

CREATE TABLE IF NOT EXISTS Associer (
    Id_reservation INT NOT NULL,
    Id_service INT NOT NULL,
    Quantite INT,
    Date_service DATE,
    PRIMARY KEY (Id_reservation, Id_service),
    CONSTRAINT fk_associer_reservation FOREIGN KEY (Id_reservation) REFERENCES Reservation(Id_reservation) ON DELETE CASCADE,
    CONSTRAINT fk_associer_service     FOREIGN KEY (Id_service)     REFERENCES Service(Id_service)         ON DELETE CASCADE
);

-- Paiement enrichi (mode + détails + statut En attente / Payé)
CREATE TABLE IF NOT EXISTS Paiement (
    Id_paiement      INT PRIMARY KEY AUTO_INCREMENT,
    Id_reservation   INT NOT NULL,
    Date             DATE,
    Mode_paiement    VARCHAR(50),
    Montant          DECIMAL(12,2),
    Statut           VARCHAR(30) DEFAULT 'En attente',
    Reference        VARCHAR(30) NULL,
    Operateur        VARCHAR(30) NULL,
    Numero_paiement  VARCHAR(50) NULL,
    Nom_titulaire    VARCHAR(100) NULL,
    Commentaire      TEXT NULL,
    CONSTRAINT fk_paiement_reservation FOREIGN KEY (Id_reservation) REFERENCES Reservation(Id_reservation)
);

CREATE TABLE IF NOT EXISTS Facture (
    Id_facture  INT PRIMARY KEY AUTO_INCREMENT,
    CIN_client  VARCHAR(30) NOT NULL,
    Id_paiement INT NOT NULL UNIQUE,
    Reference   VARCHAR(20),
    Date        DATE,
    Montant     DECIMAL(12,2),
    CONSTRAINT fk_facture_client   FOREIGN KEY (CIN_client)  REFERENCES Client(CIN),
    CONSTRAINT fk_facture_paiement FOREIGN KEY (Id_paiement) REFERENCES Paiement(Id_paiement)
);

CREATE TABLE IF NOT EXISTS Pointage (
    Id_pointage   INT PRIMARY KEY AUTO_INCREMENT,
    CIN_employer  VARCHAR(20) NOT NULL,
    Date          DATE,
    Heure_arrivee TIME,
    Heure_depart  TIME,
    CONSTRAINT fk_pointage_employer FOREIGN KEY (CIN_employer) REFERENCES Employer(CIN)
);

CREATE TABLE IF NOT EXISTS TransactionPaiement (
    Id_transaction INT PRIMARY KEY AUTO_INCREMENT,
    CIN_client     VARCHAR(30) NOT NULL,
    Date           DATE,
    Montant        DECIMAL(12,2),
    Type           VARCHAR(50),
    CONSTRAINT fk_transaction_client FOREIGN KEY (CIN_client) REFERENCES Client(CIN)
);

CREATE TABLE IF NOT EXISTS Donner (
    Id_paiement      INT NOT NULL,
    Id_transaction   INT NOT NULL,
    Date_transaction DATE,
    PRIMARY KEY (Id_paiement, Id_transaction),
    CONSTRAINT fk_donner_paiement    FOREIGN KEY (Id_paiement)    REFERENCES Paiement(Id_paiement)              ON DELETE CASCADE,
    CONSTRAINT fk_donner_transaction FOREIGN KEY (Id_transaction) REFERENCES TransactionPaiement(Id_transaction) ON DELETE CASCADE
);

-- Rapport avec Expediteur (employer | directeur)
CREATE TABLE IF NOT EXISTS Rapport (
    Id_rapport   INT PRIMARY KEY AUTO_INCREMENT,
    CIN_employer VARCHAR(20) NOT NULL,
    Id_directeur INT NOT NULL,
    Expediteur   ENUM('employer', 'directeur') NOT NULL DEFAULT 'employer',
    Objet        VARCHAR(100) NOT NULL,
    Contenu      TEXT NOT NULL,
    Date_envoi   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Statut       ENUM('Envoyé', 'Lu') NOT NULL DEFAULT 'Envoyé',
    Date_lecture DATETIME NULL,
    CONSTRAINT fk_rapport_employer  FOREIGN KEY (CIN_employer) REFERENCES Employer(CIN),
    CONSTRAINT fk_rapport_directeur FOREIGN KEY (Id_directeur) REFERENCES Directeur(Id_directeur)
);

CREATE TABLE IF NOT EXISTS TableauDeBord (
    Id_tableau   VARCHAR(20) PRIMARY KEY,
    Id_directeur INT NOT NULL,
    Date         DATE,
    Periode      VARCHAR(50),
    CONSTRAINT fk_tableau_directeur FOREIGN KEY (Id_directeur) REFERENCES Directeur(Id_directeur)
);

CREATE TABLE IF NOT EXISTS Budget (
    Id_budget    VARCHAR(10) PRIMARY KEY,
    Id_directeur INT NOT NULL,
    Montant      DECIMAL(12,2),
    Periode      DATETIME,
    Type         VARCHAR(20),
    Statut       VARCHAR(20),
    CONSTRAINT fk_budget_directeur FOREIGN KEY (Id_directeur) REFERENCES Directeur(Id_directeur)
);

-- Données de test
INSERT INTO User (Id_user, Nom, Prenom, Email, Password, Section) VALUES
(1, 'Andrianina', 'Sophie',   'sophie12@gmail.com',        'sophie123',      'client'),
(2, 'Rasoa',      'Hery',     'hery.rasoa@gmail.com',      'hery123',        'client'),
(3, 'Rakoto',     'Jean',     'jean.rakoto@gmail.com',     'jean123',        'employer'),
(4, 'Rabe',       'Marie',    'marie34@gmail.com',         'marie123',       'employer'),
(5, 'Besandra',   'Tina',     'tinadirecteur101@gmail.com','dgresidence101', 'directeur'),
(6, 'Andriasoa',  'Laetitia', 'laetitia24@gmail.com',      'laetitia123',    'admin');

INSERT INTO Client (CIN, Id_user, Numero, Adresse) VALUES
('CIN001', 1, '034 10 467 01', 'Antananarivo'),
('CIN002', 2, '033 20 296 02', 'Fianarantsoa');

INSERT INTO Employer (CIN, Id_user, Poste, Salaire) VALUES
('EMP001', 3, 'Receptionist', 450000.00),
('EMP002', 4, 'Manager',      800000.00);

INSERT INTO Admin (Id_admin) VALUES (6);
INSERT INTO Directeur (Id_directeur) VALUES (5);

INSERT INTO Logement (Id_logement, Id_admin, Type_logement, Numero, Superficie, Capacite_max, Capacite_fille, Capacite_garcon, Statut, Prix_jour, Prix_semaine, Prix_mois) VALUES
(1, 6, 'Pensionnat',         'PENS-001', 500.00, 60, 30, 30, 'Disponible', NULL,    NULL,     650000.00),
(2, 6, 'Maison',             'M-201',     70.00,  2, NULL, NULL, 'Disponible', 20000.00, 100000.00, 250000.00),
(3, 6, 'Maison',             'M-202',     80.00,  3, NULL, NULL, 'Disponible', 25000.00, 120000.00, 300000.00),
(4, 6, 'Maison',             'M-203',     80.00,  3, NULL, NULL, 'Occupé',     30000.00, 150000.00, 350000.00),
(5, 6, 'Maison',             'M-204',    100.00,  4, NULL, NULL, 'Disponible', 40000.00, 170000.00, 450000.00),
(6, 6, 'Maison de vacances', 'MV-301',   130.00,  6, NULL, NULL, 'Disponible', 45000.00, 200000.00, 500000.00),
(7, 6, 'Maison de vacances', 'MV-302',   150.00,  8, NULL, NULL, 'Disponible', 50000.00, 300000.00, 550000.00),
(8, 6, 'Maison de vacances', 'MV-303',   200.00, 10, NULL, NULL, 'Occupé',     55000.00, 350000.00, 650000.00),
(9, 6, 'Maison de vacances', 'MV-304',   150.00,  8, NULL, NULL, 'Disponible', 48000.00, 280000.00, 525000.00);

INSERT INTO Service (Id_service, Id_admin, Nom, Heure_service, Statut, Prix) VALUES
(1, 6, 'Petit déjeuner', '07:00:00', 'Disponible',  5000.00),
(2, 6, 'Déjeuner',       '12:00:00', 'Disponible',  8000.00),
(3, 6, 'Dîner',          '19:00:00', 'Disponible',  8000.00),
(4, 6, 'Blanchisserie',  '08:00:00', 'Disponible', 10000.00),
(5, 6, 'Nettoyage',      '08:30:00', 'Disponible', 10000.00),
(6, 6, 'Piscine',        '09:00:00', 'Disponible', 15000.00),
(7, 6, 'Basket',         '08:00:00', 'Disponible',  5000.00);