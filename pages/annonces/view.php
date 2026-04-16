<?php
session_start();
require_once '../../config/dataBase.php';

//  UTILISATEUR CONNECTÉ
$currentUserId = $_SESSION['id_users'] ?? null;

//  Récupération des annonces depuis la BDD
$sqlRecuperationAnnonce = "SELECT * FROM annonce ORDER BY date_creation DESC";
$resultRecuperationAnnonce = mysqli_query($dataBaseConnection,$sqlRecuperationAnnonce);

$dbAnnonces = [];
if($resultRecuperationAnnonce && mysqli_num_rows($resultRecuperationAnnonce) > 0){
    while($row = mysqli_fetch_assoc($resultRecuperationAnnonce)){
        $dbAnnonces[] = $row;
    }
}

//  Adapter format BDD → front
$dbFormatted = array_map(function($a){
    return [
        'id_annonce' => intval($a['id_annonce']),
        'titre' => $a['titre'],
        'description' => $a['description'],
        'prix' => $a['prix'],
        'categorie' => $a['categorie'],
        'image' => $a['image'],
        'type_transaction' => $a['type_transaction'] ?? 'vente',
        'etat' => $a['etat'] ?? '',
        'vendeur' => $a['vendeur'] ?? 'Utilisateur',
        'matiere' => $a['matiere'] ?? null,
        'niveau' => $a['niveau'] ?? null,
        'contact_label' => $a['contact_label'] ?? 'Contacter',
        'prix_label' => $a['prix'] ? $a['prix'].' €' : 'Gratuit',
        'id_users' => $a['id_users'] ?? null
    ];
}, $dbAnnonces);

// Mock annonces originales 
$mockAnnonces = [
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
        'prix_label' => '460 €',
        'id_users' => 1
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
        'id_users' => 2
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
        'id_users' => 3
    ],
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
        'id_users' => 4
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
        'id_users' => 5
    ],
    [
        'id_annonce' => 6,
        'titre' => 'Calculatrice scientifique',
        'description' => 'Casio graphe 35+, plus besoin pour mes études.',
        'prix' => 0,
        'categorie' => 'service,educatif',
        'image' => '../../assets/images/calculatrice.jpg',
        'type_transaction' => 'don',
        'vendeur' => 'Dominique R.',
        'contact_label' => 'contacter',
        'prix_label' => 'Gratuit',
        'id_users' => 6
    ],
    [
        'id_annonce' => 7,
        'titre' => 'Notes de cours droit L2',
        'description' => 'Ensemble de mes cours, mes notes de cours de L2 droit bien organisé.',
        'prix' => 0,
        'categorie' => 'service,educatif',
        'image' => '../../assets/images/notes_droit.jpg',
        'type_transaction' => 'don',
        'vendeur' => 'Yann C.',
        'contact_label' => 'contacter',
        'prix_label' => 'Gratuit',
        'id_users' => 7
    ],
    [
        'id_annonce' => 8,
        'titre' => 'Livre de cours économie L1',
        'description' => 'Donne mes livres de cours d\'éco de L1, bon état.',
        'prix' => 0,
        'categorie' => 'service,educatif',
        'image' => '../../assets/images/livre_eco.jpg',
        'type_transaction' => 'don',
        'vendeur' => 'Ismael G.',
        'contact_label' => 'contacter',
        'prix_label' => 'Gratuit',
        'id_users' => 8
    ],
    [
        'id_annonce' => 9,
        'titre' => 'Tresse africaine',
        'description' => 'Je fais des box, braids, twist et cornrows.',
        'prix' => 40,
        'categorie' => 'service,coiffure',
        'image' => '../../assets/images/braid.jpg',
        'type_transaction' => 'offre',
        'vendeur' => 'Aminata S',
        'contact_label' => 'Contacter',
        'prix_label' => 'À partir de 40 €',
        'id_users' => 9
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
        'id_users' => 10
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
        'id_users' => 11
    ]
];

//  Fusion BDD + mocks
$allAnnonces = array_merge($dbFormatted, $mockAnnonces);

//  Index par ID
$annoncesById = [];
foreach($allAnnonces as $a){
    $annoncesById[$a['id_annonce']] = $a;
}

//  récupération annonce
$id = $_GET['id'] ?? 0;
$annonce = $annoncesById[$id] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voir l'annonce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .favoris-badge {
            display:inline-flex;
            align-items:center;
            cursor:pointer;
            padding:0.3em 0.6em;
            border-radius:12px;
            background:#f0f0f0;
            gap:0.5em;
            font-size:0.9rem;
        }
        .favoris-badge .heart {
            width:20px;
            height:20px;
            display:inline-block;
            background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' stroke='%23999' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpath d='M12 21C12 21 1 12.5 5 6C7 3 12 5 12 5C12 5 17-1 19 6C23 12.5 12 21 12 21Z'/%3E%3C/svg%3E") no-repeat center;
            background-size:contain;
        }
        .favoris-badge .heart.active {
            background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23ff0000' stroke='%23ff0000' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpath d='M12 21C12 21 1 12.5 5 6C7 3 12 5 12 5C12 5 17-1 19 6C23 12.5 12 21 12 21Z'/%3E%3C/svg%3E") no-repeat center;
            background-size:contain;
        }

        #toast {
            position: fixed;
            top: 95px;
            right: 290px;
            background: #dc3545;
            color: white;
            padding: 12px 18px;
            border-radius: 10px;
            display: none;
            z-index: 9999;
        }
    </style>
</head>

<body class="bg-light">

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

    <div id="toast"></div>
    <div class="container py-5">

        <?php if(!$annonce): ?>
            <div class="alert alert-warning">Annonce non trouvée.</div>
        <?php else: ?>

            <div class="card shadow-sm">
                <div style="position:relative; height:300px; overflow:hidden;">

                    <!-- IMAGE DE FOND FLOUTÉE -->
                    <img src="<?php echo $annonce['image']; ?>"
                        style="position:absolute; width:100%; height:100%; object-fit:cover; filter:blur(20px) scale(1.2);">

                    <!-- IMAGE PRINCIPALE -->
                    <img src="<?php echo $annonce['image']; ?>"
                        style="position:relative; height:100%; width:100%; object-fit:contain; z-index:2;">
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-dark text-white">
                            <?php echo ucfirst($annonce['type_transaction']); ?>
                        </span>
                        <span class="fw-bold"><?php echo $annonce['prix_label']; ?></span>
                    </div>

                    <h3><?php echo $annonce['titre']; ?></h3>
                    <p><?php echo $annonce['description']; ?></p>

                    <?php if(isset($annonce['matiere']) && $annonce['matiere'] !== ''): ?>
                        <p><strong>Matière :</strong> <?php echo $annonce['matiere']; ?></p>
                    <?php endif; ?>
                    <?php if(isset($annonce['niveau']) && $annonce['niveau'] !== ''): ?>
                        <p><strong>Niveau :</strong> <?php echo $annonce['niveau']; ?></p>
                    <?php endif; ?>
                    <?php if(isset($annonce['etat']) && $annonce['etat'] !== ''): ?>
                        <p><strong>État :</strong> <?php echo $annonce['etat']; ?></p>
                    <?php endif; ?>

                    <p><strong>Par :</strong> <?php echo $annonce['vendeur'] ?? ''; ?></p>

                    <div class="d-flex gap-2">

                        <!-- MODIFIER (LOGIQUE AJOUTÉE) -->
                        <?php if($currentUserId && isset($annonce['id_users']) && $currentUserId == $annonce['id_users']): ?>
                            <a href="edit.php?id=<?php echo $annonce['id_annonce']; ?>" class="btn btn-sm btn-warning">
                                Modifier
                            </a>
                        <?php else: ?>
                            <button class="btn btn-sm btn-warning" onclick="showError()">
                                Modifier
                            </button>
                        <?php endif; ?>

                        <form action="../user/mes-favoris.php" method="POST">
                            <input type="hidden" name="id_annonce" value="<?php echo $annonce['id_annonce']; ?>">
                            <button class="btn btn-outline-danger favoris-badge" type="submit" id="favoris-<?php echo $annonce['id_annonce']; ?>">
                                Favoris <i class="fa-regular fa-heart"></i>
                            </button>
                        </form>

                        <a href="index.php" class="btn btn-sm btn-secondary">Retour aux annonces</a>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    </div>

    <script>
        function showError(){
            const toast = document.getElementById("toast");
            toast.innerText = "Vous ne pouvez pas modifier cette annonce, elle n'est pas la vôtre.";
            toast.style.display = "block";

            setTimeout(() => {
                toast.style.display = "none";
            }, 3000);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const fav = document.getElementById('favoris-<?php echo $annonce['id_annonce'] ?? 0; ?>');
            if(fav){
                const heart = fav.querySelector('.heart');
                fav.addEventListener('click', () => {
                    heart.classList.toggle('active');
                });
            }
        });
    </script>

</body>
</html>