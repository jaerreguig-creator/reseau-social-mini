# Réseau Social Mini

Un mini réseau social développé en PHP, MySQL, HTML, CSS et Bootstrap.

## Fonctionnalités

- Inscription et connexion des utilisateurs
- Fil d'actualité avec publications des amis
- Système d'amis avec demandes
- Messagerie privée avec notifications
- Like sur les publications
- Upload photo de profil et publications
- Recherche d'utilisateurs
- Notifications en temps réel (Ajax polling)

## Technologies utilisées

- PHP
- MySQL
- HTML / CSS
- Bootstrap 5
- JavaScript (Ajax)

## Installation

### 1. Prérequis

- XAMPP
- Navigateur web

### 2. Installation

1. Cloner le projet dans le dossier `htdocs` de XAMPP:
```
git clone https://github.com/jaerreguig-creator/reseau-social-mini.git
```

2. Démarrer XAMPP (Apache et MySQL)

3. Créer la base de données:
   - Ouvrir phpMyAdmin: http://localhost/phpmyadmin
   - Importer le fichier `database.sql`

4. Configurer la connexion:
   - Ouvrir `config/database.php`

### 3. Utilisation

1. Ouvrir le navigateur: http://localhost/reseau-social-mini
2. Créer un compte sur la page d'inscription
3. Se connecter et commencer à utiliser l'application

## Structure du projet

```
reseau_social/
├── config/
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── css/
│   └── style.css
├── uploads/
├── index.php
├── register.php
├── login.php
├── logout.php
├── profil.php
├── amis.php
├── ajouter_ami.php
├── accepter_ami.php
├── refuser_ami.php
├── messages.php
├── conversation.php
├── like.php
├── recherche.php
├── notifications.php
└── database.sql
```

## Auteur

**Jamal Erreguig**

Licence Professionnelle Universitaire - Développement Web et Mobile

Année universitaire 2025-2026
