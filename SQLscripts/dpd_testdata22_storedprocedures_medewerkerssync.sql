/*
  Stored procedure: usp_SyncMedewerkers_dpddev_from_dpd (MySQL / MariaDB)
  Doel : Leest rijen uit brondb.medewerkers en schrijft ze naar doeldb.medewerkers.
         - Bestaat de rij al (zelfde gebruikersnaam)? -> alleen wachtwoord updaten
         - Bestaat de rij nog niet?                   -> volledige INSERT

*/

DROP PROCEDURE IF EXISTS usp_SyncMedewerkers_dpddev_from_dpd;

DELIMITER $$

CREATE PROCEDURE usp_SyncMedewerkers_dpddev_from_dpd()
BEGIN
    DECLARE v_bijgewerkt INT DEFAULT 0;
    DECLARE v_toegevoegd INT DEFAULT 0;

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

    -- 2. Nieuwe rijen: volledig invoegen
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
           v_bijgewerkt AS wachtwoorden_bijgewerkt;
END$$

DELIMITER ;

-- Uitvoeren:
-- CALL usp_SyncMedewerkers_dpddev_from_dpd();




/*
  Stored procedure: usp_SyncMedewerkers_dpdtest_from_dpd (MySQL / MariaDB)
  Doel : Leest rijen uit brondb.medewerkers en schrijft ze naar doeldb.medewerkers.
         - Bestaat de rij al (zelfde medewerkersnaam)? -> alleen wachtwoord updaten
         - Bestaat de rij nog niet?                   -> volledige INSERT

*/

DROP PROCEDURE IF EXISTS usp_SyncMedewerkers_dpdtest_from_dpd;

DELIMITER $$

CREATE PROCEDURE usp_SyncMedewerkers_dpdtest_from_dpd()
BEGIN
    DECLARE v_bijgewerkt INT DEFAULT 0;
    DECLARE v_toegevoegd INT DEFAULT 0;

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

    -- 2. Nieuwe rijen: volledig invoegen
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
           v_bijgewerkt AS wachtwoorden_bijgewerkt;
END$$

DELIMITER ;

-- Uitvoeren:
-- CALL usp_SyncMedewerkers_dpdtest_from_dpd();
