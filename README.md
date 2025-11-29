# API REST - Système de Gestion Bancaire

## Description
API REST complète pour un système de gestion bancaire avec gestion des utilisateurs, contacts et transactions.

## Installation
```bash
composer install
php artisan migrate
php artisan serve
```

## Endpoints Disponibles

### Utilisateurs
- `POST /api/users` - Créer un utilisateur
- `GET /api/users` - Liste des utilisateurs
- `GET /api/users/{id}` - Détails d'un utilisateur
- `GET /api/users/{statut}` - Utilisateurs par statut (actif/inactif)
- `PUT /api/users/{id}` - Modifier un utilisateur
- `PUT /api/users/{id}/statut` - Activer/désactiver un utilisateur

### Contacts
- `POST /api/contacts` - Ajouter un contact
- `GET /api/contacts` - Liste des contacts
- `GET /api/contacts/{id}` - Détails d'un contact
- `GET /api/contacts/user/{user_id}` - Contacts d'un utilisateur
- `PUT /api/contacts/{id}` - Modifier un contact
- `DELETE /api/contacts/{id}` - Supprimer un contact

### Transactions
- `POST /api/transactions/depot` - Faire un dépôt
- `POST /api/transactions/transfert` - Faire un transfert
- `GET /api/transactions/{user_id}/{type}` - Transactions par type
- `GET /api/transactions/{user_id}/depot` - Total dépôts
- `GET /api/transactions/{user_id}/transfert` - Total transferts
- `GET /api/transactions/{user_id}/solde` - Solde du compte

## Contraintes
- Tout contact doit appartenir à un utilisateur
- Un transfert n'est possible que si le solde est supérieur au montant

## Test
```bash
./test_api.sh
```

## Technologies
- Laravel 12
- MySQL
- PHP 8.4
