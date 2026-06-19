# Contacts API

API REST de gestion de contacts en **PHP natif + PDO + MySQL**

## Stack
- **PHP** 8.3.30(natif, sans framework)
- **MySQL**
- **Apache** (MAMP en local sur Mac OS Intel)
- **PDO** pour la couche d'accès aux données
- **Aucune dépendance Composer**

## Lancer en local

### Lancer le serveur PHP 
/Applications/MAMP/bin/php/php8.3.30/bin/php -S localhost:8080 -t public/

### Créer la base de données
Via phpMyAdmin (`http://localhost/phpmyadmin`) → onglet **Importer** → choisir `sql/schema.sql`.

### ### Schéma d'un contact

```json
{
  "id": 1,
  "first_name": "Riad",
  "last_name": "Draoui",
  "email": "riad.draoui@gmail.com",
  "phone": "+33612345678",
  "company": "Ace Agency",
  "notes": "Développeur PHP / Wordpress",
  "created_at": "2026-06-17 14:00:00",
  "updated_at": "2026-06-17 14:03:00"
}
```

## Endpoints

> Une collection Postman est disponible dans `postman/contacts-api.postman_collection.json`
> pour tester tous les endpoints (GET, POST, PUT, DELETE) avec les cas nominaux et les cas d'erreur.


```bash

# Liste paginée
localhost:8080/contacts
"localhost:8080/contacts?page=2&per_page=10"
# Détail
localhost:8080/contacts/1

# Création
POST localhost:8080/contacts \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "Riad",
    "last_name": "Draoui",
    "email": "riad.draoui@gmail.com",
    "phone": "+3364525948"
  }'

# Mise à jour
PUT localhost:8080/contacts/1 \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "Riad",
    "last_name": "Draoui",
    "email": "riad.draoui@gmail.com",
    "phone": "+33687654321",
    "company": "Ace Agency"
  }'

# Suppression
DELETE localhost:8080/contacts/1
```
