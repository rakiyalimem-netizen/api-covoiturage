# api-covoiturage

## Description

`api-covoiturage` est une API REST développée avec Laravel 13 et Laravel Sanctum pour gérer des annonces de covoiturage interurbain en Tunisie. Elle permet de consulter publiquement les trajets, les villes de départ et les options disponibles, de filtrer les trajets par ville de départ ou par option, et de publier, modifier ou supprimer ses propres trajets après authentification par jeton Bearer.

**Environnement technique :**
- Laravel 13
- PHP 8.5
- SQLite
- Laravel Sanctum (authentification par jeton)
- Pest (tests automatisés)

## Les quatre rôles

Le modèle de données repose sur quatre entités complémentaires :

| Rôle | Modèle | Relation principale | Description |
|---|---|---|---|
| **Propriétaire** | `User` | `hasMany(Trajet::class)` | Conducteur authentifié qui publie et gère ses propres trajets |
| **Ressource principale** | `Trajet` | `belongsTo(User)`, `belongsTo(VilleDepart)`, `belongsToMany(Option)` | Trajet proposé (`titre`, `destination`, `description`, `date_depart`, `places_disponibles`, `prix_par_place`, `est_actif`) |
| **Ressource parente** | `VilleDepart` | `hasMany(Trajet::class)` | Ville de départ en lecture seule (`name`, `slug` unique, `region`) |
| **Étiquette** | `Option` | `belongsToMany(Trajet::class)` | Préférence ou confort du trajet (`Climatisation`, `Non-fumeur`, etc.) via la table pivot `option_trajet` |

## Installation

### Bash

```bash
git clone https://github.com/rakiyalimem-netizen/api-covoiturage.git
cd api-covoiturage

composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate:fresh --seed

php artisan test
php artisan serve
```

L'API est accessible à l'adresse `http://localhost:8000/api`.

### PowerShell

```powershell
git clone https://github.com/rakiyalimem-netizen/api-covoiturage.git
cd api-covoiturage

composer install
Copy-Item .env.example .env
New-Item database/database.sqlite -ItemType File -Force
php artisan key:generate
php artisan migrate:fresh --seed

php artisan test
php artisan serve
```

L'API est accessible à l'adresse `http://localhost:8000/api`.

## Comptes de test

Le seeder (`DatabaseSeeder`) crée trois comptes conducteurs avec le mot de passe `password`, 5 villes de départ, 6 options et 24 trajets :

| Nom | Adresse e-mail | Mot de passe |
|---|---|---|
| Rakia Limem | `rakia@covoiturage.tn` | `password` |
| Ahmed Ben Ali | `ahmed@covoiturage.tn` | `password` |
| Salma Trabelsi | `salma@covoiturage.tn` | `password` |

## Endpoints

| Méthode | Endpoint | Description | Accès |
|---|---|---|---|
| POST | `/api/register` | Créer un compte conducteur et obtenir un jeton *(bonus)* | Public |
| POST | `/api/login` | Connexion et émission d'un jeton Sanctum | Public |
| POST | `/api/logout` | Révocation du jeton courant (`204`) | Authentifié |
| GET | `/api/user` | Profil de l'utilisateur authentifié | Authentifié |
| GET | `/api/trajets` | Liste paginée des trajets (`?per_page=`, `?ville_depart=`, `?option=`) | Public |
| GET | `/api/trajets/{trajet}` | Détails d'un trajet | Public |
| POST | `/api/trajets` | Publier un trajet (conducteur = utilisateur connecté) | Authentifié |
| PUT/PATCH | `/api/trajets/{trajet}` | Modifier un trajet | Authentifié + `TrajetPolicy` |
| DELETE | `/api/trajets/{trajet}` | Supprimer un trajet (`204`) | Authentifié + `TrajetPolicy` |
| GET | `/api/villes-depart` | Liste des villes de départ avec `trajets_count` | Public |
| GET | `/api/villes-depart/{villeDepart}` | Détails d'une ville de départ | Public |
| GET | `/api/options` | Liste des options avec `trajets_count` *(bonus)* | Public |
| GET | `/api/options/{option}` | Détails d'une option *(bonus)* | Public |

## Authentification par jeton

1. Envoyer une requête `POST /api/login` avec `email` et `password` (ou `POST /api/register` pour créer un nouveau compte).
2. Récupérer le jeton `token` retourné dans le JSON (`201`).
3. Ajouter les en-têtes suivants aux requêtes protégées :

```http
Accept: application/json
Authorization: Bearer VOTRE_JETON
```

4. Appeler `POST /api/logout` pour révoquer le jeton courant (`204 No Content`).

## Codes d'erreur

| Code HTTP | Signification | Cas déclencheur |
|---|---|---|
| `401` | `Unauthorized` | Jeton absent, invalide ou révoqué sur une route protégée |
| `403` | `Forbidden` | Tentative de modifier ou supprimer le trajet d'un autre conducteur (`TrajetPolicy`) |
| `404` | `Not Found` | Identifiant de trajet, de ville de départ ou d'option inexistant |
| `422` | `Unprocessable Content` | Validation échouée (messages en français), mauvais identifiants ou filtre inconnu |

## Exemple curl.exe

```powershell
# 1. Connexion pour obtenir un jeton Bearer
curl.exe -X POST -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"email\":\"rakia@covoiturage.tn\",\"password\":\"password\"}" http://localhost:8000/api/login

# 2. Lister les trajets filtrés par ville de départ
curl.exe -H "Accept: application/json" "http://localhost:8000/api/trajets?ville_depart=sidi-bouzid"

# 3. Créer un trajet avec le jeton Bearer
curl.exe -X POST -H "Accept: application/json" -H "Content-Type: application/json" -H "Authorization: Bearer VOTRE_JETON" -d "{\"ville_depart_id\":1,\"titre\":\"Sidi Bouzid vers Tunis\",\"destination\":\"Tunis\",\"date_depart\":\"2026-12-20T08:00:00Z\",\"places_disponibles\":3,\"prix_par_place\":22,\"options\":[1,2]}" http://localhost:8000/api/trajets

# 4. Déconnexion (révoque le jeton courant)
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

## Collection Postman

La collection Postman v2.1 est fournie dans [docs/postman/api-covoiturage.postman_collection.json](docs/postman/api-covoiturage.postman_collection.json).

Elle utilise les variables de collection `{{base_url}}` (`http://localhost:8000`) et `{{token}}` (renseignée automatiquement par le script de test de la requête **Connexion valide**), et couvre l'ensemble des scénarios `200`, `201`, `204`, `401`, `403` et `422`.

## Choix d'architecture

### Pourquoi la ressource principale appartient-elle à l'utilisateur, et que protège la Policy ?

Chaque `Trajet` est rattaché à son créateur (`user_id` via `belongsTo(User::class)`), assigné côté serveur depuis `$request->user()` lors de la création afin qu'un client ne puisse jamais usurper l'identité d'un autre conducteur. `TrajetPolicy` protège les opérations de modification (`update`) et de suppression (`delete`) en vérifiant que `$user->id === $trajet->user_id`. En reliant `UpdateTrajetRequest::authorize()` à cette policy et en appelant `Gate::authorize('delete', $trajet)` au début de `destroy()`, tout autre utilisateur reçoit immédiatement un `403 Forbidden`, avant même la validation des champs.

### À quel besoin réel d'un utilisateur de l'API répond le filtre ?

Un passager qui cherche un covoiturage part d'une ville précise et a souvent des contraintes de trajet (climatisation, non-fumeur, bagages acceptés). Le filtre `?ville_depart=<slug>` permet à une application cliente d'afficher uniquement les départs depuis la ville de l'utilisateur sans télécharger ni trier tous les trajets côté client, et le filtre complémentaire `?option=<slug>` affine la recherche selon les préférences souhaitées tout en validant les slugs reçus via `IndexTrajetRequest`.

### Quelle requête produirait un problème N+1 sans with(), et comment l'avez-vous évité ?

Lors de l'affichage de la liste paginée `GET /api/trajets`, `TrajetResource` sérialise pour chaque trajet son conducteur (`user`), sa ville de départ (`villeDepart`) et ses options (`options`). Sans chargement anticipé, pour 10 trajets par page, Laravel exécuterait 1 requête pour les trajets puis jusqu'à 30 requêtes supplémentaires (3 requêtes par trajet). En utilisant `Trajet::with(['user', 'villeDepart', 'options'])` dans `TrajetController::index()` (et `$trajet->load(...)` sur `show`, `store`, `update`), le nombre de requêtes reste constant (4 requêtes au total), ce qui est vérifié automatiquement en développement et en test grâce à `Model::preventLazyLoading(! app()->isProduction())`.
