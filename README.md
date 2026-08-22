# Gestion des attestations

Application full-stack de gestion des attestations pour un établissement gérant
plusieurs profils : étudiants, enseignants et stagiaires.

## Objectif

Centraliser la création, le suivi et la génération des attestations pour ces trois
profils, avec authentification, plutôt que de gérer ce processus manuellement.

## Fonctionnalités

Uniquement les fonctionnalités effectivement présentes dans le code :

- Authentification (connexion / inscription)
- Gestion des étudiants (`Etudiant`) : liste, fiche détail
- Gestion des enseignants (`Enseignant`) : liste, fiche détail
- Gestion des stagiaires (`Stagiaire`) : liste, fiche détail
- Génération d'attestations au format PDF (`barryvdh/laravel-dompdf`)
- Tableau de bord (`DashboardPage`)
- Environnement entièrement containerisé (Docker Compose)
- Pipeline d'intégration continue (tests + build de l'image à chaque push)

## Architecture

```
frontend-react/   SPA React (Vite) — consomme l'API via Axios
backend-laravel/  API Laravel — authentification, logique métier, génération PDF
docker/           Configuration Nginx (reverse proxy) + certificat TLS de dev
docker-compose.yml Orchestration des 3 services : laravel, nginx, db (MySQL)
```

Le frontend est servi par Nginx (build statique), qui reverse-proxy les requêtes
`/api` vers le service Laravel. Laravel communique avec une base MySQL dédiée.

## Stack

**Frontend** — React 18, Vite, Chakra UI, React Router, Axios
**Backend** — Laravel 12, PHP 8.2, Laravel Sanctum + `tymon/jwt-auth`, `laravel/dompdf`
**Infrastructure** — Docker, Docker Compose, MySQL 8, Nginx
**CI** — GitHub Actions

## Installation locale (sans Docker)

```bash
# Backend
cd backend-laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

# Frontend (dans un autre terminal)
cd frontend-react
npm install
npm run dev
```

Frontend : http://localhost:5173 — Backend : http://127.0.0.1:8000

## Installation avec Docker Compose

```bash
cp .env.example .env
# Éditez .env : générez APP_KEY (voir ci-dessous) et choisissez un DB_PASSWORD
docker compose up --build
```

Génération d'`APP_KEY` avant de lancer Docker :

```bash
cd backend-laravel && php artisan key:generate --show
```

Copiez la valeur affichée dans `.env` (racine du projet) à la clé `APP_KEY`.

Une fois démarré : frontend + API via Nginx sur http://localhost:3000.

## Variables d'environnement

Le fichier `.env.example` (racine) documente les variables lues par
`docker-compose.yml` — `APP_NAME`, `APP_KEY`, `DB_DATABASE`, `DB_USERNAME`,
`DB_PASSWORD`. Aucune valeur réelle n'y figure : `docker-compose.yml` refuse de
démarrer tant qu'`APP_KEY` et `DB_PASSWORD` n'ont pas été définis dans un `.env`
local (non versionné). Le backend Laravel a son propre `backend-laravel/.env.example`
pour un usage hors Docker.

## Docker

Trois services : `laravel` (API), `nginx` (reverse proxy + sert le build React),
`db` (MySQL 8). Le service `nginx` écoute en HTTP sur le port 3000 (mappé vers le
port 80 du conteneur) ; il n'y a pas de TLS configuré à ce stade (voir section
Sécurité pour le dossier `docker/ssl/`).

## CI/CD

Le workflow GitHub Actions (`.github/workflows/ci-cd.yml`) s'exécute à chaque push
et pull request sur `main` : installation des dépendances PHP, exécution des tests
(`php artisan test`), puis build de l'image Docker du backend. Une étape tente
ensuite de publier cette image (`docker/build-push-action`) — **cette étape ne
dispose pas d'authentification vers un registre** (pas de `docker/login-action`
configuré) ; elle échouera donc telle quelle sans ajout de secrets de connexion à un
registre. À corriger si la publication d'image devient nécessaire.

## Sécurité

- Les fichiers `.env` (backend, frontend, et désormais racine pour Docker Compose)
  sont exclus de Git — aucun secret réel n'est versionné.
- `docker-compose.yml` ne contient plus de valeurs en clair : `APP_KEY` et
  `DB_PASSWORD` sont désormais lus depuis un `.env` local, avec une erreur explicite
  au démarrage si l'une de ces variables n'est pas définie (`${VAR:?message}`).
- Le dossier `docker/ssl/` contenait auparavant un certificat TLS de développement
  auto-signé (`nginx.key` / `nginx.crt`) versionné dans Git. Ce certificat n'était
  **pas chargé par la configuration Nginx actuelle** (aucune directive `ssl_*` dans
  `docker/nginx.conf`) — un fichier mort, sans usage réel, mais qui n'aurait jamais
  dû être commité. Il a été retiré du suivi Git et remplacé par un script
  reproductible : `docker/ssl/generate-dev-cert.sh`, qui génère un certificat de
  développement local à la demande (non versionné, voir `.gitignore`).
- ⚠️ **Historique Git** : la clé privée et le mot de passe de base de données
  précédemment commités restent visibles dans l'historique du dépôt tant qu'il n'a
  pas été purgé (`git filter-repo` / BFG). Cette purge n'a pas été effectuée
  automatiquement — voir les recommandations de gouvernance du dépôt pour la marche
  à suivre.

## Statut du projet

Projet technique personnel, démontrant une architecture full-stack complète
(frontend découplé, API authentifiée, génération de documents, containerisation,
intégration continue). Il ne s'agit pas d'une application déployée en production
pour une organisation cliente.
