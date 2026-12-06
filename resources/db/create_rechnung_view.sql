CREATE VIEW `rechnung_view` AS

SELECT
    r.rp_id                AS r_id,
    r.rp_nummer            AS r_nummer,
    1                      AS r_typid,
    _utf8'Pflegerechnung'  AS r_typ,
    r.rp_nettobetrag       AS r_nettobetrag,
    r.rp_bruttobetrag      AS r_bruttobetrag,
    r.g_id                 AS g_id,
    g.g_kirche             AS g_kirche,
    ad.ad_ort              AS ad_ort,
    r.rp_datum             AS r_datum,
    r.rp_eingangsdatum     AS r_eingangsdatum,
    r.rp_eingangsbetrag    AS r_eingangsbetrag,
    r.rp_eingangsanmerkung AS r_eingangsanmerkung
FROM rechnung_pflege r
JOIN gemeinde g ON r.g_id = g.g_id
JOIN adresse ad ON g.g_kirche_aid = ad.ad_id

UNION

SELECT
    r.rs_id                AS r_id,
    r.rs_nummer            AS r_nummer,
    2                      AS r_typid,
    _utf8'Stundenrechnung' AS r_typ,
    r.rs_nettobetrag       AS r_nettobetrag,
    r.rs_bruttobetrag      AS r_bruttobetrag,
    r.g_id                 AS g_id,
    g.g_kirche             AS g_kirche,
    ad.ad_ort              AS ad_ort,
    r.rs_datum             AS r_datum,
    r.rs_eingangsdatum     AS r_eingangsdatum,
    r.rs_eingangsbetrag    AS r_eingangsbetrag,
    r.rs_eingangsanmerkung AS r_eingangsanmerkung
FROM rechnung_stunde r
JOIN gemeinde g
    ON r.g_id = g.g_id
JOIN adresse ad ON g.g_kirche_aid = ad.ad_id

UNION

SELECT
    r.ra_id                 AS r_id,
    r.ra_nummer             AS r_nummer,
    3                       AS r_typid,
    _utf8'Abschlagsrechnung' AS r_typ,
    r.ra_nettobetrag        AS r_nettobetrag,
    r.ra_bruttobetrag       AS r_bruttobetrag,
    r.g_id                  AS g_id,
    g.g_kirche              AS g_kirche,
    ad.ad_ort              AS ad_ort,
    r.ra_datum              AS r_datum,
    r.ra_eingangsdatum      AS r_eingangsdatum,
    r.ra_eingangsbetrag     AS r_eingangsbetrag,
    r.ra_eingangsanmerkung  AS r_eingangsanmerkung
FROM rechnung_abschlag r
JOIN gemeinde g
    ON r.g_id = g.g_id
JOIN adresse ad ON g.g_kirche_aid = ad.ad_id
UNION

SELECT
    r.re_id                AS r_id,
    r.re_nummer            AS r_nummer,
    4                      AS r_typid,
    _utf8'Endrechnung'     AS r_typ,
    r.re_gesamtnetto       AS r_nettobetrag,
    r.re_bruttobetrag      AS r_bruttobetrag,
    r.g_id                 AS g_id,
    g.g_kirche             AS g_kirche,
    ad.ad_ort              AS ad_ort,
    r.re_datum             AS r_datum,
    r.re_eingangsdatum     AS r_eingangsdatum,
    r.re_eingangsbetrag    AS r_eingangsbetrag,
    r.re_eingangsanmerkung AS r_eingangsanmerkung
FROM rechnung_end r
JOIN gemeinde g
    ON r.g_id = g.g_id
JOIN adresse ad ON g.g_kirche_aid = ad.ad_id;