-- Bijwerken van de index op email: toevoegen als UNIQUE voor alle drie databases (dpd, dpd_dev, dpd_test)
ALTER TABLE `dpd`.`medewerker` ADD UNIQUE `email` (`email`) USING BTREE;
ALTER TABLE `dpd_dev`.`medewerker` ADD UNIQUE `email` (`email`) USING BTREE;
ALTER TABLE `dpd_test`.`medewerker` ADD UNIQUE `email` (`email`) USING BTREE;


-- Aanmaken van stored procedures voor het synchroniseren van medewerkers tussen databases
DROP PROCEDURE IF EXISTS usp_SyncMedewerkers_dpddev_from_dpd;

DELIMITER $$

CREATE PROCEDURE usp_SyncMedewerkers_dpddev_from_dpd()
BEGIN
    DECLARE v_bijgewerkt INT DEFAULT 0;
    DECLARE v_toegevoegd INT DEFAULT 0;
    DECLARE r_bijgewerkt INT DEFAULT 0;
    DECLARE g_bijgewerkt INT DEFAULT 0;
    DeCLARE k_bijgewerkt INT DEFAULT 0;

    -- Bij een fout: rollback en de fout doorgeven aan de aanroeper
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    -- 1. Bestaande rijen: alleen het wachtwoord bijwerken
    UPDATE dpd_dev.medewerker AS d
    INNER JOIN dpd.medewerker AS b
            ON b.email = d.email
    SET d.wachtwoord = b.wachtwoord
    WHERE NOT (d.wachtwoord <=> b.wachtwoord);   -- alleen als het echt verschilt (NULL-safe)

    SET v_bijgewerkt = ROW_COUNT();

    -- 2. Bestaande rijen: alleen de rol bijwerken
    UPDATE dpd_dev.medewerker AS d
    INNER JOIN dpd.medewerker AS b
            ON b.email = d.email
    SET d.rol = b.rol
    WHERE NOT (d.rol <=> b.rol);   -- alleen als het echt verschilt (NULL-safe)

    SET r_bijgewerkt = ROW_COUNT();

    -- 3. Bestaande rijen: alleen de grens_assistent bijwerken
    UPDATE dpd_dev.medewerker AS d
    INNER JOIN dpd.medewerker AS b
            ON b.email = d.email
    SET d.grens_assistent = b.grens_assistent
    WHERE NOT (d.grens_assistent <=> b.grens_assistent);   -- alleen als het echt verschilt (NULL-safe)

    SET g_bijgewerkt = ROW_COUNT();

    -- 4. Bestaande rijen: alleen de klas bijwerken
    UPDATE dpd_dev.medewerker AS d
    INNER JOIN dpd.medewerker AS b
            ON b.email = d.email
    SET d.klas = b.klas
    WHERE NOT (d.klas <=> b.klas);   -- alleen als het echt verschilt (NULL-safe)

    SET k_bijgewerkt = ROW_COUNT();

    -- 5. Nieuwe rijen: volledig invoegen
    INSERT INTO dpd_dev.medewerker (naam, klas, foto, email, telefoonnummer, wachtwoord, grens_assistent, rol)
    SELECT b.naam, b.klas, b.foto, b.email, b.telefoonnummer, b.wachtwoord, b.grens_assistent, b.rol
    FROM   dpd.medewerker AS b
    WHERE  NOT EXISTS (
               SELECT 1
               FROM   dpd_dev.medewerker AS d
               WHERE  d.email = b.email
           );

    SET v_toegevoegd = ROW_COUNT();

    COMMIT;

    -- Resultaat teruggeven
    SELECT v_toegevoegd AS toegevoegd,
           v_bijgewerkt AS wachtwoorden_bijgewerkt,
           r_bijgewerkt AS rollen_bijgewerkt,
           g_bijgewerkt AS grens_assistenten_bijgewerkt,
           k_bijgewerkt AS klas_bijgewerkt;
END$$

DELIMITER ;

-- Uitvoeren:
-- CALL usp_SyncMedewerkers_dpddev_from_dpd();


-- Aanmaken van stored procedures voor het synchroniseren van medewerkers tussen databases
DROP PROCEDURE IF EXISTS usp_SyncMedewerkers_dpdtest_from_dpd;

DELIMITER $$

CREATE PROCEDURE usp_SyncMedewerkers_dpdtest_from_dpd()
BEGIN
    DECLARE v_bijgewerkt INT DEFAULT 0;
    DECLARE v_toegevoegd INT DEFAULT 0;
    DECLARE r_bijgewerkt INT DEFAULT 0;
    DECLARE g_bijgewerkt INT DEFAULT 0;
    DeCLARE k_bijgewerkt INT DEFAULT 0;

    -- Bij een fout: rollback en de fout doorgeven aan de aanroeper
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    -- 1. Bestaande rijen: alleen het wachtwoord bijwerken
    UPDATE dpd_test.medewerker AS d
    INNER JOIN dpd.medewerker AS b
            ON b.email = d.email
    SET d.wachtwoord = b.wachtwoord
    WHERE NOT (d.wachtwoord <=> b.wachtwoord);   -- alleen als het echt verschilt (NULL-safe)

    SET v_bijgewerkt = ROW_COUNT();

    -- 2. Bestaande rijen: alleen de rol bijwerken
    UPDATE dpd_test.medewerker AS d
    INNER JOIN dpd.medewerker AS b
            ON b.email = d.email
    SET d.rol = b.rol
    WHERE NOT (d.rol <=> b.rol);   -- alleen als het echt verschilt (NULL-safe)

    SET r_bijgewerkt = ROW_COUNT();

    -- 3. Bestaande rijen: alleen de grens_assistent bijwerken
    UPDATE dpd_test.medewerker AS d
    INNER JOIN dpd.medewerker AS b
            ON b.email = d.email
    SET d.grens_assistent = b.grens_assistent
    WHERE NOT (d.grens_assistent <=> b.grens_assistent);   -- alleen als het echt verschilt (NULL-safe)

    SET g_bijgewerkt = ROW_COUNT();

    -- 4. Bestaande rijen: alleen de klas bijwerken
    UPDATE dpd_test.medewerker AS d
    INNER JOIN dpd.medewerker AS b
            ON b.email = d.email
    SET d.klas = b.klas
    WHERE NOT (d.klas <=> b.klas);   -- alleen als het echt verschilt (NULL-safe)

    SET k_bijgewerkt = ROW_COUNT();

    -- 5. Nieuwe rijen: volledig invoegen
    INSERT INTO dpd_test.medewerker (naam, klas, foto, email, telefoonnummer, wachtwoord, grens_assistent, rol)
    SELECT b.naam, b.klas, b.foto, b.email, b.telefoonnummer, b.wachtwoord, b.grens_assistent, b.rol
    FROM   dpd.medewerker AS b
    WHERE  NOT EXISTS (
               SELECT 1
               FROM   dpd_test.medewerker AS d
               WHERE  d.email = b.email
           );

    SET v_toegevoegd = ROW_COUNT();

    COMMIT;

    -- Resultaat teruggeven
    SELECT v_toegevoegd AS toegevoegd,
           v_bijgewerkt AS wachtwoorden_bijgewerkt,
           r_bijgewerkt AS rollen_bijgewerkt,
           g_bijgewerkt AS grens_assistenten_bijgewerkt,
           k_bijgewerkt AS klas_bijgewerkt;
END$$

DELIMITER ;

-- Uitvoeren:
-- CALL usp_SyncMedewerkers_dpdtest_from_dpd();
