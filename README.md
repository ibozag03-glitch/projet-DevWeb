# Hello world! this is the README_file

# Projet DevWeb

Application web PHP/MySQL/Bootstrap pour publier/gérer des annonces avec authentification, favoris et messagerie.

## Groupe
- Membre A : Authentification
- Membre B : CRUD Annonces  
- Membre C : Profil/Favoris
- Membre D : Design/Admin/Messagerie

## Prérequis

### 1. Installer XAMPP/MAMPP (Apache + MySQL + PHP)
- [Télécharger XAMPP](https://www.apachefriends.org/fr/index.html)
- Installer → Lancer **XAMPP Control Panel**
- **Démarrer** : Apache (vert) + MySQL (vert)
- [Télécharger MAMPP](https://www.mamp.info/en/windows/)
- Installer → Lancer **MAMPP Control Panel**
- **Démarrer** : Apache (vert) + MySQL (vert)

### 2. Cloner le projet
Ovrir le terminal et exécuter les lignes suivante une à une
cd C:\xampp\htdocs ( ou 'cd C:\MAMPP\htdocs' si server local est MAMPP )
git clone https://github.com/ibozag03-glitch/projet-DevWeb.git
cd projet-DevWeb;

### 3. Créer la base de données
1. Ouvrir : http://192.168.1.190/phpmyadmin
2. "Nouvelle base" → nom: projet_devweb → Créer
3. Onglet SQL → Coller le script BDD → Exécuter

### 4. Configurer la connexion local
<?php
$host = '192.168.1.190';
$dbname = 'projet_devweb';
$username = 'root';
$password = '';  // XAMPP = vide MAMPP = 'root'
$conn = mysqli_connect($host, $username, $password, $dbname);
?>

### 5. Lancer le projet
[projet-DevWeb](http://192.168.1.190/projet-DevWeb/)

#### Structure du Projet
    ├── config/db.php           # Connexion MySQL
    ├── includes/               # Header/footer commun
    ├── pages/auth/             # Login/register
    ├── pages/annonces/         # CRUD annonces
    ├── pages/user/             # Profil/favoris
    └── pages/admin/            # Admin

