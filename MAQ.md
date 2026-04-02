Hello guys !

Voici l'arboréscence du projet qui montre la localisation de chaque dossiers et fichiers
Elle se présente aussi ainsi dans le repository (sur le site de Github).

# Arboréscence du projet
    projet-DevWeb/
    ├── config/
    │   └── dataBase.php           # Connexion à la BDD (partagé à tout les fichié nécéssitant une connexion à la BDD)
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
    │   ├── authentification/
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
    |   ├── messages/
    |   │   ├── index.php          # Inbox utilisateur (conversations)
    |   │   ├── conversation.php   # discussion privé entre vendeur et acheteur
    |   │   ├── send.php           # Envoi de message
    |   │   └── notification.php   # Section pour rester à jour sur les nouveauté
    |   |
    │   └── admin/
    │       ├── users.php          # Gérer les utilisateurs connecté
    │       └── dashboard.php      # Stats admin (action réservé à l'admin)
    |
    ├── index.php                  # Page d'acceuil du site
    ├── logout.php                 # Déconnexion
    ├── .gitignore                 # Ignore les fichiers et dossiers contenant des données sensible comme database.db et /config/db.php. C'est une sécurité
    └── README.md                  # Instructions d'installation du repository

# Explication de création de branche
Tout les travaux que nous effectuerons chacun de notre côté devrons être réalisé dans nos "branch" respective.
Comment accéder à nos branche respective ? C'est simple, Suivons tous les instructions.

1. Cliquer en bas à gauche de la fenètre de VScode où il est écrit main
2. Une mini-fenètre s'ouvrira et il faudra cliquer sur "create new branch from..."
3. La mini-fenètre reste ouverte et il faudra cliquer sur "origin/main"
4. Entrer le nom de la branch ( de préférence votre pseudo Github ) puis cliquer sur entrer
5. Une fois la "branch" créée, il faudra ouvrir le "Source control" sur la barre vertical gauche ( Crtl+Shift+G )
6. Une fois ouvert, cliquer sur le petit nuage où il est marquer "Publish Branch..." pour charger la branche sur le repository
7. Après le chargement terminé, cliquer la 1ère flèche descendante marquer "Fetch From All Remotes"

Félicitations à nous, nous pouvons commencer à coder !!!

NB: pour sauvegarder nos modifications sur nos branche respectives il faut cliquer sur la flèche montante "Push"
    pour récupper les dernières modifications sur le main il faut cliquer sur la flèche déscendante "Pull"

# Première session de code
Nous devons chacun de notre coté aller dans le dossier "authentification" qui se trouve dans le dossier "pages".
Une fois à l'interieur il faudra accéder au fichier "login.php" et "register.php" que nous styliserons avec css et/ou Bootstrap en premier lieu.

Ensuite il faudra :
 - Pour le register.php:
    - faire un formulaire qui recupèrera le nom, le prenom, l'email, le mot de passe (mdp) et l'adresse des utilisateurs qui s'inscrivent.
    - faire un mdp_confirme (confirmation de mot de passe) et Hashé le mdp (le masqué)
    - envoyer l'ensemble des données récupérés ( nom, prenom, email, mdp_hashé, adresse ) dans la BDD
 - Pour le login.php:
    - faire un formulaire qui récupèrera l'email et le mdp de l'utilisateur qui souhaite se connecter
    - Vérifier dans la BDD l'existence de l'email et du mdp de l'utilisateur qui souhaite se connecter
    - démarrer une session propre à l'utilisateur si la vérification est un succès

# Deuxième session de code
Nous devons, chacun de notre côté faire la page d'acceuil du projet. L'objectif est simple: faire une page d'acceuil plaisante suivant un model de design personnel
qui montre comment chacun veux vois l'aspect externe du site. Il faudra en premier lieu créer une Nav-bar cohérente qui reliera la page d'acceuil avec le login et le register.

La page d'acceuil devra contenir obligatoirement les éléments suivant:
- Une barre de navigation proprement stylisé en armonie avec le site, qui reste fixé sur le top de la page tout au long du défillement;
- La barre de navigation devra contenir:
    - Le logo du site;
    - un lien de retour sur la page d'acceuil du site;
    - Un lien vers la page des annonces du site;
    - Un lien vers la page des messageries du site;
    - Une barre de recherche;
    - Une section de gestion de profil pour l'utilisateur (Consulter son profil/modifier ses infos personnel);
- Une section pour l'affichage des annonces;
- Une section pour l'affichage des différents produits que l'on peut retrouver sur le site;
- Une section qui présente le site en faisant sa description;
- Une section pour les "crédits" et droits (un footer);

NB: les liens Bootstrap à utiliser sont déjà dans les fichiers conserné. A nous de les styliser avec la documentation du site [Bootstrap](https://getbootstrap.com/)