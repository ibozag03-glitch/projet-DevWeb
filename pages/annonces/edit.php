<?php session_start();
require_once '../../config/dataBase.php';

// Vérification de l'identifiant de l'annonce

// Vérifie si l'id_annonce est présent dans l'URL
if(!isset($_GET['id'])){
    header("Location: ../../pages/annonces/index.php");
    exit;
}

// Sécurisation de l'id_annonce trouver (anti injection)
$id_annonce = intval($_GET['id']);


// récupération de l'annonce

// On récupère l'annonce depuis la base
$sql = mysqli_prepare($dataBaseConnection,"SELECT * FROM annonce WHERE id_annonce = ?");
mysqli_stmt_bind_param($sql,"i",$id_annonce);
mysqli_stmt_execute($sql);
$result = mysqli_stmt_get_result($sql);

$annonce = mysqli_fetch_assoc($result);

// Si annonce inexistante
if(!$annonce){
    echo "Annonce introuvable.";
    exit;
}


// Véification de la presence de l'utlisateur propriétaire de l'annonce

if(!isset($_SESSION['id_users'])){
    echo "<div style='padding:20px;color:red;font-weight:bold;'>
            Vous devez être connecté pour modifier une annonce.
          </div>";
    exit;
}


/* VERIFICATION PROPRIETAIRE */

// Sécurité : empêcher modification d'annonce par un autre utilisateur
if(!isset($annonce['id_users'])){
    echo "<div style='padding:20px;color:orange;font-weight:bold;'>
            Cette annonce n'est pas liée à un utilisateur.
          </div>";
    exit;
}

if((int)$annonce['id_users'] !== (int)$_SESSION['id_users']){
    echo "<div style='padding:20px;color:red;font-weight:bold;'>
            Vous ne pouvez pas modifier cette annonce.
          </div>";
    exit;
}


// Logique d'affichage des annonces - Début

// Ces variables servent à afficher les champs d'informations del'annonces
$showPrix = false;
$showEtat = false;
$showMatiere = false;
$showNiveau = false;

$type = $annonce['type_transaction'] ?? '';

// Logique d'affichage selon type de transaction
if($type === 'vente'){
    $showPrix = true;
    $showEtat = true;
}
if($type === 'echange'){
    $showEtat = true;
}
if($type === 'offre'){
    $showPrix = true;
    $showMatiere = true;
    $showNiveau = true;
}
if($type === 'demande'){
    $showPrix = true;
}

// Logique d'affichage des annonces - Fin

//Modification de l'annonce - Début
if(isset($_POST['update'])){


    // RECUPERATION DONNEES FORM
    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $prix = $_POST['prix'] ?? 0;
    $categorie = $_POST['categorie'] ?? '';
    $type_transaction = $_POST['type_transaction'] ?? '';
    $etat = $_POST['etat'] ?? '';
    $matiere = $_POST['matiere'] ?? '';
    $niveau = $_POST['niveau'] ?? '';


    // GESTION IMAGE (AMELIORATION)

    // Par défaut on garde l'ancienne image
    $imagePath = $annonce['image'];

    // Si nouvelle image uploadée
    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){

        $uploadDir = '../../assets/uploads/';

        // Création dossier si inexistant
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        // Nom unique image
        $imageName = time() . '_' . basename($_FILES['image']['name']);

        $newImagePath = $uploadDir . $imageName;

        // Déplacement fichier
        if(move_uploaded_file($_FILES['image']['tmp_name'], $newImagePath)){
            $imagePath = $newImagePath; // on remplace l'ancienne image
        }
    }

  
    // Régler automatiquement les dons à 0€
    if($type_transaction === 'don'){
        $prix = 0;
    }

    /* UPDATE sécurisé avec prepared statement */

    $sqlUpdateAnnonce = mysqli_prepare($dataBaseConnection,"UPDATE annonce 
        SET titre=?, description=?, prix=?, categorie=?, type_transaction=?, etat=?, matiere=?, niveau=?, image=?
        WHERE id_annonce=?
    ");

    mysqli_stmt_bind_param(
        $sqlUpdateAnnonce,
        "ssdssssssi",
        $titre,
        $description,
        $prix,
        $categorie,
        $type_transaction,
        $etat,
        $matiere,
        $niveau,
        $imagePath,
        $id_annonce
    );

    mysqli_stmt_execute($sqlUpdateAnnonce);

    // Redirection après modification
    header("Location: ../../pages/annonces/index.php");
    exit;
}
//Modification de l'annonce - Fin

// Suppression annonces - Début
if(isset($_POST['delete'])){

    $sqlDeleteAnnonce = mysqli_prepare($dataBaseConnection,"DELETE FROM annonce WHERE id_annonce = ?");
    mysqli_stmt_bind_param($sqlDeleteAnnonce,"i",$id_annonce);
    mysqli_stmt_execute($sqlDeleteAnnonce);

    header("Location: ../../pages/annonces/index.php");
    exit;
}
// Suppression annonce - Fin
?>

<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier annonce</title>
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

    <div class="container py-5">
        <h2 class="mb-4">✏️ Modifier l'annonce</h2>

        <!-- Formulaire de modification des annonces -->
        <form method="post" enctype="multipart/form-data">

            <!-- Titre de l'annonce -->
            <div class="mb-3">
                <label>Titre</label>
                <input type="text" name="titre" class="form-control"
                    value="<?= htmlspecialchars($annonce['titre']) ?>" required>
            </div>

            <!-- Description de l'annonces -->
            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" required><?= htmlspecialchars($annonce['description']) ?></textarea>
            </div>

            <!-- Prix de l'annonce -->
            <?php if($showPrix): ?>
            <div class="mb-3">
                <label>Prix (€)</label>
                <input type="number" name="prix" class="form-control"
                    value="<?= htmlspecialchars($annonce['prix']) ?>">
            </div>
            <?php endif; ?>

            <!-- Categorie de l'annonce -->
            <div class="mb-3">
                <label>Catégorie</label>
                <select name="categorie" class="form-select">
                    <option value="materiel" <?= $annonce['categorie']=='materiel'?'selected':'' ?>>Matériel</option>
                    <option value="service" <?= $annonce['categorie']=='service'?'selected':'' ?>>Service</option>
                    <option value="coiffure" <?= $annonce['categorie']=='coiffure'?'selected':'' ?>>Coiffure</option>
                    <option value="educatif" <?= $annonce['categorie']=='educatif'?'selected':'' ?>>Éducatif</option>
                </select>
            </div>

            <!-- Type de transaction de l'annonce -->
            <div class="mb-3">
                <label>Type transaction</label>
                <select name="type_transaction" class="form-select">
                    <option value="vente" <?= $annonce['type_transaction']=='vente'?'selected':'' ?>>Vente</option>
                    <option value="echange" <?= $annonce['type_transaction']=='echange'?'selected':'' ?>>Échange</option>
                    <option value="offre" <?= $annonce['type_transaction']=='offre'?'selected':'' ?>>Offre</option>
                    <option value="demande" <?= $annonce['type_transaction']=='demande'?'selected':'' ?>>Demande</option>
                    <option value="don" <?= $annonce['type_transaction']=='don'?'selected':'' ?>>Don</option>
                </select>
            </div>

            <!-- Etat du produit -->
            <?php if($showEtat): ?>
            <div class="mb-3">
                <label>État</label>
                <input type="text" name="etat" class="form-control"
                    value="<?= htmlspecialchars($annonce['etat']) ?>">
            </div>
            <?php endif; ?>

            <!-- Matiere de l'annonce -->
            <?php if($showMatiere): ?>
            <div class="mb-3">
                <label>Matière</label>
                <input type="text" name="matiere" class="form-control"
                    value="<?= htmlspecialchars($annonce['matiere']) ?>">
            </div>
            <?php endif; ?>

            <!-- Niveau d'étude -->
            <?php if($showNiveau): ?>
            <div class="mb-3">
                <label>Niveau</label>
                <input type="text" name="niveau" class="form-control"
                    value="<?= htmlspecialchars($annonce['niveau']) ?>">
            </div>
            <?php endif; ?>

            <!-- Image de l'annonce -->
            <div class="mb-3">
                <label>Image (optionnel)</label>
                <input type="file" name="image" class="form-control">
                <small>Vous pouvez laisser vide pour garder l'image actuelle.</small>
            </div>

            <!-- Actions sur l'annonce -->
            <div class="d-flex gap-3 mt-4">

                <button type="submit" name="update" class="btn btn-primary">
                    💾 Enregistrer
                </button>

                <button type="submit" name="delete" class="btn btn-danger"
                        onclick="return confirm('Supprimer ?');">
                    🗑 Supprimer
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Retour
                </a>

            </div>

        </form>
    </div>
</body>
</html>