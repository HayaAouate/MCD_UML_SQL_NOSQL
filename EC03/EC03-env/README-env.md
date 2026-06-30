# EC03 — Environnement Docker

Cet environnement vous fournit deux bases prêtes à l'emploi : **PostgreSQL 16** et **MongoDB 7**. Vous n'avez rien à installer en dehors de Docker.

## Prérequis

- **Docker Desktop** (Mac / Windows) ou **Docker Engine + Compose v2** (Linux).
- Vérifier l'installation : `docker --version` et `docker compose version`.

## Lancement (3 commandes)

```bash
cp .env.dist .env
docker compose up -d
docker compose ps
```

Les deux services doivent apparaître en `running (healthy)` au bout de quelques secondes. Si l'un reste en `starting` longtemps, attendez : la première initialisation de MongoDB peut prendre une minute.

## Connexion depuis votre code

Valeurs par défaut (modifiables dans `.env`) :

| Base | Host | Port | User | Password | Database |
|---|---|---|---|---|---|
| PostgreSQL | `localhost` | `5432` | `skillhub` | `skillhub` | `skillhub` |
| MongoDB | `localhost` | `27017` | `skillhub` | `skillhub` | `skillhub` |

Chaînes de connexion typiques :

- **Postgres** : `postgres://skillhub:skillhub@localhost:5432/skillhub`
- **Mongo** : `mongodb://skillhub:skillhub@localhost:27017/skillhub?authSource=admin`

## Vérifier la connexion manuellement

PostgreSQL :

```bash
docker compose exec postgres psql -U skillhub -d skillhub -c '\dt'
```

MongoDB :

```bash
docker compose exec mongo mongosh -u skillhub -p skillhub --authenticationDatabase admin --eval 'db.runCommand({ ping: 1 })'
```

## Charger votre schéma SQL

Une fois `schema.sql` rédigé, vous pouvez le charger en une commande :

```bash
docker compose exec -T postgres psql -U skillhub -d skillhub < schema.sql
```

## Arrêter / réinitialiser

```bash
docker compose down       # arrête les services, garde les données
docker compose down -v    # arrête ET supprime les volumes (reset complet)
```

## En cas de problème

- **Port déjà utilisé** : modifiez `POSTGRES_PORT` ou `MONGO_PORT` dans `.env` (par exemple `5433` au lieu de `5432`) puis relancez `docker compose up -d`.
- **Docker ne répond pas** : vérifiez que Docker Desktop est lancé (Mac/Windows) ou que le démon Docker tourne (Linux : `sudo systemctl status docker`).
- **Healthcheck Mongo qui échoue** : laissez tourner 30 à 60 secondes après le premier `docker compose up`. L'initialisation des credentials prend du temps au premier lancement.
