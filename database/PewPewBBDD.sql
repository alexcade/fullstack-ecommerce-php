-- ============================================================================
-- PewPew - Sustainable Airsoft Tactical Shop (TDIW)
-- Script de creació de taules i dades inicials per a PostgreSQL (tdiw-i5)
-- ============================================================================

DROP TABLE IF EXISTS linia_comanda CASCADE;
DROP TABLE IF EXISTS comanda CASCADE;
DROP TABLE IF EXISTS producte CASCADE;
DROP TABLE IF EXISTS categoria CASCADE;
DROP TABLE IF EXISTS usuari CASCADE;

CREATE TABLE categoria (
    id          SERIAL PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    descripcio  TEXT,
    imatge      VARCHAR(255)
);

CREATE TABLE producte (
    id            SERIAL PRIMARY KEY,
    nom           VARCHAR(150) NOT NULL,
    descripcio    TEXT,
    preu          NUMERIC(10, 2) NOT NULL,
    imatge        VARCHAR(255),
    actiu         BOOLEAN DEFAULT TRUE,
    categoria_id  INT NOT NULL,
    CONSTRAINT FK_categoria_TO_producte
        FOREIGN KEY (categoria_id)
        REFERENCES categoria (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Nota Sessió 3 (4.3): El camp password té longitud >= 100 chars per a password_hash()
CREATE TABLE usuari (
    id           SERIAL PRIMARY KEY,
    nom          VARCHAR(100) NOT NULL,
    email        VARCHAR(150) NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    adreca       VARCHAR(30)  NOT NULL,
    poblacio     VARCHAR(30)  NOT NULL,
    codi_postal  VARCHAR(5)   NOT NULL,
    imatge       VARCHAR(255) DEFAULT NULL
);

CREATE TABLE comanda (
    id         SERIAL PRIMARY KEY,
    data       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    import_total NUMERIC(10, 2) DEFAULT 0.00,
    usuari_id  INT NOT NULL,
    CONSTRAINT FK_usuari_TO_comanda
        FOREIGN KEY (usuari_id)
        REFERENCES usuari (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE linia_comanda (
    id            SERIAL PRIMARY KEY,
    nom_producte  VARCHAR(150) NOT NULL,
    quantitat     INT NOT NULL,
    preu_unitari  NUMERIC(10, 2) NOT NULL,
    preu_total    NUMERIC(10, 2) NOT NULL,
    comanda_id    INT NOT NULL,
    producte_id   INT NOT NULL,
    CONSTRAINT FK_comanda_TO_linia_comanda
        FOREIGN KEY (comanda_id)
        REFERENCES comanda (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT FK_producte_TO_linia_comanda
        FOREIGN KEY (producte_id)
        REFERENCES producte (id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

-- ============================================================================
-- Dades inicials de Categories (Sessió 2 - 4.2 i 4.3)
-- ============================================================================
INSERT INTO categoria (nom, descripcio, imatge) VALUES
('BBs 100% Biodegradables', 'Municions d''alta precisió certificades biodegradables en contacte amb el sòl i la humitat.', 'img/bbs-portada.jpg'),
('Peces Tàctiques 3D Reciclades', 'Culates, grips i silenciadors fabricats mitjançant impressió 3D amb filament PLA 100% reciclat.', 'img/3dprinter.jpg'),
('Equipament i Manteniment Eco', 'Lubricants vegetals biodegradables i bosses tàctiques de cotó orgànic d''alta resistència.', 'img/backpack.jpg');

-- ============================================================================
-- Dades inicials de Productes (Sessió 2 - 4.2 i Sessió 3 - 4.1 / 4.2)
-- ============================================================================
INSERT INTO producte (nom, descripcio, preu, imatge, actiu, categoria_id) VALUES
-- Categoria 1: BBs 100% Biodegradables
('BBs Bio PLA 0.25g (Bossa Paper 1kg)', 'Boles biodegradables de 0.25g d''alta esfericitat (5.95mm ±0.01mm) fabricades amb biopolímers vegetals PLA. Envasades en bossa de paper kraft reciclable.', 14.95, 'img/bbs-portada.jpg', TRUE, 1),
('BBs Bio Sniper 0.32g Alta Precisió', 'Munició pesada 100% biodegradable per a tiradors selectes (DMR) i franctiradors. Certificació europea de compostabilitat TUV Austria.', 18.50, 'img/bbs-portada.jpg', TRUE, 1),
('BBs Bio Traçadores Verdes 0.28g', 'Boles biodegradables luminescents amb pigment mineral ecològic no tòxic per a partides nocturnes i CQB.', 19.90, 'img/bbs-portada.jpg', TRUE, 1),

-- Categoria 2: Peces Tàctiques 3D Reciclades
('Silenciador Modular 3D rPLA (14mm CCW)', 'Supressor tàctic modular imprès al laboratori PewPew amb filament PLA reciclat d''alt impacte i espuma acústica vegetal. Rosca universal 14mm CCW.', 24.95, 'img/silenciador.jpg', TRUE, 2),
('Grip Angulat M-LOK Eco- Carbon', 'Empunyadura davantera ergonòmica per a guardamans M-LOK, impresa en 3D amb PETG reciclat d''ampolles recuperades i fibra natural.', 16.50, 'img/grip.jpg', TRUE, 2),
('Culata Minimalista Ultralleugera rPLA', 'Culata tàctica esqueleto per a tub M4/AR15, dissenyada per reduir el pes de la rèplica un 40% amb plàstic post-consum 100% reciclat.', 32.00, 'img/culata.jpg', TRUE, 2),

-- Categoria 3: Equipament i Manteniment Eco
('Motxilla Tàctica Molle Cotó Orgànic 25L', 'Motxilla d''assalt de 25 litres confeccionada amb lona de cotó orgànic certificat GOTS i corretges reciclades d''alta tenacitat.', 45.00, 'img/backpack.jpg', TRUE, 3),
('Oli Lubricant Bio-Silicona per a GBB (100ml)', 'Lubricant d''origen vegetal 100% biodegradable per a juntes tòriques i rèpliques de gas (GBB). No contamina el sòl ni degrada la goma.', 9.95, 'img/backpack.jpg', TRUE, 3),
('Tico-Tico Carregador Ràpid Reciclat (150 BBs)', 'Speedloader d''alta resistència fabricat amb polipropilè reciclat i molla d''acer inoxidable reutilitzable.', 8.50, 'img/backpack.jpg', TRUE, 3);
