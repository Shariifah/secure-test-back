# API Multi-Tenant - Gestion de Projets et Tâches

Application backend Laravel multi-tenant pour la gestion de projets et de tâches. Chaque organisation (tenant) dispose de son propre espace isolé avec ses utilisateurs, projets et tâches.

## 🎯 Fonctionnalités

- ✅ **Multi-tenant** : Isolation stricte des données par organisation
- ✅ **Authentification API** : JWT via Laravel Sanctum
- ✅ **RBAC** : Gestion des rôles (Owner, Admin, Member)
- ✅ **Auto-inscription tenant** : Création d'espace en self-service
- ✅ **Gestion des utilisateurs** : Invitation et gestion par Owner/Admin
- ✅ **Projets et tâches** : CRUD complet avec relations
- ✅ **Policies** : Contrôle d'accès granulaire

## 🛠 Stack Technique

- **Framework** : Laravel 12
- **Base de données** : SQLite
- **Authentification** : Laravel Sanctum
- **Architecture** : REST API

## 📦 Installation

### 1. Cloner le projet

```bash
git clone <repository-url>
cd shariTest
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configuration

```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

Le fichier `.env` est déjà configuré pour SQLite.

### 4. Exécuter les migrations

```bash
php artisan migrate
```

### 5. Peupler la base de données (optionnel)

```bash
php artisan db:seed
```

Cela créera 2 tenants avec des utilisateurs de test :

**Tenant 1 : Acme Corp**
- john@acme.com (owner) / password
- jane@acme.com (admin) / password
- bob@acme.com (member) / password

**Tenant 2 : TechStart Inc**
- alice@techstart.com (owner) / password
- david@techstart.com (admin) / password

### 6. Lancer le serveur

```bash
php artisan serve
```

L'API sera accessible sur `http://localhost:8000`

## 📚 Documentation de l'API

### Base URL

```
http://localhost:8000/api
```

### Headers requis

Pour toutes les requêtes authentifiées :

```
Authorization: Bearer {token}
Content-Type: application/json
Accept: application/json
```

Header optionnel pour validation du contexte tenant :
```
X-Tenant-ID: {tenant_id}
```

---

## 🔐 Authentification

### 1. Inscription d'un nouveau tenant

Crée un nouveau tenant avec un utilisateur owner.

**Endpoint** : `POST /api/auth/register-tenant`

**Body** :
```json
{
  "tenant_name": "Ma Société",
  "name": "Jean Dupont",
  "email": "jean@masociete.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Réponse** (201) :
```json
{
  "tenant": {
    "id": 1,
    "name": "Ma Société",
    "slug": "ma-societe-abc123"
  },
  "user": {
    "id": 1,
    "name": "Jean Dupont",
    "email": "jean@masociete.com",
    "role": "owner"
  },
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz..."
}
```

### 2. Connexion

**Endpoint** : `POST /api/auth/login`

**Body** :
```json
{
  "email": "john@acme.com",
  "password": "password"
}
```

**Réponse** (200) :
```json
{
  "token": "2|XyZ123...",
  "tenant_id": 1,
  "role": "owner",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@acme.com"
  }
}
```

### 3. Obtenir l'utilisateur connecté

**Endpoint** : `GET /api/me`

**Headers** : `Authorization: Bearer {token}`

**Réponse** (200) :
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@acme.com",
  "role": "owner",
  "tenant_id": 1,
  "tenant": {
    "id": 1,
    "name": "Acme Corp",
    "slug": "acme-corp"
  }
}
```

### 4. Déconnexion

**Endpoint** : `POST /api/logout`

**Headers** : `Authorization: Bearer {token}`

**Réponse** (200) :
```json
{
  "message": "Déconnexion réussie"
}
```

---

## 👥 Gestion des Utilisateurs

*Réservé aux Owner et Admin*

### 1. Lister les utilisateurs

**Endpoint** : `GET /api/users`

**Réponse** (200) :
```json
{
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@acme.com",
      "role": "owner",
      "created_at": "2024-10-24T12:00:00.000000Z"
    }
  ],
  "links": {...},
  "meta": {...}
}
```

### 2. Inviter un utilisateur

**Endpoint** : `POST /api/users`

**Body** :
```json
{
  "name": "Marie Dubois",
  "email": "marie@acme.com",
  "role": "member",
  "password": "password123"
}
```

**Réponse** (201) :
```json
{
  "id": 4,
  "name": "Marie Dubois",
  "email": "marie@acme.com",
  "role": "member"
}
```

### 3. Voir un utilisateur

**Endpoint** : `GET /api/users/{id}`

### 4. Modifier un utilisateur

**Endpoint** : `PUT /api/users/{id}`

**Body** :
```json
{
  "name": "Marie Martin",
  "role": "admin"
}
```

### 5. Supprimer un utilisateur

**Endpoint** : `DELETE /api/users/{id}`

---

## 📁 Gestion des Projets

### 1. Lister les projets

**Endpoint** : `GET /api/projects`

**Réponse** (200) :
```json
{
  "data": [
    {
      "id": 1,
      "name": "Site Web Corporate",
      "description": "Refonte du site web de l'entreprise",
      "tenant_id": 1,
      "tasks_count": 3,
      "created_at": "2024-10-24T12:00:00.000000Z",
      "updated_at": "2024-10-24T12:00:00.000000Z"
    }
  ],
  "links": {...},
  "meta": {...}
}
```

### 2. Créer un projet

**Endpoint** : `POST /api/projects`

**Body** :
```json
{
  "name": "Application Mobile",
  "description": "Développement de l'app iOS et Android"
}
```

**Réponse** (201) :
```json
{
  "id": 3,
  "name": "Application Mobile",
  "description": "Développement de l'app iOS et Android",
  "tenant_id": 1,
  "created_at": "2024-10-24T12:00:00.000000Z",
  "updated_at": "2024-10-24T12:00:00.000000Z"
}
```

### 3. Voir un projet

**Endpoint** : `GET /api/projects/{id}`

**Réponse** (200) :
```json
{
  "id": 1,
  "name": "Site Web Corporate",
  "description": "Refonte du site web de l'entreprise",
  "tenant_id": 1,
  "tasks_count": 3,
  "created_at": "2024-10-24T12:00:00.000000Z",
  "updated_at": "2024-10-24T12:00:00.000000Z"
}
```

### 4. Modifier un projet

*Réservé aux Owner et Admin*

**Endpoint** : `PUT /api/projects/{id}`

**Body** :
```json
{
  "name": "Nouveau nom",
  "description": "Nouvelle description"
}
```

### 5. Supprimer un projet

*Réservé aux Owner et Admin*

**Endpoint** : `DELETE /api/projects/{id}`

---

## ✅ Gestion des Tâches

### 1. Lister les tâches d'un projet

**Endpoint** : `GET /api/projects/{project_id}/tasks`

**Réponse** (200) :
```json
{
  "data": [
    {
      "id": 1,
      "project_id": 1,
      "title": "Concevoir les maquettes",
      "status": "done",
      "deadline": "2024-10-19",
      "created_at": "2024-10-24T12:00:00.000000Z",
      "updated_at": "2024-10-24T12:00:00.000000Z"
    }
  ],
  "links": {...},
  "meta": {...}
}
```

### 2. Créer une tâche

**Endpoint** : `POST /api/projects/{project_id}/tasks`

**Body** :
```json
{
  "title": "Implémenter l'authentification",
  "status": "todo",
  "deadline": "2024-11-15"
}
```

**Réponse** (201) :
```json
{
  "id": 10,
  "project_id": 1,
  "title": "Implémenter l'authentification",
  "status": "todo",
  "deadline": "2024-11-15",
  "created_at": "2024-10-24T12:00:00.000000Z",
  "updated_at": "2024-10-24T12:00:00.000000Z"
}
```

### 3. Voir une tâche

**Endpoint** : `GET /api/tasks/{id}`

### 4. Modifier une tâche

**Endpoint** : `PATCH /api/tasks/{id}`

**Body** :
```json
{
  "status": "doing",
  "title": "Nouveau titre"
}
```

### 5. Supprimer une tâche

**Endpoint** : `DELETE /api/tasks/{id}`

---

## 🔒 Système de Permissions

### Rôles

| Rôle | Description | Permissions |
|------|-------------|-------------|
| **Owner** | Propriétaire du tenant | Tous les droits |
| **Admin** | Administrateur | Gestion des utilisateurs, projets, tâches |
| **Member** | Membre standard | Lecture/Écriture des projets et tâches |

### Matrice des permissions

| Action | Owner | Admin | Member |
|--------|-------|-------|--------|
| Créer des utilisateurs | ✅ | ✅ | ❌ |
| Modifier des utilisateurs | ✅ | ✅ | ❌ |
| Supprimer des utilisateurs | ✅ | ✅ | ❌ |
| Créer des projets | ✅ | ✅ | ✅ |
| Voir les projets | ✅ | ✅ | ✅ |
| Modifier des projets | ✅ | ✅ | ❌ |
| Supprimer des projets | ✅ | ✅ | ❌ |
| Gérer les tâches | ✅ | ✅ | ✅ |

---

## 🏗 Architecture Multi-Tenant

### Isolation des données

L'isolation des données est garantie par :

1. **Scope global Eloquent** : Appliqué automatiquement via le trait `BelongsToTenant`
2. **Middleware** : Validation du contexte tenant sur chaque requête
3. **Policies** : Vérification de la propriété `tenant_id` dans chaque action

### Trait BelongsToTenant

```php
// Appliqué automatiquement sur les modèles scopés par tenant
protected bool $tenantScoped = true;
```

Ce trait :
- Filtre automatiquement les requêtes par `tenant_id`
- Ajoute automatiquement le `tenant_id` à la création
- Empêche l'accès aux données d'autres tenants

### Sécurité

- Les relations (projects → tasks) héritent de l'isolation tenant
- Les policies vérifient systématiquement l'appartenance au tenant
- Le middleware `TenantHeader` valide le contexte tenant

---

## 🧪 Tests avec Postman/cURL

### Exemple de flux complet

#### 1. Créer un tenant

```bash
curl -X POST http://localhost:8000/api/auth/register-tenant \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "tenant_name": "Test Company",
    "name": "Test User",
    "email": "test@company.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

#### 2. Se connecter

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "test@company.com",
    "password": "password123"
  }'
```

#### 3. Créer un projet

```bash
curl -X POST http://localhost:8000/api/projects \
  -H "Authorization: Bearer {votre-token}" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Mon Premier Projet",
    "description": "Description du projet"
  }'
```

#### 4. Ajouter une tâche

```bash
curl -X POST http://localhost:8000/api/projects/1/tasks \
  -H "Authorization: Bearer {votre-token}" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "title": "Ma première tâche",
    "status": "todo",
    "deadline": "2024-12-31"
  }'
```

---

## 📂 Structure du Projet

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php      # Authentification et inscription
│   │   ├── UserController.php      # Gestion des utilisateurs
│   │   ├── ProjectController.php   # CRUD projets
│   │   └── TaskController.php      # CRUD tâches
│   └── Middleware/
│       └── TenantHeader.php         # Validation contexte tenant
├── Models/
│   ├── Traits/
│   │   └── BelongsToTenant.php     # Scope global tenant
│   ├── Tenant.php
│   ├── User.php
│   ├── Project.php
│   └── Task.php
└── Policies/
    ├── ProjectPolicy.php            # Autorisations projets
    └── UserPolicy.php               # Autorisations utilisateurs

database/
├── migrations/
│   ├── *_create_tenants_table.php
│   ├── *_add_tenant_and_role_to_users_table.php
│   ├── *_create_projects_table.php
│   └── *_create_tasks_table.php
└── seeders/
    ├── DatabaseSeeder.php
    └── TenantSeeder.php             # Données de test

routes/
└── api.php                          # Routes API
```

---

## 🚀 Statuts des Tâches

Les tâches peuvent avoir 3 statuts :

- `todo` : À faire
- `doing` : En cours
- `done` : Terminée

---

## 📝 Notes Techniques

### Base de données

- **Type** : SQLite (fichier `database/database.sqlite`)
- **Avantages** : Aucune installation requise, portable, rapide pour développement

### Migration vers MySQL/PostgreSQL

Pour utiliser MySQL ou PostgreSQL en production, modifiez simplement le `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=votre_base
DB_USERNAME=votre_user
DB_PASSWORD=votre_password
```

### Pagination

Toutes les listes sont paginées par défaut (15 éléments par page).

Paramètres de requête disponibles :
- `?page=2` : Numéro de page
- `?per_page=25` : Nombre d'éléments par page

---

## 🐛 Dépannage

### Erreur "SQLSTATE[HY000]: General error: 1 no such table"

```bash
php artisan migrate:fresh --seed
```

### Erreur "Class 'Laravel\Sanctum\HasApiTokens' not found"

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### Token invalide

Assurez-vous que le header `Authorization` est correctement formaté :
```
Authorization: Bearer {token}
```

---

## 📄 Licence

Ce projet est développé dans le cadre d'un test technique.

---

## 👨‍💻 Développement

### Commandes utiles

```bash
# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Créer une nouvelle migration
php artisan make:migration nom_de_la_migration

# Créer un contrôleur
php artisan make:controller NomController --api

# Créer un modèle
php artisan make:model NomModel

# Créer une policy
php artisan make:policy NomPolicy --model=NomModel

# Voir les routes
php artisan route:list
```

### Logs

Les logs sont disponibles dans `storage/logs/laravel.log`

---

## ✨ Points Forts de l'Implémentation

- ✅ **Isolation stricte multi-tenant** via scope global
- ✅ **Architecture propre** et maintenable
- ✅ **Sécurité renforcée** avec policies et middleware
- ✅ **Code documenté** et commenté
- ✅ **Seeders de test** pour démonstration rapide
- ✅ **API RESTful** respectant les standards
- ✅ **RBAC complet** (Owner, Admin, Member)
- ✅ **Auto-inscription tenant** en self-service
- ✅ **Relations Eloquent optimisées**
- ✅ **Pagination automatique**

---

**Temps de réalisation** : ~24 heures  
**Framework** : Laravel 12  
**Base de données** : SQLite
