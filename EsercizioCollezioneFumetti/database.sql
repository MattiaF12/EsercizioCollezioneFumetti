-- Creazione database
CREATE DATABASE IF NOT EXISTS fumetti_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fumetti_db;

-- Tabella utenti
CREATE TABLE IF NOT EXISTS utenti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    data_registrazione DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabella fumetti
CREATE TABLE IF NOT EXISTS fumetti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utente_id INT NOT NULL,
    titolo VARCHAR(150) NOT NULL,
    autore VARCHAR(100) NOT NULL,
    numero INT NOT NULL,
    anno YEAR NOT NULL,
    data_inserimento DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utente_id) REFERENCES utenti(id) ON DELETE CASCADE
);
