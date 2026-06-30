# Rapport - EC03 (SkillHub)

## 1. Stack technique choisie et justification
J'ai choisi d'utiliser **PHP pur (Orienté Objet)** avec l'extension PDO pour PostgreSQL et le driver natif pour MongoDB.
**Justification :** Le projet demande une "POO minimale". L'utilisation de PHP sans framework (ex Symfony) permet cela sans avoir des fichiers inutiles comme(vendor, cache...). Cela montre la capacité à coder les accès aux données sans s'aider des ORM.

## 2. Schéma de classes 
*(Voir le fichier `conception/diagramme-classes.png`)*
**Choix de modélisation :**
J'ai utilisé une **classe abstraite** `Utilisateur` car on ne devrait pas instancier un utilisateur "vide". Les classes `Apprenant` et `Formateur` utilisent l'**héritage** depuis cette classe mère. Cela permet de mutualiser les attributs communs (nom, email, mot de passe) tout en gardant des comportements spécifiques (le formateur a une méthode pour animer, l'apprenant pour s'inscrire).

## 3. Schéma relationnel (MCD / MLD)
*(Voir l'image `conception/mcd.png` et le code dans `data/schema.sql`)*
**Contraintes posées et types :**
- J'ai modélisé 6 tables (Utilisateur, Role, Atelier, Categorie, Inscription, Evaluation)
- Les contraintes de clés étrangères (`REFERENCES`) assurent l'intégrité (impossible d'évaluer un atelier qui n'existe pas).
- Les tables associatives "Inscription" et "Evaluation" possèdent des clés primaires composées de leurs clés étrangères respectives.
- L'email dans Utilisateur a une contrainte `UNIQUE`.

## 4. Modélisation NoSQL (Collection `connection_logs`)
*(Voir la structure JSON dans `data/mongo-sample.json`)*
J'ai choisi MongoDB (NoSQL) pour stocker les logs de connexion. L'index `{ "user_id": 1, "timestamp": -1 }` y est appliqué.
**Pourquoi NoSQL plutôt que SQL ici ?**
- **Le volume de données :** Il y a énormément de logs générés en continu. Le NoSQL encaisse plein d'écritures rapides sans ralentir le reste du site.
- **La flexibilité :** En SQL, la structure de la table est bloquée. En NoSQL, si on veut ajouter la ville de l'utilisateur demain, on a juste à rajouter le champ dans le JSON car le schéma est flexible (Schemaless).
- **Faible criticité :** La perte rarissime d'un log n'est pas grave. On n'a donc pas besoin de toute la lourdeur transactionnelle d'une base SQL (propriétés ACID) qui serait inutile ici.

## 5. Sécurité
Voici les décisions prises dans le code (`src/`) :
- **Requêtes paramétrées :** Toutes les requêtes utilisent PDO avec des paramètres préparés (`:email`, `:nom`) pour empêcher les injections SQL. Aucune variable n'est concaténée directement.
- **Gestion des secrets :** Les identifiants de la base de données ne sont pas dans le code. Ils sont chargés via un `.env` (le `.env.dist` est fourni comme modèle vide).
- **Validation :** Le constructeur de l'objet `User` valide les données d'entrée avant l'insertion (ex: vérification stricte du format de l'email via `filter_var`).

## 6. Instructions d'exécution
1. Lancez les bases de données : `docker compose up -d`
2. Connectez-vous à la base PostgreSQL (via pgAdmin sur `localhost:5050` ou en ligne de commande) et exécutez les deux scripts SQL : `data/schema.sql` puis `data/seed.sql` pour injecter des données de test.
3. Lancez le script de démo PHP dans votre terminal à la racine : `php src/demo.php`

## 7. Limites connues et pistes d'amélioration
- **Limites :** Le script de démo `demo.php` insère un utilisateur avec un email fixe. Si on relance le script plusieurs fois de suite sans vider la base, Postgres renverra une erreur à cause de la contrainte `UNIQUE` de la colonne email.
- **Améliorations :** 
  - Mettre en place le hashage sécurisé (`password_hash`) des mots de passe.
  - Transformer le `demo.php` en un petit routeur basique pour pouvoir appeler ces méthodes depuis des URLs comme une vraie API REST.