-- Fréquences Plus | BTS SIO SLAM | Installation PostgreSQL (UTF-8)
-- Ouvrir une connexion à la base cible, choisir un schéma vide et exécuter
-- le fichier entier. Le rôle connecté doit pouvoir y créer des tables.
-- Les noms sont relatifs au schéma actif (public par défaut).
-- Toute collision de nom interrompt l'installation et annule la transaction.
-- Pour ouvrir une session web, créer ensuite un compte depuis le projet :
-- php artisan compte:creer mathis@example.test

BEGIN;

CREATE TABLE demandes (
    id         bigserial PRIMARY KEY,
    nom_client varchar(255) NOT NULL,
    date_demande date NOT NULL
);

CREATE TABLE competences (
    id      bigserial PRIMARY KEY,
    code    varchar(255) NOT NULL UNIQUE,
    libelle varchar(255) NOT NULL
);

CREATE TABLE prestations (
    id         bigserial PRIMARY KEY,
    demande_id bigint NOT NULL REFERENCES demandes(id) ON DELETE CASCADE,
    libelle    varchar(255) NOT NULL,
    prix       numeric(9,2) NOT NULL
);

CREATE TABLE competence_prestation (
    competence_id bigint NOT NULL REFERENCES competences(id),
    prestation_id bigint NOT NULL REFERENCES prestations(id) ON DELETE CASCADE,
    PRIMARY KEY (competence_id, prestation_id)
);

CREATE TABLE users (
    id             bigserial PRIMARY KEY,
    email          varchar(255) NOT NULL UNIQUE,
    password       varchar(255) NOT NULL,
    remember_token varchar(100),
    created_at     timestamp(0) without time zone,
    updated_at     timestamp(0) without time zone
);

-- Laravel consulte cet historique lors de « php artisan migrate ».
CREATE TABLE migrations (
    id        serial PRIMARY KEY,
    migration varchar(255) NOT NULL,
    batch     integer NOT NULL
);

INSERT INTO migrations (migration, batch) VALUES
    ('2026_01_01_000001_create_intervention_tables', 1),
    ('2026_01_01_000002_create_users_table', 1);

INSERT INTO competences (code, libelle) VALUES
    ('RES-N1', 'Réseau'),
    ('SYS-N1', 'Système'),
    ('SEC-N2', 'Sécurité avancée');

INSERT INTO demandes (nom_client, date_demande) VALUES
    ('Garage Lefèvre',  DATE '2026-11-28'),
    ('Cabinet Roussel', DATE '2026-11-14'),
    ('Atelier Martin',  DATE '2026-11-20');

INSERT INTO prestations (demande_id, libelle, prix)
SELECT d.id, exemple.libelle, exemple.prix
FROM (VALUES
    ('Garage Lefèvre',  'Installer le commutateur', 85.00),
    ('Garage Lefèvre',  'Configurer le serveur',   120.00),
    ('Cabinet Roussel', 'Raccorder les postes',     75.00),
    ('Atelier Martin',  'Installer le système',     95.00)
) AS exemple(client, libelle, prix)
JOIN demandes AS d ON d.nom_client = exemple.client;

INSERT INTO competence_prestation (competence_id, prestation_id)
SELECT c.id, p.id
FROM (VALUES
    ('Installer le commutateur', 'RES-N1'),
    ('Configurer le serveur',    'RES-N1'),
    ('Configurer le serveur',    'SYS-N1'),
    ('Raccorder les postes',     'RES-N1'),
    ('Installer le système',     'SYS-N1')
) AS exemple(prestation, code)
JOIN prestations AS p ON p.libelle = exemple.prestation
JOIN competences AS c ON c.code = exemple.code;

COMMIT;

-- Vérification : Garage Lefèvre, puis Cabinet Roussel.
SELECT d.id, d.nom_client, d.date_demande
FROM demandes AS d
WHERE EXISTS (
    SELECT 1
    FROM prestations AS p
    JOIN competence_prestation AS cp ON cp.prestation_id = p.id
    JOIN competences AS c ON c.id = cp.competence_id
    WHERE p.demande_id = d.id AND c.code = 'RES-N1'
)
ORDER BY d.date_demande DESC, d.id DESC;
