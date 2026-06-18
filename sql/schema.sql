CREATE DATABASE IF NOT EXISTS contacts_api
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE contacts_api;

-- Création de la table
CREATE TABLE IF NOT EXISTS contacts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name  VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    company VARCHAR(150) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uk_contacts_email (email),
    
    -- Index pour rechercher par nom de famille
    INDEX idx_contacts_last_name (last_name),
    
    -- Index pour tri par date d'insertion
    -- Utilisé sur GET /contacts (liste paginée)
    INDEX idx_contacts_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;