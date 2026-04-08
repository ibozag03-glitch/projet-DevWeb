<?php
session_start();
require_once '../../config/dataBase.php';

// 🔥 Récupération des annonces depuis la BDD
$sqlRecuperationAnnonce = "SELECT * FROM annonce ORDER BY date_creation DESC";
$resultRecuperationAnnonce = mysqli_query($dataBaseConnection,$sqlRecuperationAnnonce);

$dbAnnonces = [];
if($resultRecuperationAnnonce && mysqli_num_rows($resultRecuperationAnnonce) > 0){
    while($row = mysqli_fetch_assoc($resultRecuperationAnnonce)){
        $dbAnnonces[] = $row;
    }
}

// 🔥 Adapter format BDD → front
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
        'prix_label' => $a['prix'] ? $a['prix'].' €' : 'Gratuit'
    ];
}, $dbAnnonces);

// 🔥 Mock annonces originales (à conserver)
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

// 🔥 Fusion BDD + mocks
$allAnnonces = array_merge($dbFormatted, $mockAnnonces);

// 🔥 Indexer toutes les annonces par ID
$annoncesById = [];
foreach($allAnnonces as $a){
    $annoncesById[$a['id_annonce']] = $a;
}

// 🔥 Récupérer l'annonce via ?id=
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$annonce = $annoncesById[$id] ?? null;

// 🔥 FIX : corriger les annonces non trouvées (string/int mismatch)
if(!$annonce && isset($_GET['id'])){
    foreach($allAnnonces as $a){
        if(strval($a['id_annonce']) === strval($_GET['id'])){
            $annonce = $a;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<?php include '../../includes/header.php'; ?>
<title>Voir l'annonce</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.favoris-badge { display:inline-flex; align-items:center; cursor:pointer; padding:0.3em 0.6em; border-radius:12px; background:#f0f0f0; gap:0.5em; font-size:0.9rem; }
.favoris-badge .heart { width:20px; height:20px; display:inline-block; background:url('data:image/svg+xml;utf8,<svg fill="none" stroke="%23ccc" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 21C12 21 1 12.5 5 6C7 3 12 5 12 5C12 5 17-1 19 6C23 12.5 12 21 12 21Z"/></svg>') no-repeat center; background-size:contain; }
.favoris-badge .heart.active { background:url('data:image/svg+xml;utf8,<svg fill="%23FF0000" stroke="%23FF0000" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 21C12 21 1 12.5 5 6C7 3 12 5 12 5C12 5 17-1 19 6C23 12.5 12 21 12 21Z"/></svg>') no-repeat center; background-size:contain; }
</style>
</head>
<body class="bg-light">
<div class="container py-5">

<?php if(!$annonce): ?>
    <div class="alert alert-warning">Annonce non trouvée.</div>
<?php else: ?>
    <div class="card shadow-sm">
        <img src="<?php echo $annonce['image']; ?>" class="card-img-top" style="height:300px; object-fit:cover;">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <?php
                $typeColor = match($annonce['type_transaction']){
                    'vente' => 'bg-dark text-white',
                    'echange' => 'bg-danger text-white',
                    'offre' => 'bg-primary text-white',
                    'demande' => 'bg-warning text-dark',
                    'don' => 'bg-success text-white',
                    default => 'bg-light text-dark',
                };
                $typeLabel = ucfirst($annonce['type_transaction']);
                ?>
                <span class="badge <?php echo $typeColor; ?>"><?php echo $typeLabel; ?></span>
                <span class="fw-bold"><?php echo $annonce['prix_label']; ?></span>
            </div>

            <h3><?php echo $annonce['titre']; ?></h3>
            <p><?php echo $annonce['description']; ?></p>

            <?php if($annonce['matiere']): ?>
                <p><strong>Matière :</strong> <?php echo $annonce['matiere']; ?></p>
            <?php endif; ?>
            <?php if($annonce['niveau']): ?>
                <p><strong>Niveau :</strong> <?php echo $annonce['niveau']; ?></p>
            <?php endif; ?>
            <?php if($annonce['etat']): ?>
                <p><strong>État :</strong> <?php echo $annonce['etat']; ?></p>
            <?php endif; ?>
            <p><strong>Par :</strong> <?php echo $annonce['vendeur']; ?></p>

            <div class="mb-3">
                <?php foreach(explode(',', $annonce['categorie']) as $cat): ?>
                    <span class="badge bg-light text-dark border"><?php echo ucfirst($cat); ?></span>
                <?php endforeach; ?>
            </div>

            <div class="d-flex gap-2">
                <a href="edit.php?id=<?php echo $annonce['id_annonce']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                <span class="favoris-badge" id="favoris-<?php echo $annonce['id_annonce']; ?>">
                    Favoris
                    <span class="heart"></span>
                </span>
                <a href="index.php" class="btn btn-sm btn-secondary">Retour aux annonces</a>
            </div>
        </div>
    </div>
<?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const fav = document.getElementById('favoris-<?php echo $annonce['id_annonce']; ?>');
    if(fav){
        const heart = fav.querySelector('.heart');
        fav.addEventListener('click', () => {
            heart.classList.toggle('active');
            console.log('Annonce ajoutée aux favoris : <?php echo $annonce['id_annonce']; ?>');
        });
    }
});
</script>
</body>
</html>