INSERT INTO servisne_zaznamy
    (vozidlo_id, nazov_ukonu, popis, datum_servisu, stav_km, cena, nazov_servisu)
SELECT id, 'Výmena oleja', 'Olej a olejový filter', CURRENT_DATE - INTERVAL 15 DAY, stav_km, 89.90, 'Ukážkový autoservis'
FROM vozidla WHERE ecv = 'ZA-123AB';

INSERT INTO tankovania
    (vozidlo_id, datum_tankovania, mnozstvo_l, cena_za_liter, stav_km, cerpacia_stanica)
SELECT id, CURRENT_DATE - INTERVAL 5 DAY, 40.50, 1.569, stav_km, 'Ukážková čerpacia stanica'
FROM vozidla WHERE ecv = 'ZA-123AB';
