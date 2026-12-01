SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS tankovania;
DROP TABLE IF EXISTS servisne_zaznamy;
DROP TABLE IF EXISTS vozidla;
DROP TABLE IF EXISTS pouzivatelia;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE pouzivatelia (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    login VARCHAR(60) NOT NULL,
    meno VARCHAR(120) NOT NULL,
    heslo_hash VARCHAR(255) NOT NULL,
    rola ENUM('USER', 'ADMIN') NOT NULL DEFAULT 'USER',
    aktivny TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uniq_pouzivatelia_login (login)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE vozidla (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    pouzivatel_id BIGINT UNSIGNED NOT NULL,
    znacka VARCHAR(80) NOT NULL,
    model VARCHAR(80) NOT NULL,
    rok_vyroby SMALLINT UNSIGNED NOT NULL,
    ecv VARCHAR(16) NOT NULL,
    vin VARCHAR(17) NULL,
    palivo VARCHAR(30) NOT NULL,
    stav_km INT UNSIGNED NOT NULL DEFAULT 0,
    stk_do DATE NULL,
    ek_do DATE NULL,
    servis_do DATE NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_vozidla_pouzivatel FOREIGN KEY (pouzivatel_id) REFERENCES pouzivatelia(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE servisne_zaznamy (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    vozidlo_id BIGINT UNSIGNED NOT NULL,
    nazov_ukonu VARCHAR(120) NOT NULL,
    popis VARCHAR(500) NULL,
    datum_servisu DATE NOT NULL,
    stav_km INT UNSIGNED NOT NULL DEFAULT 0,
    cena DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    nazov_servisu VARCHAR(150) NULL,
    PRIMARY KEY (id),
    INDEX idx_servisne_zaznamy_vozidlo (vozidlo_id),
    CONSTRAINT fk_servisne_zaznamy_vozidlo FOREIGN KEY (vozidlo_id) REFERENCES vozidla(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tankovania (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    vozidlo_id BIGINT UNSIGNED NOT NULL,
    datum_tankovania DATE NOT NULL,
    mnozstvo_l DECIMAL(8,2) NOT NULL,
    cena_za_liter DECIMAL(7,3) NOT NULL,
    stav_km INT UNSIGNED NOT NULL DEFAULT 0,
    cerpacia_stanica VARCHAR(120) NULL,
    PRIMARY KEY (id),
    INDEX idx_tankovania_vozidlo (vozidlo_id),
    CONSTRAINT fk_tankovania_vozidlo FOREIGN KEY (vozidlo_id) REFERENCES vozidla(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO pouzivatelia (id, login, meno, heslo_hash, rola, aktivny) VALUES
(1, 'admin', 'Administrátor', '$2y$12$P7tdmfz.mVLJJbDgujPIrejdJkwJ9tj0shDgUUXrUfbx07bdA.HPC', 'ADMIN', 1),
(2, 'user', 'Testovací používateľ', '$2y$12$IO03.Xvh4mOc32Bd4AfQPet4MAEHrlqPjh8YMcpfzkgrDhwa.W8sa', 'USER', 1);

INSERT INTO vozidla
(id, pouzivatel_id, znacka, model, rok_vyroby, ecv, vin, palivo, stav_km, stk_do, ek_do, servis_do)
VALUES
(1, 1, 'Skoda', 'Octavia III', 2018, 'ZA-123AB', 'TMBJG7NE8J0123456', 'Diesel', 142350, '2027-05-14', '2027-05-14', '2026-12-01'),
(2, 1, 'Volkswagen', 'Golf', 2017, 'ZA-917VP', 'WVWZZZ1KZHW123456', 'Benzin', 128320, '2027-04-18', '2027-04-18', '2027-02-20'),
(3, 1, 'Toyota', 'Yaris', 2022, 'ZA-236RN', 'VNKKJ3D370A123456', 'Hybrid', 34200, '2028-09-22', '2028-09-22', '2027-03-10');
