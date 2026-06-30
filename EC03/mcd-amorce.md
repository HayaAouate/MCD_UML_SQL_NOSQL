# EC03 — MCD partiel (amorce)

Ce MCD est volontairement minimal. Il vous sert de **point de départ** : à vous de le compléter pour qu'il couvre l'ensemble du contexte SkillHub (apprenants, formateurs, ateliers, inscriptions, catégories…).

Vous pouvez le modifier librement : ajouter des entités, des associations, ajuster les cardinalités, enrichir les attributs.

## MCD fourni

Voir le fichier `mcd-amorce.puml` (source PlantUML) et son rendu `mcd-amorce.png` ci-dessous.

![MCD partiel — amorce](mcd-amorce.png)

## Ce qui est posé

- Deux entités amorcées : `UTILISATEUR` et `ATELIER`.
- Une cardinalité entre les deux (un utilisateur peut animer 0..N ateliers ; un atelier est animé par exactement 1 utilisateur).
- Quelques attributs très basiques, à compléter.

## Ce que vous devez ajouter (au minimum)

- Une manière de modéliser **l'inscription** d'un apprenant à un atelier.
- Une manière de distinguer un **apprenant** d'un **formateur** (attribut, sous-type, héritage… votre choix, à justifier).
- Au moins **une entité supplémentaire** pertinente (catégorie d'atelier, session, lieu, etc.).
- Les **attributs manquants** sur chaque entité (mot de passe haché, date de création, etc.).
- Les **cardinalités** sur toutes les associations que vous ajoutez.

Rappel : votre MLD doit comporter **au moins 5 tables**.
