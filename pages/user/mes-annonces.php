<?php
session_start();// echo"SESSION: ";var_dump($_SESSION);echo"<br>";
include '../../config/database.php';

$userId = $_SESSION["id_users"]; //echo"userId: ";var_dump($userId);echo"<br>";

// Requète pour Récupérer toutes les colonnes de la tables annonces
$sqlRecuperationAnnonces = "SELECT * FROM annonce ORDER BY date_creation DESC";
$resultRecuperation = mysqli_query($dataBaseConnection,$sqlRecuperationAnnonces);

$dbAnnonces[] =  mysqli_fetch_assoc($resultRecuperation);

// if($resultRecuperation && mysqli_num_rows($resultRecuperation) > 0){
//     while($row = mysqli_fetch_assoc($resultRecuperation)){
//         $dbAnnonces[] = $row;
//     }
// }

// echo"<br> dbAnnonces: ";var_dump($dbAnnonces);echo"<br>";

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
        'prix_label' => $a['prix'] ? $a['prix'].' €' : 'Gratuit',
        'id_users' => $a['id_users']
    ];
}, $dbAnnonces);

// echo"<br> dbFormatted: ";var_dump($dbFormatted);echo"<br>";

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
        'prix_label' => '500 €',
        'id_users' => '1'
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
        'prix_label' => 'Échange',
        'id_users' => '2'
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
        'prix_label' => '120 €',
        'id_users' => '3'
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
        'prix_label' => '20 €/h',
        'id_users' => '4'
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
        'prix_label' => 'Négociable',
        'id_users' => '5'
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
        'prix_label' => 'Gratuit',
        'id_users' => '6'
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
        'prix_label' => 'Gratuit',
        'id_users' => '7'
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
        'prix_label' => 'Gratuit',
        'id_users' => '8'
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
        'prix_label' => 'À partir de 40 €',
        'id_users' => '9'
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
        'prix_label' => 'Budget 50 €',
        'id_users' => '10'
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
        'prix_label' => '25 € à 60 €',
        'id_users' => '11'
    ]
];

if(isset($_SESSION['id_users'])){
    // Récupération du type sélectionné pour filtrer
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

// Fusion BDD + mock
$allAnnonces = array_merge($dbFormatted, $mockAnnonces);

$annonces = $allAnnonces;

// echo"<br> allAnnonces: ";var_dump($allAnnonces);echo"<br>";

//  Index par ID
$annoncesById = [];
foreach($allAnnonces as $a){
    $annoncesById[] = $a;
}

//  récupération annonce
$id = $_GET['id'] ?? 0;
$annonce = $annoncesById[$id] ?? null;

// echo"<br> anonncesById: ";var_dump($annoncesById);echo"<br>";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes annonces</title>
</head>
<body>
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
        <?php  if(isset($_SESSION["login"])){ include '../../includes/header.php';} ?>
    </header><br>

    <div class="container py-5">

        <div class="mb-4">
            <h2 class="fw-bold">Mes annonces</h2>
            <p class="text-muted">Gérer et suivez vos publications</p>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
            <form method="get" class="flex-grow-1">
                <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? '') ?>" class="form-control rounded-pill" placeholder="🔍 Rechercher une annonce...">
            </form>
            <a href="../annonces/create.php" class="btn btn-dark rounded-pill px-4">+ Publier une annonce</a>
        </div>

        <div class="row g-4">
            <?php if($userId && isset($annonce['id_users']) && $userId == $annonce['id_users']): ?>
            <?php foreach($annonces as $a): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="<?php echo $a['image']; ?>" class="card-img-top" style="height:200px;object-fit:cover;">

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

                        <?php if((isset($a['matiere']) && $a['matiere'] !== '')): ?>
                            <p class="small mb-1"><strong>Matière :</strong> <?php echo $a['matiere']; ?></p>
                        <?php endif; ?>
                        <?php if(isset($a['niveau']) && $a['niveau'] !== ''): ?>
                            <p class="small mb-1"><strong>Niveau :</strong> <?php echo $a['niveau']; ?></p>
                        <?php endif; ?>
                        <?php if((isset($a['etat']) && $a['etat'] !== '')): ?>
                            <p class="small mb-1"><strong>État :</strong> <?php echo $a['etat']; ?></p>
                        <?php endif; ?>
                        <?php if(isset($a['vendeur']) && $a['vendeur'] !== ''): ?>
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
                            <a href="../annonces/view.php?id=<?php echo $a['id_annonce']; ?>" class="btn btn-sm btn-outline-dark">Voir</a>
                        </div>

                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>