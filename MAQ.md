Hello guys !

Voici l'arboréscence du projet qui montre la localisation de chaque dossier et fichier ainsi que où ils sont contenu.
Elle se présente aussi ainsi dans le repository (sur le site de Github).

projet-DevWeb/
├── config/
│   └── db.php                 # Connexion à la BDD (partagé à tout les fichié nécéssitant une connexion à la BDD)
|
├── assets/
│   ├── css/
│   │   └── style.css          # Styles perso + Bootstrap ce fichier contiendra tout les caractères de style du projet
│   ├── js/
│   │   └── app.js             # JavaScript (recherche, modals) ce fichier contiendra toute les actions et fonctionalitées du site
│   └── images/                # Ce dossier contenir uniquement des fichiers images comme les logos, icônes, etc.(Si nécessaire pensez à rajouter un dossier vidéo)
|
├── includes/
│   ├── header.php             # Navbar + menu (commun à toutes les pages)
│   ├── footer.php             # Pied de page (Contenant les liens et mentions légales)
│   └── functions.php          # Fonctions communes (upload image, etc.)
|
├── pages/
|   |
│   ├── auth/
│   │   ├── login.php          # Connexion utilisateur
│   │   └── register.php       # Inscription utilisateur
|   |
│   ├── user/
│   │   ├── profil.php         # Mon profil
│   │   ├── mes-annonces.php   # Mes annonces
│   │   └── mes-favoris.php    # Mes favoris
|   |
│   ├── annonces/
│   │   ├── index.php          # Liste toutes les annonces (page d'accueil des annonces)
│   │   ├── create.php         # Créer une annonce
│   │   ├── view.php           # Voir une annonce
│   │   └── edit.php           # Modifier/supprimer une annonce
|   |
│   └── admin/
│       ├── users.php          # Gérer les utilisateurs connecté
│       └── dashboard.php      # Stats admin (action réservé à l'admin)
|
├── index.php                  # Page d'acceul du site et de redirection à celle des annonces
├── logout.php                 # Déconnexion 
├── .gitignore                 # Ignore les fichiers et dossiers contenant des données sensible comme database.db et /config/db.php. C'est une sécurité
└── README.md                  # Instructions d'installation du repository

