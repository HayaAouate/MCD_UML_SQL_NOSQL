CREATE TABLE role (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE utilisateur (
    id SERIAL PRIMARY KEY,
    role_id INT NOT NULL REFERENCES role(id),
    email VARCHAR(255) NOT NULL UNIQUE,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL
);

CREATE TABLE categorie (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE atelier (
    id SERIAL PRIMARY KEY,
    animateur_id INT NOT NULL REFERENCES utilisateur(id),
    categorie_id INT NOT NULL REFERENCES categorie(id),
    titre VARCHAR(150) NOT NULL,
    description TEXT,
    date_debut DATE NOT NULL
);

CREATE TABLE inscription (
    utilisateur_id INT NOT NULL REFERENCES utilisateur(id),
    atelier_id INT NOT NULL REFERENCES atelier(id),
    PRIMARY KEY (utilisateur_id, atelier_id)
);

CREATE TABLE evaluation (
    utilisateur_id INT NOT NULL REFERENCES utilisateur(id),
    atelier_id INT NOT NULL REFERENCES atelier(id),
    note INT NOT NULL CHECK (note >= 0 AND note <= 5),
    commentaire TEXT,
    PRIMARY KEY (utilisateur_id, atelier_id)
);
