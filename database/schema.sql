-- Pechverhelping · databankschema (uit het projectplan, 30 okt 2026)
-- Plak dit in phpMyAdmin (tab SQL) of DBeaver.

CREATE DATABASE IF NOT EXISTS pechverhelping CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pechverhelping;

CREATE TABLE gebruikers (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    rol           ENUM('klant','depanneur','admin') NOT NULL,
    voornaam      VARCHAR(50) NOT NULL,
    achternaam    VARCHAR(50) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    telefoon      VARCHAR(20) NULL,
    wachtwoord    VARCHAR(255) NOT NULL,
    actief        BOOLEAN      NOT NULL DEFAULT TRUE,
    aangemaakt_op DATETIME     DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE voertuigen (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    gebruiker_id INT          NOT NULL,
    nummerplaat   VARCHAR(15) NOT NULL UNIQUE,
    merk          VARCHAR(50) NULL,
    model         VARCHAR(50) NULL,
    kleur         VARCHAR(30) NULL,
    aangemaakt_op DATETIME    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (gebruiker_id) REFERENCES gebruikers(id)
);

CREATE TABLE lidmaatschappen (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    voertuig_id    INT          NOT NULL,
    startdatum     DATE         NOT NULL,
    einddatum      DATE         NOT NULL,
    betaaltermijn DATE          NOT NULL,
    prijs_excl_btw DECIMAL(8,2) NOT NULL DEFAULT 200.00,
    btw_percentage DECIMAL(4,2) NOT NULL DEFAULT 21.00,
    status         ENUM('onbetaald','actief','verlopen','geannuleerd') NOT NULL DEFAULT 'onbetaald',
    geannuleerd_op DATETIME     NULL,
    aangemaakt_op DATETIME      DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (voertuig_id) REFERENCES voertuigen(id)
);

CREATE TABLE panne_categorieen (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    naam VARCHAR(50) NOT NULL
);

CREATE TABLE oproepen (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    voertuig_id      INT           NOT NULL,
    lidmaatschap_id INT            NULL,
    depanneur_id     INT           NULL,
    categorie_id     INT           NULL,
    adres            VARCHAR(255) NOT NULL,
    latitude         DECIMAL(10,8) NULL,
    longitude        DECIMAL(11,8) NULL,
    omschrijving     TEXT          NULL,
    contact_telefoon VARCHAR(20)   NULL,
    status           ENUM('open','onderweg','gesloten','geannuleerd') NOT NULL DEFAULT 'open',
    is_extra_oproep BOOLEAN        NOT NULL DEFAULT FALSE,
    kost_bedrijf     DECIMAL(8,2) NOT NULL DEFAULT 100.00,
    verslag          TEXT          NULL,
    aangemaakt_op    DATETIME      DEFAULT CURRENT_TIMESTAMP,
    toegewezen_op    DATETIME      NULL,
    afgesloten_op    DATETIME      NULL,
    FOREIGN KEY (voertuig_id)     REFERENCES voertuigen(id),
    FOREIGN KEY (lidmaatschap_id) REFERENCES lidmaatschappen(id),
    FOREIGN KEY (depanneur_id)    REFERENCES gebruikers(id),
    FOREIGN KEY (categorie_id)    REFERENCES panne_categorieen(id)
);

CREATE TABLE betalingen (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    type            ENUM('lidmaatschap','extra_oproep') NOT NULL,
    lidmaatschap_id INT          NULL,
    oproep_id       INT          NULL,
    bedrag          DECIMAL(8,2) NOT NULL,
    btw_percentage DECIMAL(4,2) NOT NULL DEFAULT 21.00,
    methode         ENUM('online','ter_plaatse') NOT NULL,
    status          ENUM('open','betaald') NOT NULL DEFAULT 'open',
    aangemaakt_op   DATETIME     DEFAULT CURRENT_TIMESTAMP,
    betaald_op      DATETIME     NULL,
    FOREIGN KEY (lidmaatschap_id) REFERENCES lidmaatschappen(id),
    FOREIGN KEY (oproep_id)       REFERENCES oproepen(id)
);

CREATE TABLE instellingen (
    sleutel VARCHAR(50) PRIMARY KEY,
    waarde VARCHAR(100) NOT NULL
);

INSERT INTO instellingen (sleutel, waarde) VALUES
    ('prijs_lidmaatschap', '200.00'), ('prijs_extra_oproep', '80.00'),
    ('kost_per_oproep', '100.00'), ('max_oproepen', '3'), ('btw_percentage', '21.00');

INSERT INTO panne_categorieen (naam) VALUES
    ('Platte band'), ('Batterij'), ('Motorpech'),
    ('Sleutels binnen'), ('Brandstof op'), ('Andere');
