# SenHabita — Plateforme de Gestion Immobilière

Application Laravel 12 de gestion immobilière avec 3 rôles : **Admin**, **Agent**, **Client**.

---

## 🚀 Installation

```bash
# 1. Cloner/extraire le projet
cd gestion-immobiliere

# 2. Installer les dépendances
composer install
npm install

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate
```

### Configuration base de données (.env)
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_immobiliere
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

```bash
# 4. Migrer et seeder
php artisan migrate --fresh --seed

# 5. Lier le stockage public (photos)
php artisan storage:link

# 6. Compiler les assets
npm run dev   # développement
# ou
npm run build # production

# 7. Lancer le serveur
php artisan serve
```

---

## 🔑 Comptes de démonstration

| Rôle   | Email                  | Mot de passe | Dashboard               |
|--------|------------------------|--------------|-------------------------|
| Admin  | admin@senhabit.com     | password     | /admin/dashboard        |
| Agent  | agent@senhabit.com     | password     | /agent/dashboard        |
| Client | client@senhabit.com    | password     | /client/dashboard       |

---

## 📁 Structure des modules

### Admin
- `GET  /admin/dashboard` — Tableau de bord global (KPIs + graphiques)
- `GET  /biens` — Gestion de tous les biens
- `GET  /clients` — Gestion de tous les clients
- `GET  /visites` — Toutes les visites planifiées
- `GET  /transactions` — Toutes les transactions
- `GET  /reporting` — Rapports & statistiques

### Agent
- `GET  /agent/dashboard` — Dashboard agent (mes biens, visites, transactions)
- `GET  /agent/biens` — Mes biens immobiliers
- `GET  /agent/clients` — Mes clients
- `GET  /agent/visites` — Mes visites
- `GET  /agent/transactions` — Mes transactions

### Client
- `GET  /client/dashboard` — Tableau de bord client
- `GET  /client/biens` — Catalogue des biens disponibles (filtres)
- `GET  /client/visites` — Mes visites planifiées

---

## 🔌 API REST

L'API est protégée par Laravel Sanctum (token Bearer).

### Authentification
```
POST /api/login
Body: { "email": "...", "password": "..." }
Response: { "token": "...", "user": { ... } }
```

### Endpoints protégés (Header: `Authorization: Bearer {token}`)
```
GET    /api/v1/dashboard
GET    /api/v1/biens
POST   /api/v1/biens
GET    /api/v1/biens/{id}
PUT    /api/v1/biens/{id}
DELETE /api/v1/biens/{id}
POST   /api/v1/biens/{id}/photos

GET    /api/v1/clients
POST   /api/v1/clients
GET    /api/v1/clients/{id}
PUT    /api/v1/clients/{id}
DELETE /api/v1/clients/{id}

GET    /api/v1/visites
POST   /api/v1/visites
PUT    /api/v1/visites/{id}

GET    /api/v1/transactions
POST   /api/v1/transactions

POST   /api/logout
GET    /api/user
```

---

## 🛠️ Stack technique

- **Backend** : Laravel 12, PHP 8.2+
- **Auth** : Laravel Breeze + Sanctum (API)
- **BDD** : MySQL
- **Frontend** : Blade + Tailwind CSS 3 (CDN/Vite)
- **Médias** : Spatie MediaLibrary (photos des biens)
- **Graphiques** : Chart.js
- **Icônes** : Font Awesome 6.5

---

## 📊 Modèle de données

```
users         — id, name, email, password, role (admin|agent|client)
agents        — id, user_id, phone, photo
clients       — id, user_id?, agent_id?, nom, prenom, email, telephone, budget_min/max
biens         — id, agent_id?, type, transaction, prix, surface, adresse, quartier, statut
visites       — id, client_id, bien_id, agent_id, date_visite, heure, statut, rapport
transactions  — id, bien_id, client_id, agent_id, type, montant, commission, date_transaction
media         — Spatie MediaLibrary (photos des biens)
```
