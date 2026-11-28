# 🐟 Guide Complet d'Installation et de Déploiement — Poisson Cocobeach

Ce guide pas à pas permet d'installer, configurer et lancer l'application **Poisson Cocobeach** sur n'importe quel ordinateur Windows équipé de XAMPP (ou PHP + MySQL).

---

## 📋 1. Prérequis Système

| Composant | Version recommandée | Remarques |
| :--- | :--- | :--- |
| **Système** | Windows 10 / 11 | 64 bits |
| **Serveur local** | XAMPP | Avec modules **Apache** et **MySQL** |
| **PHP** | 8.2 ou 8.1 | Extensions activées : `pdo_mysql`, `mbstring`, `fileinfo`, `intl`, `curl` |
| **MySQL / MariaDB** | Version 10.4+ ou MySQL 8.0+ | Port standard 3306 |

---

## 🚀 2. Procédure d'Installation en 3 Étapes

### Étape 1 : Décompression du Projet
1. Décompressez l'archive `Poisson_Cocobeach_Complet.zip` sur votre ordinateur.
2. Placez le dossier `bagisto-cocobeach` à l'emplacement souhaité, par exemple :
   ```
   C:\xampp\htdocs\bagisto-cocobeach
   ```

---

### Étape 2 : Importer la Base de Données
Le fichier SQL prêt à l'emploi se trouve à la racine : **`bagisto_cocobeach_database.sql`**.

#### Méthode 1 : Via l'interface phpMyAdmin (Recommandée)
1. Démarrez **Apache** et **MySQL** depuis le panneau de configuration **XAMPP Control Panel**.
2. Ouvrez votre navigateur et rendez-vous sur : [http://127.0.0.1/phpmyadmin/](http://127.0.0.1/phpmyadmin/)
3. Dans la barre supérieure, cliquez sur l'onglet **Importer**.
4. Cliquez sur **Choisir un fichier** et sélectionnez le fichier `bagisto_cocobeach_database.sql`.
5. Descendez en bas de page et cliquez sur le bouton **Exécuter** (ou *Importer*).
> *Note : La base de données `bagisto_cocobeach` ainsi que toutes ses tables et données sont créées automatiquement.*

#### Méthode 2 : En ligne de commande
Ouvrez un terminal PowerShell ou CMD dans le dossier du projet :
```bash
mysql -u root -p < bagisto_cocobeach_database.sql
```
*(Appuyez sur Entrée si root n'a pas de mot de passe).*

---

### Étape 3 : Démarrer le Serveur Web

Il vous suffit de double-cliquer sur le fichier exécutable fourni :
👉 **`DEMARRER_SERVEUR.bat`**

Le script détecte automatiquement votre version de PHP, vide les caches et démarre le serveur local.

Vous pouvez ensuite ouvrir votre navigateur sur :
- **Accueil du Marché :** [http://127.0.0.1:8000](http://127.0.0.1:8000)
- **La Pêche du Jour :** [http://127.0.0.1:8000/la-peche-du-jour](http://127.0.0.1:8000/la-peche-du-jour)
- **Espace Gérance & Direction :** [http://127.0.0.1:8000/admin/login](http://127.0.0.1:8000/admin/login)

---

## 🔐 3. Identifiants de Connexion Gérance

Pour accéder au tableau de bord de direction (gestion des commandes, validation Mobile Money, tournées de livraison, stock sous glace, espèces et tarifs) :

- **URL de connexion :** `http://127.0.0.1:8000/admin/login`
- **Email :** `nkarenguemaaghate@gmail.com`
- **Mot de passe :** `2023 Nguema`

---

## ⚙️ 4. Configuration Avancée (.env)

Le fichier `.env` est préconfiguré pour fonctionner immédiatement. Si la configuration MySQL de la nouvelle machine diffère de la configuration standard XAMPP (par exemple s'il y a un mot de passe root) :

Ouvrez le fichier `.env` et ajustez les lignes suivantes :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bagisto_cocobeach
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

Puis lancez en ligne de commande :
```bash
php artisan config:clear
php artisan cache:clear
```

