# Guide de Démarrage Rapide 🚀

Ce guide vous permet de tester l'API en moins de 5 minutes.

## 1. Démarrer le serveur

```bash
php artisan serve
```

Le serveur démarrera sur `http://localhost:8000`

## 2. Tester l'API (avec les données de test)

Les seeders ont créé 2 tenants avec des données de test. Vous pouvez vous connecter immédiatement :

### Test avec Tenant 1 (Acme Corp)

```bash
# 1. Se connecter
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "john@acme.com",
    "password": "password"
  }'

# Sauvegarder le token retourné
# TOKEN=le_token_retourné

# 2. Voir mes informations
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"

# 3. Lister les projets
curl -X GET http://localhost:8000/api/projects \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"

# 4. Voir les tâches du premier projet
curl -X GET http://localhost:8000/api/projects/1/tasks \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"

# 5. Créer un nouveau projet
curl -X POST http://localhost:8000/api/projects \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Mon Nouveau Projet",
    "description": "Test de création de projet"
  }'

# 6. Ajouter une tâche au projet créé (remplacer {project_id})
curl -X POST http://localhost:8000/api/projects/5/tasks \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "title": "Ma première tâche",
    "status": "todo",
    "deadline": "2024-12-31"
  }'
```

## 3. Tester l'isolation multi-tenant

### Connectez-vous avec le deuxième tenant

```bash
# Se connecter avec Tenant 2 (TechStart Inc)
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "alice@techstart.com",
    "password": "password"
  }'

# Avec ce nouveau token, vous verrez UNIQUEMENT les projets de TechStart Inc
# Les projets d'Acme Corp ne sont PAS accessibles
```

## 4. Créer votre propre tenant

```bash
curl -X POST http://localhost:8000/api/auth/register-tenant \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "tenant_name": "Ma Super Entreprise",
    "name": "Votre Nom",
    "email": "vous@votreemail.com",
    "password": "votrepassword",
    "password_confirmation": "votrepassword"
  }'
```

Vous recevrez immédiatement :
- Un tenant créé
- Un compte owner
- Un token pour commencer à utiliser l'API

## 5. Utiliser Postman

Importez le fichier `postman_collection.json` dans Postman pour avoir accès à toutes les requêtes pré-configurées.

Les variables de collection (`token` et `tenant_id`) sont automatiquement remplies après login/register.

## Comptes de Test Disponibles

### Tenant 1 : Acme Corp
- **Owner** : john@acme.com / password
- **Admin** : jane@acme.com / password  
- **Member** : bob@acme.com / password

### Tenant 2 : TechStart Inc
- **Owner** : alice@techstart.com / password
- **Admin** : david@techstart.com / password

## Tester les Permissions

### En tant que Member (bob@acme.com)
```bash
# ✅ Peut créer des projets
# ✅ Peut voir tous les projets de son tenant
# ✅ Peut créer/modifier/supprimer des tâches
# ❌ Ne peut PAS modifier/supprimer des projets
# ❌ Ne peut PAS inviter/gérer des utilisateurs
```

### En tant que Admin/Owner
```bash
# ✅ Peut tout faire dans son tenant
# ✅ Peut inviter des utilisateurs
# ✅ Peut gérer les projets et tâches
```

## Vérifier l'Isolation Multi-Tenant

1. Connectez-vous avec `john@acme.com`
2. Listez les projets → Vous verrez "Site Web Corporate" et "Application Mobile"
3. Déconnectez-vous et connectez-vous avec `alice@techstart.com`
4. Listez les projets → Vous verrez "Plateforme SaaS" et "Migration Cloud"

**Les données sont complètement isolées !** ✨

## Réinitialiser la Base de Données

```bash
php artisan migrate:fresh --seed
```

Cela recréera toutes les tables et les données de test.

## Logs

Pour voir les logs en temps réel :

```bash
tail -f storage/logs/laravel.log
```

## Troubleshooting

### Erreur "Token expired"
Le token Sanctum ne périme jamais par défaut. Si vous avez ce message, reconnectez-vous.

### Erreur 403 "Invalid tenant context"
Vérifiez que vous n'utilisez pas le header `X-Tenant-ID` avec une mauvaise valeur.

### Erreur "SQLSTATE[HY000]: General error: 1 no such table"
```bash
php artisan migrate:fresh --seed
```

## Documentation Complète

Consultez le fichier `README.md` pour la documentation complète de l'API.

---

**Bon test ! 🎉**

