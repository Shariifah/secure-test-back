# 📦 Guide d'Installation Complet

Ce guide vous accompagne pas à pas dans l'installation de l'application multi-tenant.

## Prérequis

- **PHP** ≥ 8.2
- **Composer** (gestionnaire de dépendances PHP)
- **SQLite** (généralement inclus avec PHP)
- **Git** (optionnel, pour cloner le projet)

### Vérifier les prérequis

```bash
# Vérifier PHP
php -v
# Doit afficher PHP 8.2 ou supérieur

# Vérifier Composer
composer --version

# Vérifier SQLite
php -m | grep sqlite
# Doit afficher "sqlite3" et "pdo_sqlite"
```

## Installation Détaillée

### Étape 1 : Récupérer le Projet

```bash
# Option A : Cloner avec Git
git clone <repository-url> shariTest
cd shariTest

# Option B : Extraire depuis une archive
unzip shariTest.zip
cd shariTest
```

### Étape 2 : Installer les Dépendances

```bash
composer install
```

Cette commande va installer tous les packages Laravel nécessaires (cela peut prendre quelques minutes).

### Étape 3 : Configuration de l'Environnement

```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

Le fichier `.env` contient déjà la configuration pour SQLite. Aucune modification n'est nécessaire.

### Étape 4 : Créer la Base de Données

```bash
# Créer le fichier SQLite
touch database/database.sqlite

# Exécuter les migrations
php artisan migrate
```

Vous devriez voir :
```
✓ 0001_01_01_000000_create_users_table
✓ 2025_10_24_163208_create_personal_access_tokens_table
✓ 2025_10_24_163213_create_tenants_table
✓ 2025_10_24_163214_add_tenant_and_role_to_users_table
✓ 2025_10_24_163215_create_projects_table
✓ 2025_10_24_163215_create_tasks_table
```

### Étape 5 : Peupler avec des Données de Test (Optionnel)

```bash
php artisan db:seed
```

Cela créera 2 tenants avec des utilisateurs, projets et tâches pour tester immédiatement.

### Étape 6 : Lancer le Serveur

```bash
php artisan serve
```

Le serveur démarre sur `http://localhost:8000`

**✅ L'installation est terminée !**

## Vérification de l'Installation

### Test 1 : Vérifier que l'API répond

```bash
curl http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "john@acme.com",
    "password": "password"
  }'
```

Vous devriez recevoir un token et les informations utilisateur.

### Test 2 : Lister les Routes

```bash
php artisan route:list
```

Vous devriez voir environ 23 routes API.

### Test 3 : Vérifier la Base de Données

```bash
php artisan tinker
```

Puis dans tinker :
```php
\App\Models\Tenant::count()  // Devrait retourner 2
\App\Models\User::count()    // Devrait retourner 5
\App\Models\Project::count() // Devrait retourner 4
exit
```

## Structure des Fichiers après Installation

```
shariTest/
├── app/                    # Code de l'application
├── bootstrap/              # Fichiers de démarrage Laravel
├── config/                 # Fichiers de configuration
├── database/
│   ├── database.sqlite    # ← Base de données SQLite
│   ├── migrations/        # Migrations de schéma
│   └── seeders/           # Seeders pour données de test
├── public/                # Point d'entrée web
├── routes/
│   └── api.php           # ← Routes de l'API
├── storage/               # Logs et cache
├── vendor/                # Dépendances Composer
├── .env                   # ← Configuration environnement
├── artisan               # CLI Laravel
├── composer.json         # Dépendances PHP
├── README.md             # Documentation API complète
├── QUICK_START.md        # Guide de démarrage rapide
└── postman_collection.json # Collection Postman
```

## Configuration Avancée

### Changer le Port du Serveur

```bash
# Lancer sur le port 8080 au lieu de 8000
php artisan serve --port=8080
```

### Utiliser MySQL au lieu de SQLite

Modifiez le `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_la_base
DB_USERNAME=votre_user
DB_PASSWORD=votre_password
```

Puis :
```bash
php artisan migrate
php artisan db:seed
```

### Activer le Mode Debug

Déjà activé par défaut en local. Pour le désactiver :

```env
APP_DEBUG=false
```

### Changer la Langue

Dans `.env` :
```env
APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
```

## Résolution de Problèmes

### Erreur "Class 'SQLite3' not found"

Installez l'extension SQLite pour PHP :

```bash
# Ubuntu/Debian
sudo apt-get install php-sqlite3

# macOS (Homebrew)
brew install php
# SQLite est inclus par défaut

# Windows
# Décommenter extension=sqlite3 dans php.ini
```

### Erreur "Permission denied" sur database.sqlite

```bash
chmod 664 database/database.sqlite
chmod 775 database/
```

### Erreur "file_put_contents(...): failed to open stream"

```bash
# Donner les permissions au dossier storage
chmod -R 775 storage bootstrap/cache
```

### Le serveur ne démarre pas

Vérifiez que le port 8000 n'est pas déjà utilisé :

```bash
# macOS/Linux
lsof -i :8000

# Windows
netstat -ano | findstr :8000
```

Utilisez un autre port si nécessaire :
```bash
php artisan serve --port=8080
```

### Erreur "No application encryption key has been specified"

```bash
php artisan key:generate
```

## Commandes Utiles

### Réinitialiser la Base de Données

```bash
# Supprimer toutes les tables et recréer avec données de test
php artisan migrate:fresh --seed
```

### Voir les Logs

```bash
# Temps réel
tail -f storage/logs/laravel.log

# Tout le fichier
cat storage/logs/laravel.log
```

### Vider le Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### Optimiser pour Production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

## Prochaines Étapes

1. **Tester l'API** : Consultez `QUICK_START.md`
2. **Documentation** : Lisez `README.md` pour la doc complète
3. **Postman** : Importez `postman_collection.json`

## Support

En cas de problème :

1. Vérifiez `storage/logs/laravel.log`
2. Consultez la section "Dépannage" du README.md
3. Vérifiez les prérequis (PHP 8.2+, extensions SQLite)

---

**Installation terminée avec succès ! 🎉**

Rendez-vous sur `QUICK_START.md` pour commencer à utiliser l'API.

