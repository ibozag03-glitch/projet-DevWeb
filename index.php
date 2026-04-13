<?php
session_start();

require_once 'config/dataBase.php';

// Requète pour Récupérer toutes les colonnes de la tables annonces
$sqlRecuperationAnnonces = "SELECT * FROM annonce ORDER BY date_creation DESC";
$resultRecuperation = mysqli_query($dataBaseConnection,$sqlRecuperationAnnonces);

$dbAnnonces = [];

if($resultRecuperation && mysqli_num_rows($resultRecuperation) > 0){
    while($row = mysqli_fetch_assoc($resultRecuperation)){
        $dbAnnonces[] = $row;
    }
}

// Adapter format BDD → format front
$dbFormatted = array_map(function($a){
    return [
        'id_annonce' => $a['id_annonce'],
        'titre' => $a['titre'],
        'description' => $a['description'],
        'prix' => $a['prix'],
        'categorie' => $a['categorie'],
        'image' => $a['image'],
        'type_transaction' => $a['type_transaction'],
        'etat' => $a['etat'],
        'vendeur' => $a['vendeur'] ?? 'Utilisateur',
        'matiere' => $a['matiere'] ?? null,
        'niveau' => $a['niveau'] ?? null,
        'contact_label' => 'Contacter',
        'prix_label' => $a['prix'] ? $a['prix'].' €' : 'Gratuit'
    ];
}, $dbAnnonces);

// 🔥 Mock annonces originales (11 annonces exactes)
$mockAnnonces = [
    // ------------------- MATERIEL -------------------
    [
        'id_annonce' => 1,
        'titre' => 'PlayStation 5',
        'description' => 'PS5 en excellent état, avec deux manettes et trois jeux. Utilisée 6 mois.',
        'prix' => 500,
        'categorie' => 'materiel,tech',
        'image' => '../../assets/images/ps5.webp',
        'type_transaction' => 'vente',
        'etat' => 'Très bon état',
        'vendeur' => 'Kevin R',
        'contact_label' => 'Contacter',
        'prix_label' => '500 €'
    ],
    [
        'id_annonce' => 2,
        'titre' => 'Clavier mécanique',
        'description' => 'Clavier mécanique gaming RGB. Cherche à échanger contre souris gaming.',
        'prix' => 0,
        'categorie' => 'materiel,tech',
        'image' => '../../assets/images/clavier.jpg',
        'type_transaction' => 'echange',
        'etat' => 'Bon état',
        'vendeur' => 'Nathan P',
        'contact_label' => 'Contacter',
        'prix_label' => 'Échange'
    ],
    [
        'id_annonce' => 3,
        'titre' => 'Casque Gaming HyperX',
        'description' => 'HyperX Cloud 2, son surround 7.1, micro amovible, comme neuf.',
        'prix' => 120,
        'categorie' => 'materiel,tech',
        'image' => '../../assets/images/casque.jpeg',
        'type_transaction' => 'vente',
        'etat' => 'Excellent',
        'vendeur' => 'Julie B',
        'contact_label' => 'Contacter',
        'prix_label' => '120 €'
    ],

    // ------------------- SERVICES -------------------
    [
        'id_annonce' => 4,
        'titre' => 'Anglais - Préparation TOEIC',
        'description' => 'Cours d\'anglais pour préparation TOEIC et TOEFL. Score 950 au TOEIC.',
        'prix' => 20,
        'categorie' => 'service,educatif',
        'image' => '../../assets/images/anglais.jpg',
        'type_transaction' => 'offre',
        'vendeur' => 'Alex K',
        'matiere' => 'Langue',
        'niveau' => 'Tous niveaux',
        'contact_label' => 'Contacter',
        'prix_label' => '20 €/h'
    ],
    [
        'id_annonce' => 5,
        'titre' => 'Cours de Physique',
        'description' => 'Besoin d\'aide en physique quantique et mécanique pour préparer mes partiels.',
        'prix' => 0,
        'categorie' => 'service,educatif',
        'image' => '../../assets/images/physique.jpg',
        'type_transaction' => 'demande',
        'vendeur' => 'Marie L',
        'matiere' => 'Physique',
        'niveau' => 'L3',
        'contact_label' => 'Contacter',
        'prix_label' => 'Négociable'
    ],

    // ------------------- DONS -------------------
    [
        'id_annonce' => 6,
        'titre' => 'Calculatrice scientifique',
        'description' => 'Casio graphe 35+, plus besoin pour mes études.',
        'prix' => 0,
        'categorie' => 'service,educatif',
        'image' => '../../assets/images/calculatrice.jpg',
        'type_transaction' => 'don',
        'contact_label' => 'Je suis intéressé',
        'prix_label' => 'Gratuit'
    ],
    [
        'id_annonce' => 7,
        'titre' => 'Notes de cours droit L2',
        'description' => 'Ensemble de mes cours, mes notes de cours de L2 droit bien organisé.',
        'prix' => 0,
        'categorie' => 'service,educatif',
        'image' => '../../assets/images/notes_droit.jpg',
        'type_transaction' => 'don',
        'contact_label' => 'Je suis intéressé',
        'prix_label' => 'Gratuit'
    ],
    [
        'id_annonce' => 8,
        'titre' => 'Livre de cours économie L1',
        'description' => 'Donne mes livres de cours d\'éco de L1, bon état.',
        'prix' => 0,
        'categorie' => 'service,educatif',
        'image' => '../../assets/images/livre_eco.jpg',
        'type_transaction' => 'don',
        'contact_label' => 'Je suis intéressé',
        'prix_label' => 'Gratuit'
    ],

    // ------------------- COIFFURE -------------------
    [
        'id_annonce' => 9,
        'titre' => 'Tresse africaine',
        'description' => 'Je fais des box, braids, twist et cornrows.',
        'prix' => 40,
        'categorie' => 'service,coiffure',
        'image' => '../../assets/images/tresse.jpg',
        'type_transaction' => 'offre',
        'vendeur' => 'Aminata S',
        'contact_label' => 'Contacter',
        'prix_label' => 'À partir de 40 €'
    ],
    [
        'id_annonce' => 10,
        'titre' => 'Cherche coiffeur vanille',
        'description' => 'Je cherche quelqu\'un qui sait faire des vanilles longues, moyennes.',
        'prix' => 50,
        'categorie' => 'service,coiffure',
        'image' => '../../assets/images/vanille.jpg',
        'type_transaction' => 'demande',
        'vendeur' => 'Yasmine B',
        'contact_label' => 'Contacter',
        'prix_label' => 'Budget 50 €'
    ],
    [
        'id_annonce' => 11,
        'titre' => 'Coupe et coloration',
        'description' => 'Étudiante en coiffure, propose coupe et coloration après étudiant.',
        'prix' => 25,
        'categorie' => 'service,coiffure',
        'image' => '../../assets/images/coupe_coloration.jpg',
        'type_transaction' => 'offre',
        'vendeur' => 'Ilia M',
        'contact_label' => 'Contacter',
        'prix_label' => '25 € à 60 €'
    ]
];

if(isset($_SESSION['Login'])){
    // 🔥 Récupère le type sélectionné pour filtrer
    $selectedType = isset($_GET['type']) ? $_GET['type'] : '';
    $search = isset($_GET['search']) ? strtolower($_GET['search']) : '';
    
    if($search){
        $annonces = array_filter($annonces, function($a) use ($search){
            return str_contains(strtolower($a['titre']), $search)
                || str_contains(strtolower($a['description']), $search)
                || (isset($a['vendeur']) && str_contains(strtolower($a['vendeur']), $search));
        });
    }
}

// 🔥 Fusion BDD + mock
$allAnnonces = array_merge($dbFormatted, $mockAnnonces);

$annonces = $allAnnonces;

?>
        
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<<<<<<< HEAD
    <link rel="stylesheet" href="http://localhost/projet-DevWeb/assets/css/style.css">
=======
    <link rel="stylesheet" href="http://192.168.1.190/projet-DevWeb/assets/css/style.css">
>>>>>>> 7a1965a03b34ac241c7fb95720cdde138f023f82
    <title>Page d'acceuil</title>
</head>
<body class="bodyIndex">
<!-- Contenu header -->
    <header class="sticky-top">
        <?php if(!isset($_SESSION["login"])):?>
            <nav class="navbar navbar-expand-lg bg-body-tertiary px-5 sticky-top" data-bs-theme="dark"">
                <div class="container-fluid mx-5">
                    <a class="navbar-brand" href="#">FindIt</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Annonces</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Messagerie</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Àpropos</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        <?php endif; ?>
        <?php  if(isset($_SESSION["login"])){ include 'includes/header.php';} ?>
    </header><br>
<!-- Contenue principale -->
    <main style="width: 80%; margin:auto;">
    <!-- Section Présentation !login -->
        <?php if(!isset($_SESSION["login"])): ?>
            <section id="Accueil">
                <div class="text-center">
                    <h1 class="display-4">Bienvenue sur FindIt</h1>
                    <p class="lead">Publiez, découvrez et échangez des annonces facilement</p>
                    <div>
<<<<<<< HEAD
                        <a class="btn btn-success" href="http://localhost/projet-DevWeb/pages/authentification/register.php">Inscription</a>
                        <a class="btn btn-outline-primary" href="http://localhost/projet-DevWeb/pages/authentification/login.php">Connexion</a>
=======
                        <a class="btn btn-success" href="http://192.168.1.190/projet-DevWeb/pages/authentification/register.php">Inscription</a>
                        <a class="btn btn-outline-primary" href="http://192.168.1.190/projet-DevWeb/pages/authentification/login.php">Connexion</a>
>>>>>>> 7a1965a03b34ac241c7fb95720cdde138f023f82
                    </div>
                </div>
            </section>
        <?php endif;?>
    <!-- Section Presentation Login -->
        <?php if(isset($_SESSION["login"])): ?>
            <section class="d-grid">
                <div class="border border-dark overflow-hidden text-center" style="width:10%; height:auto;">
<<<<<<< HEAD
                    <img src="http://localhost/projet-DevWeb/assets/images/logo.png" alt="Logo" title="Logo FindIt" style="width:100%;">
=======
                    <img src="http://192.168.1.190/projet-DevWeb/assets/images/logo.png" alt="Logo" title="Logo FindIt" style="width:100%;">
>>>>>>> 7a1965a03b34ac241c7fb95720cdde138f023f82
                </div>
            </section>
        <?php endif; ?>
        <hr>
    <!-- Section des Annonces -->
        <div class="mb-4">
            <h2 class="fw-bold ps-3"> Nos Annonces</h2>
            <p class="text-muted ps-3">Découvrez les services et objets proposés par la communauté étudiante</p>
            <ul class="nav nav-underline mb-4 d-flex justify-content-end">
                <li class="nav-item">
                    <a class="icon-link icon-link-hover" href="pages/annonces/index.php">Plus d'annonce 
                        <svg xmlns="http://www.w3.org/2000/svg" class="bi" viewBox="0 0 16 16" aria-hidden="true">
                            <path d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                        </svg>
                    </a>
                </li>
            </ul>
        </div>
        <div class="row g-4">
            <?php foreach($annonces as $a): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="assets/images/<?php echo $a['image']; ?>" class="card-img-top" style="height:200px;object-fit:cover;">
                    <div class="card-body d-flex flex-column">
                        <!-- TYPE / PRIX -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge card-badge <?php 
                                switch($a['type_transaction']){
                                    case 'vente': echo 'bg-dark text-white'; break;
                                    case 'echange': echo 'bg-danger text-white'; break;
                                    case 'offre': echo 'bg-primary text-white'; break;
                                    case 'demande': echo 'bg-warning text-dark'; break;
                                    case 'don': echo 'bg-success text-white'; break;
                                    default: echo 'bg-light text-dark'; break;
                                }
                            ?>">
                                <?php 
                                    switch($a['type_transaction']){
                                        case 'vente': echo 'Vente'; break;
                                        case 'echange': echo 'Échange'; break;
                                        case 'offre': echo 'Offre'; break;
                                        case 'demande': echo 'Demande'; break;
                                        case 'don': echo 'Don'; break;
                                        default: echo ucfirst($a['type_transaction']); break;
                                    }
                                ?>
                            </span>
                            <span class="fw-bold"><?php echo $a['prix_label'] ?? ''; ?></span>
                        </div>

                        <h5 class="fw-semibold"><?php echo $a['titre']; ?></h5>
                        <p class="text-muted small"><?php echo $a['description']; ?></p>

                        <?php if(isset($a['matiere']) && $a['matiere']): ?>
                            <p class="small mb-1"><strong>Matière :</strong> <?php echo $a['matiere']; ?></p>
                        <?php endif; ?>
                        <?php if(isset($a['niveau']) && $a['niveau']): ?>
                            <p class="small mb-1"><strong>Niveau :</strong> <?php echo $a['niveau']; ?></p>
                        <?php endif; ?>
                        <?php if(isset($a['etat']) && $a['etat']): ?>
                            <p class="small mb-1"><strong>État :</strong> <?php echo $a['etat']; ?></p>
                        <?php endif; ?>
                        <?php if(isset($a['vendeur']) && $a['vendeur']): ?>
                            <p class="small mb-2"><strong>Par :</strong> <?php echo $a['vendeur']; ?></p>
                        <?php endif; ?>

                        <div class="mb-2">
                            <?php foreach(explode(',', $a['categorie']) as $cat): ?>
                                <span class="badge bg-light text-dark border"><?php echo ucfirst($cat); ?></span>
                            <?php endforeach; ?>
                        </div>

                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <button class="btn btn-sm btn-outline-primary">
                                <?php echo $a['contact_label'] ?? 'Contacter'; ?>
                            </button>
<<<<<<< HEAD
                            <a href="http://localhost/projet-DevWeb/pages/annonces/view.php?id=<?php echo $a['id_annonce']; ?>" class="btn btn-sm btn-outline-dark">Voir</a>
=======
                            <a href="http://192.168.1.190/projet-DevWeb/pages/annonces/view.php?id=<?php echo $a['id_annonce']; ?>" class="btn btn-sm btn-outline-dark">Voir</a>
>>>>>>> 7a1965a03b34ac241c7fb95720cdde138f023f82
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <hr>
    <!-- Section À propos --> 
        <?php if(!isset($_SESSION["login"])):?>
        <section class="row border m-auto d-grid overflow-hidden border-dark">
            <div class="d-flex align-items-center gap-5 col">
                <div class="col-5 ms-2">
                    <h1>À propos de FindIt</h1>
                    <p>Nous sommes une équipe passionnée dédiée à créer des solutions innovantes qui transforment la façon dont vous travaillez. 
                        Notre mission est de vous fournir les meilleurs outils pour réussir.</p>
                    <p class="">
                        <ul>
                            <li>✅Lorem ipsum dolor, sit amet consectetur adipisicing elit.</li>
                            <li>✅Lorem ipsum dolor, sit amet consectetur adipisicing elit.</li>
                            <li>✅Lorem ipsum dolor, sit amet consectetur adipisicing elit.</li>
                            <li>✅Lorem ipsum dolor, sit amet consectetur adipisicing elit.</li>
                        </ul>
                    </p>
                    <a class="btn btn-outline-dark text-start mb-2" href="#">Découvrir nos services</a>
                </div>
                <div class="">
<<<<<<< HEAD
                    <img class="col-5 card mx-auto shadow rounded"  src="http://localhost/projet-DevWeb/assets/images/FindIt.-logo.png">
=======
                    <img class="col-5 card mx-auto shadow rounded"  src="http://192.168.1.190/projet-DevWeb/assets/images/FindIt.-logo.png">
>>>>>>> 7a1965a03b34ac241c7fb95720cdde138f023f82
                </div>
            </div> 
        </section>
        <hr><?php endif; ?>
    <!-- Section affichage des produits -->
        <section  class="row p-4 gap-4 m-4 d-grid" id="produits">
                <div class="border d-flex align-items-center d-grid gap-3 p-4 overflow-hidden divProduit">
                    <span class="border produit display-5">PRODUIT1</span>
                    <span class="border produit display-5">PRODUIT2</span>
                    <span class="border produit display-5">PRODUIT3</span>
                    <span class="border produit display-5">PRODUIT4</span>
                    <span class="border produit display-5">PRODUIT5</span>
                    <span class="border produit display-5">PRODUIT1</span>
                    <span class="border produit display-5">PRODUIT2</span>
                    <span class="border produit display-5">PRODUIT3</span>
                    <span class="border produit display-5">PRODUIT4</span>
                    <span class="border produit display-5">PRODUIT5</span>
                </div>
        </section>
    </main>
<!-- Contenu footer -->
    <footer class="border">
        <?php include 'includes/footer.php'; ?>
    </footer>
</body>
<<<<<<< HEAD
</html>
=======
</html>
>>>>>>> 7a1965a03b34ac241c7fb95720cdde138f023f82
