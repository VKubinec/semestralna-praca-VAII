CREATE TABLE IF NOT EXISTS pouzivatelia (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    login VARCHAR(60) NOT NULL,
    meno VARCHAR(120) NOT NULL,
    heslo_hash VARCHAR(255) NOT NULL,
    rola ENUM('USER', 'ADMIN') NOT NULL DEFAULT 'USER',
    aktivny TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uniq_pouzivatelia_login (login)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO pouzivatelia (id, login, meno, heslo_hash, rola, aktivny) VALUES
(1, 'admin', 'Administrator', '$2y$12$P7tdmfz.mVLJJbDgujPIrejdJkwJ9tj0shDgUUXrUfbx07bdA.HPC', 'ADMIN', 1),
(2, 'user', 'Testovací používateľ', '$2y$12$IO03.Xvh4mOc32Bd4AfQPet4MAEHrlqPjh8YMcpfzkgrDhwa.W8sa', 'USER', 1);

ALTER TABLE vozidla ADD COLUMN IF NOT EXISTS pouzivatel_id BIGINT UNSIGNED NULL;
UPDATE vozidla SET pouzivatel_id = (SELECT id FROM pouzivatelia WHERE login = 'admin') WHERE pouzivatel_id IS NULL;
ALTER TABLE vozidla MODIFY COLUMN pouzivatel_id BIGINT UNSIGNED NOT NULL;

SET @has_fk = (SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS
               WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'vozidla'
                 AND CONSTRAINT_NAME = 'fk_vozidla_pouzivatel');
SET @fk_sql = IF(@has_fk = 0,
    'ALTER TABLE vozidla ADD CONSTRAINT fk_vozidla_pouzivatel FOREIGN KEY (pouzivatel_id) REFERENCES pouzivatelia(id) ON DELETE RESTRICT',
    'SELECT 1');
PREPARE fk_statement FROM @fk_sql;
EXECUTE fk_statement;
DEALLOCATE PREPARE fk_statement;
