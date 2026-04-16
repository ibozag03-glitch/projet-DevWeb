<?php 
session_start();
if(isset($_SESSION["login"])):
include '../../config/dataBase.php';
include '../../includes/header.php';

$userId = $_SESSION["id_users"];

//Insertion de l'annonce dans la table des favoris
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["id_annonce"])){

    //Récupération de l'id de l'utilisateur et l'id de l'annonce ajouté au favoris
    $id_annoce = $_POST["id_annonce"];

    //Requète d'insertion dans la table favoris
    $sqlInsertionFavoris = "INSERT IGNORE INTO favoris (id_users, id_annonce) VALUES ($userId, $id_annoce)";
    mysqli_query($dataBaseConnection, $sqlInsertionFavoris);
}

//Suppression de l'annonce de la table des favoris
if(isset($_GET["id_annonce"])){

    $id_annonce = $_GET["id_annonce"];
    $sqlDeleteFavoris = "DELETE FROM favoris WHERE id_annonce = $id_annonce AND id_users = $userId";
    mysqli_query($dataBaseConnection, $sqlDeleteFavoris);
}

//Récupration des caractéristiques de l'annonces selon l'utilisateur qui demande l'ajout
$sqlRecuperationFavoris = "SELECT a.id_annonce, a.titre, a.prix, a.etat, a.description, a.image, a.id_users, 
    a.categorie, a.type_transaction, a.vendeur, a.matiere, a.niveau FROM favoris f 
    JOIN annonce a ON f.id_annonce = a.id_annonce JOIN users u ON f.id_users = u.id_users WHERE u.id_users = $userId";
$resultRecuperationFavoris = mysqli_query($dataBaseConnection, $sqlRecuperationFavoris);
$allFavoris = mysqli_fetch_all($resultRecuperationFavoris, MYSQLI_ASSOC);

// Recherche dans les favoris
$search = isset($_GET['search']) ? strtolower($_GET['search']) : '';
$favoris = $allFavoris;

if ($search !== '') {
    $favoris = array_filter($allFavoris, function($annonce) use ($search) {
        return stripos($annonce['titre'], $search) !== false
            || stripos($annonce['description'], $search) !== false
            || stripos($annonce['vendeur'] ?? '', $search) !== false;
    });
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Favoris</title>
</head>
<body>
    
    <div class="container p-5">
        
        <div class="mb-4">
            <h1>Mes Favoris</h1>
            <p>Contenu à ajouter</p>
        </div>
    
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
            <form method="GET" action="mes-favoris.php" class="flex-grow-1 col d-flex gap-3">
                <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? '') ?>" class="form-control rounded-pill" placeholder="🔍 Rechercher dans mes favoris...">
                <button class="btn btn-outline-success rounded-pill" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button> 
            </form>
            <!-- <a href="../annonces/create.php" class="btn btn-dark rounded-pill px-4">+ Publier une annonce</a> -->
        </div>
    
        <div class="row g-4">
            <?php if (count($favoris) > 0): ?>
                <?php foreach ($favoris as $annonce): ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="../annonces/view.php?id=<?php echo $annonce['id_annonce']; ?>" class="text-decoration-none list-group-item">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="<?php echo htmlspecialchars($annonce['image']); ?>" class="card-img-top" style="height:200px;object-fit:cover;">

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge card-badge <?php 
                                        switch($annonce['type_transaction']){
                                            case 'vente': echo 'bg-dark text-white'; break;
                                            case 'echange': echo 'bg-danger text-white'; break;
                                            case 'offre': echo 'bg-primary text-white'; break;
                                            case 'demande': echo 'bg-warning text-dark'; break;
                                            case 'don': echo 'bg-success text-white'; break;
                                            default: echo 'bg-light text-dark'; break;
                                        }
                                    ?>">
                                        <?php 
                                            switch($annonce['type_transaction']){
                                                case 'vente': echo 'Vente'; break;
                                                case 'echange': echo 'Échange'; break;
                                                case 'offre': echo 'Offre'; break;
                                                case 'demande': echo 'Demande'; break;
                                                case 'don': echo 'Don'; break;
                                                default: echo ucfirst($annonce['type_transaction']); break;
                                            }
                                        ?>
                                    </span>
                                    <span class="fw-bold"><?php echo number_format($annonce['prix'], 2, ',', ' ') ?? ''; ?></span>
                                </div>
                                <h5 class="fw-semibold"><?php echo $annonce['titre']; ?></h5>
                                <p class="text-muted small"><?php echo $annonce['description']; ?></p>

                                <?php if((isset($annonce['matiere']) && $annonce['matiere'] !== '')): ?>
                                    <p class="small mb-1"><strong>Matière :</strong> <?php echo $annonce['matiere']; ?></p>
                                <?php endif; ?>
                                <?php if(isset($annonce['niveau']) && $annonce['niveau'] !== ''): ?>
                                    <p class="small mb-1"><strong>Niveau :</strong> <?php echo $annonce['niveau']; ?></p>
                                <?php endif; ?>
                                <?php if((isset($annonce['etat']) && $annonce['etat'] !== '')): ?>
                                    <p class="small mb-1"><strong>État :</strong> <?php echo $annonce['etat']; ?></p>
                                <?php endif; ?>
                                <?php if(isset($annonce['vendeur']) && $annonce['vendeur'] !== ''): ?>
                                    <p class="small mb-2"><strong>Par :</strong> <?php echo $annonce['vendeur']; ?></p>
                                <?php endif; ?>

                                <div class="mb-2">
                                    <?php foreach(explode(',', $annonce['categorie']) as $cat): ?>
                                        <span class="badge bg-light text-dark border"><?php echo ucfirst($cat); ?></span>
                                    <?php endforeach; ?>
                                </div>

                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <button class="btn btn-sm btn-outline-primary">
                                        <?php echo $annonce['contact_label'] ?? 'Contacter'; ?>
                                    </button>
                                    <a href="mes-favoris.php?id_annonce=<?php echo $annonce['id_annonce']; ?>" class="btn btn-sm btn-outline-danger">Retirer</a>
                                    <a href="../annonces/view.php?id=<?php echo $annonce['id_annonce']; ?>" class="btn btn-sm btn-outline-dark">Voir</a>
                                </div>

                            </div>
                        </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Vous n'avez aucun favori.</p>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>
<?php endif; ?>