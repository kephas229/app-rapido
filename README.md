# 🚕 RAPIDO — Gestion de Courses de Taxis Interurbains

Application web PHP/MySQL pour la gestion complète des courses de taxis.

---

## 📁 Structure des fichiers

```
rapido/
├── index.php          ← Tableau de bord + liste des courses
├── ajouter.php        ← Formulaire d'ajout de course
├── affecter.php       ← Affectation d'un chauffeur
├── terminer.php       ← Terminaison d'une course
├── supprimer.php      ← Suppression (handler, pas de vue)
├── chauffeurs.php     ← Gestion des chauffeurs
├── config.php         ← Configuration BDD + fonctions utilitaires
├── rapido.sql         ← Script SQL (base + données de test)
├── includes/
│   ├── header.php     ← Navbar Bootstrap commune
│   └── footer.php     ← Footer + scripts JS communs
├── css/
│   ├── bootstrap.min.css
│   └── bootstrap-icons.min.css
└── js/
    └── bootstrap.bundle.min.js
```

---

## ⚙️ Installation (localhost)

### 1. Prérequis
- **WAMP** / **XAMPP** / **LAMP** installé
- PHP ≥ 7.4
- MySQL ≥ 5.7

### 2. Placer les fichiers
Copier le dossier `rapido/` dans :
- **WAMP** : `C:\wamp64\www\rapido\`
- **XAMPP** : `C:\xampp\htdocs\rapido\`
- **Linux** : `/var/www/html/rapido/`

### 3. Importer la base de données
1. Ouvrir **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Créer une base nommée `rapido` (UTF-8 / utf8mb4_unicode_ci)
3. Onglet **Importer** → choisir `rapido.sql` → Exécuter

### 4. Télécharger Bootstrap 5 (fichiers locaux)

Télécharger Bootstrap 5 sur https://getbootstrap.com/docs/5.3/getting-started/download/

Placer dans le dossier `css/` :
- `bootstrap.min.css`

> **Note** : Les icônes sont désormais des SVG inline (`includes/icons.php`). Aucun fichier Bootstrap Icons nécessaire.

Placer dans le dossier `js/` :
- `bootstrap.bundle.min.js`

### 5. Configurer la connexion
Éditer `config.php` :
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // votre utilisateur MySQL
define('DB_PASS', '');       // votre mot de passe MySQL
define('DB_NAME', 'rapido');
```

### 6. Accéder à l'application
Ouvrir : **http://localhost/rapido/**

---

## ✅ Fonctionnalités

| Fonctionnalité | Page | Statut |
|---|---|---|
| Tableau de bord avec statistiques | index.php | ✅ |
| Filtrage par statut | index.php | ✅ |
| Ajout de course | ajouter.php | ✅ |
| Affectation chauffeur → statut "en cours" | affecter.php | ✅ |
| Terminaison course → statut "terminée" | terminer.php | ✅ |
| Suppression avec confirmation JS | supprimer.php | ✅ |
| Gestion des chauffeurs | chauffeurs.php | ✅ |
| Navbar Bootstrap responsive | includes/header.php | ✅ |
| Messages flash (succès/erreur) | config.php | ✅ |
| Protection XSS (htmlspecialchars) | config.php | ✅ |
| Protection SQLi (escape + intval) | config.php | ✅ |
| Jointures LEFT (courses sans chauffeur) | index.php | ✅ |
| Badges colorés par statut | config.php | ✅ |

---

## 🎨 Statuts et badges

| Statut | Badge | Couleur Bootstrap |
|---|---|---|
| En attente | 🟡 En attente | `bg-warning` |
| En cours | 🟢 En cours | `bg-success` |
| Terminée | ⚫ Terminée | `bg-secondary` |

---

## 🔐 Sécurité

- **Anti-SQLi** : `mysqli_real_escape_string()` pour les strings, `intval()` pour les IDs
- **Anti-XSS** : `htmlspecialchars()` pour tous les affichages
- **Validation** : `isset()` + `trim()` + vérifications logiques
- **Erreurs MySQL** : messages génériques en production (pas de détails techniques)
- **Confirmation JS** : `confirm()` avant toute suppression
- **Production** : Ajouter une authentification (session PHP)

---

## 🧪 Données de test incluses

- **5 chauffeurs** pré-enregistrés
- **3 courses** couvrant les 3 statuts (en attente, en cours, terminée)
