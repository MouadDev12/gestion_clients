# 👥 Gestion Clients & Commandes

Application web de gestion de clients et de commandes construite avec **Laravel 12**.  
Elle illustre les relations Eloquent **One-to-Many** et **Many-to-Many** entre les entités `Client`, `Commande` et `Produit`.

---

## ✨ Fonctionnalités

- CRUD complet sur les clients (ajout, liste, modification, suppression)
- Suppression en cascade des commandes liées à un client
- Relation **One-to-Many** : un client possède plusieurs commandes
- Relation **Many-to-Many** : une commande contient plusieurs produits, un produit peut appartenir à plusieurs commandes
- Interface responsive avec formulaires intégrés
- Seeder pour générer des données de test

---

## 🗂️ Modèle de données

```
Client ──< Commande >──< Produit
  1            N    N         M
```

### Table `clients`

| Colonne      | Type      |
|--------------|-----------|
| id           | integer   |
| nom          | string    |
| telephone    | string    |
| adresse      | string    |
| ville        | string    |
| code_postale | string    |
| pays         | string    |
| timestamps   | —         |

### Table `commandes`

| Colonne    | Type                    |
|------------|-------------------------|
| id         | integer                 |
| client_id  | FK → clients (cascade)  |
| date       | date                    |
| timestamps | —                       |

### Table `produits`

| Colonne      | Type    |
|--------------|---------|
| id           | integer |
| nom          | string  |
| prix         | decimal |
| timestamps   | —       |

### Table pivot `commande_produit` *(Many-to-Many)*

| Colonne      | Type                   |
|--------------|------------------------|
| commande_id  | FK → commandes         |
| produit_id   | FK → produits          |
| quantite     | integer                |

---

## 🔗 Relations Eloquent

```php
// Client.php
public function commandes(): HasMany
{
    return $this->hasMany(Commande::class);
}

// Commande.php
public function client(): BelongsTo
{
    return $this->belongsTo(Client::class);
}

public function produits(): BelongsToMany
{
    return $this->belongsToMany(Produit::class)
                ->withPivot('quantite')
                ->withTimestamps();
}

// Produit.php
public function commandes(): BelongsToMany
{
    return $this->belongsToMany(Commande::class)
                ->withPivot('quantite')
                ->withTimestamps();
}
```

---

## 🚀 Installation

### Prérequis

- PHP >= 8.2
- Composer
- Node.js & npm

### Étapes

```bash
# 1. Cloner le dépôt
git clone https://github.com/votre-utilisateur/votre-repo.git
cd votre-repo

# 2. Installer les dépendances
composer install
npm install && npm run build

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 4. Créer la base de données SQLite
touch database/database.sqlite

# 5. Lancer les migrations
php artisan migrate

# 6. (Optionnel) Insérer des données de test
php artisan db:seed
```

### Démarrer le serveur

```bash
php artisan serve
```

Application disponible sur [http://localhost:8000](http://localhost:8000)

---

## 🛣️ Routes

| Méthode | URI                    | Action               |
|---------|------------------------|----------------------|
| GET     | `/clients`             | Liste des clients    |
| POST    | `/clients`             | Créer un client      |
| GET     | `/clients/{id}/edit`   | Formulaire d'édition |
| PUT     | `/clients/{id}`        | Mettre à jour        |
| DELETE  | `/clients/{id}`        | Supprimer            |

---

## 🧰 Stack technique

| Technologie | Version |
|-------------|---------|
| PHP         | ^8.2    |
| Laravel     | ^12.0   |
| SQLite      | —       |
| Blade       | —       |

---

## 📄 Licence

Ce projet est sous licence [MIT](https://opensource.org/licenses/MIT).
# gestion_clients
