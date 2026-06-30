INSERT INTO role (libelle) VALUES ('Apprenant'), ('Formateur');

INSERT INTO utilisateur (role_id, email, nom, prenom, mot_de_passe) VALUES 
(2, 'alexis@gmail.com', 'Alexis', 'Clay', '251005'),
(1, 'bob@gmail.com', 'Bob', 'Martin', '100202');

INSERT INTO categorie (nom) VALUES ('Développement Web'), ('Data Science');

INSERT INTO atelier (animateur_id, categorie_id, titre, description, date_debut) VALUES 
(1, 1, 'Initiation PHP', 'Bases du PHP', '2026-09-01'),
(1, 2, 'Python ', 'Bases de Python', '2026-09-15');

INSERT INTO inscription (utilisateur_id, atelier_id) VALUES 
(2, 1);

INSERT INTO evaluation (utilisateur_id, atelier_id, note, commentaire) VALUES 
(2, 1, 5, 'Super cours');
