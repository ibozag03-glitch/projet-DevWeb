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
    │   ├── images/                # Ce dossier contenir uniquement des fichiers images comme les logos, icônes, etc.(Si nécessaire pensez à rajouter un dossier vidéo)
    |   └── videos/                # Dossier contenant les videos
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
Nous devons, chacun de notre côté faire la page d'acceuil du projet. 
L'objectif est simple: faire une page d'acceuil plaisante suivant un model de design personnel 
qui montre comment chacun veux vois l'aspect externe du site. I
l faudra en premier lieu créer une Nav-bar cohérente qui reliera la page d'acceuil avec le login et le register.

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

# Troisièmes session de code répartition des taches
A commencer et terminer avant le mardi

L'objectif est claire, Respectrer strictement les consignes de la réalisation et teminer nos partie respective dans les temps indiqué. 
Tout utilisation "***magique***" de l'IA est refuser. 
Je ne refuse pas l'IA mais faite un travail cohérent, que vous pourrez expliquer et que chacun pourra comprendre.

Nous allons travail progressivement sur chaque élément de chaque dossier de l'arboréscence contenu dans le dossier *pages*.

Dossier 1: *authentification*;

Dossier 2: *admin*;

Dossier 3: *annonces*;

Dossier 4: *messages*;

Dossier 5: *users*;

Concernat la pages d'accueil
Nous allons garder la pages d'accueil faite par *Bel_vieee*. *ibozag* se chargera de toute les modifications de cette pages.

Dossier 1: ***authentification*** ( Tout le monde )

Chacun devra avvoir un login et un register fontionnelle dans ce dossier car à l'heure actuelle cette étapes est de loin la plus facile. 
Celui qui n'en a pas devra vite les faires. Ces fichiers devrons respecter les attentes demandé plus haut ainsi que les suivantes:
- Après s'être inscrit avec le register l'utilisateur devra être redirigé vers la page de login;
- Après s'être authentifié avec le login l'utilisateur devra être redirgé vers la page d'accueil;

Dossier 2: ***admin*** ( par *bvbrey* )

- Dans le ficher **users.php** il devra y avoir la liste de tout les utilisateurs qui s'inscrivent à partir du register.php.

- Dans le fichier **dashboard.php** il y aura la liste des utilisateur du fichier **users.php** mais aussi 
la possibilité à l'administrateur de pouvoir modifier les niveaux d'accès de chaque utilisateur connecter. 
L'administrateur pourra également supprimer les utilisateurs présent dans cette liste et les expulser du site.

Dossier 3: ***annonces*** ( par *Bel_vieee* )

- Dans le fichier **index.php** il faudra concevoir la pages d'accueil des annonces de tout les produit disponible sue le site.

- Dans le ficier **create.php** il faudra permettre à l'utilisateur de créer une annonces selon le type de produit qu'il souhaite présenter.

- Dans le fichier **edit.php** il faudra permettre à l'utilisateur de modifier ses différentes annonces. 
Il devra pouvoir supprimer une annonce faite et rajouter une section à son annonce. En gros la styliser à souhait.

- Dans le fichier **view.php** il faudra permettre à l'utilisateur de voir en détails les annonces qu'il selectionne et 
lui permettre de pouvoir les ajouter à ses favoris ( les ajouter dans le fichier **mes-favoris.php** situer dans le dossier ***user*** ).

**NB:** Toutes ces action devrons être relié à la page d'accueil des annonces. En un clique l'utilisateur pourra accéder à chacune d'elles.

Dossier 4: ***messages*** ( par *Kenyone8* )

- Dans le fichier **index.php** il faudra concevoir la pages d'accueil de toute les discussions dans lesquelles l'utilisateur participe. 
Cette page devra afficher une section "inbox" ( entre acheteur et vendeur ) et une section "chat" ( entre tout ceux connecté au site ).

- Dans le fichier **conversation.php** il faudra gérer les messages échanger entre acheteur et vendeur

- Dans le ficher **notification.php** il faudra gérer l'arriver de toute les notifications pour chaque messages reçut partout où l'utilisateur participe au discussion.

- le fihier **send.php** devra contenir les messages envoyé. Ce fichier n'est pas une priorité. Il ne faut pas y toucher.

**NB:** Toutes ces actions devrons être accessibles depuis la page d'accueil des discussions.

Dossier 5: **user** ( par *ibozag* )

- Dans le fichier **profil.php** il faudra permettre à l'utilisateur de pouvoir gérer/modifier ses information personnelle.

- Le fichier **mes-favoris.php** devra permettre à l'utilisateur d'enregistrer les annonces et 
informations qui lui plaisent en les sauvegardant dans une sections qui les affichera toutes. Il pourra également supprimer tout ce qu'il mettra en favoris.

- Le fichier **mes-annonces.php** devra permettre à l'utilisateur de voir toutes les annonces qu'il à publié. 
partir de ce fichier il pourra avoir accès aux fichiers  **create.php**, **edit.php** et **view.php**.

À présent chacun sait quoi faire. Chaque dossier contient au moins trois (3) fichiers donc chacun devra avoir entièrement terminé au moins un avant la prochaine rencontre.

En ce qui concerne l'ajout de fonctionnalité, de stylisation ou encore de fichier images/vidéos il y'a déjà des dossiers et fichier préalablement conçut pour cette effet. 
Consultez l'arboréscence du projet ou demandé à **ibozag**.

### Rappel de la section pour l'ajout de fonctionnalité et/ou des fichiers images/vidéos

    projet-DevWeb/
    ├── assets/
    │   ├── css/
    │   │   └── style.css          # Styles perso + Bootstrap ce fichier contiendra tout les caractères de style du projet
    │   ├── js/
    │   │   └── app.js             # JavaScript ce fichier contiendra toute les actions et fonctionalitées du site nécéssitant l'utilisation de la balise "<script>"
    │   ├── images/                # Ce dossier devra contenir uniquement des fichiers images comme les logos, icônes, etc.(Si nécessaire pensez à rajouter un dossier vidéo)
    |   └── videos/                # Dossier contenant les videos
    |
    └── includes/
        ├── header.php             # Navbar + menu (commun à toutes les pages)
        ├── footer.php             # Pied de page (Contenant les liens et mentions légales)
        └── functions.php          # Fonctions communes (upload image, etc.)

Encore un rappel car c'est très important; **pas d'utilisation *magique* de l'IA.**

Par utilisation *magique* je veux dire qu'il ne faut pas qu'elle fasse le travail à votre place 
en fournissant du code que vous ne comprenez pas  zet que vous allez galérez à réutiliser.
D'accord de l'utiliser mais il faut comprendre comment le code fournit marche, 
vérifier si il est adapté au projet et savoir résoudre par vous même les erreurs qui surviennent.
Pour vous aider vous pouvez consulter les documentations suivante:

- Pour PHP: [PHP Documentation](https://www.php.net/docs.php)
- Pour HTML/CSS/JavaScript: [developer mozilla](https://developer.mozilla.org/fr/)

C'est lorsque vous ne trouver pas de réponse avec ces documentations que l'IA peut intervenir mais pas trop non plus.
Pas de copier coller vide de sens.

Merci de Bien respecter les consignes et en cas de soucis, d'inquiétude ou de besoin de revue de code prennez contact avec *ibozag*.

NB: les liens Bootstrap à utiliser sont déjà dans les fichiers conserné. A nous de les styliser avec la documentation du site [Bootstrap](https://getbootstrap.com/)