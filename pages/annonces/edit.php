



<?php
session_start();

// MODE TEST (à enlever après)
//if(!isset($_SESSION['id_users'])){
 //   $_SESSION['id_users'] = 1; // faux utilisateur pour test
//}
// =========================
// SESSION UTILISATEUR
// =========================
session_start();

// Connexion base de données
require_once '../../config/dataBase.php';


/* VERIFICATION ID ANNONCE */

// Vérifie si un ID est présent dans l'URL
if(!isset($_GET['id'])){
    header("Location: ../../pages/annonces/index.php");
    exit;
}

// Sécurisation ID (anti injection)
$id_annonce = intval($_GET['id']);


/* =========================
   RECUPERATION ANNONCE
========================= */

// On récupère l'annonce depuis la base
$sql = mysqli_prepare($dataBaseConnection,"SELECT * FROM annonce WHERE id_annonce = ?");
mysqli_stmt_bind_param($sql,"i",$id_annonce);
mysqli_stmt_execute($sql);
$result = mysqli_stmt_get_result($sql);

$annonce = mysqli_fetch_assoc($result);


/* =========================
   SI ANNONCE INEXISTANTE
========================= */

if(!$annonce){
    echo "Annonce introuvable.";
    exit;
}


/* =========================
   VERIFICATION UTILISATEUR CONNECTE
========================= */

if(!isset($_SESSION['id_users'])){
    echo "<div style='padding:20px;color:red;font-weight:bold;'>
            Vous devez être connecté pour modifier une annonce.
          </div>";
    exit;
}


/* =========================
   VERIFICATION PROPRIETAIRE
========================= */

// Sécurité : empêcher modification par un autre utilisateur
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


/* =========================
   LOGIQUE D'AFFICHAGE FORMULAIRE
========================= */

// Ces variables servent à afficher dynamiquement les champs
// IMPORTANT : expliqué pour le prof
$showPrix = false;
$showEtat = false;
$showMatiere = false;
$showNiveau = false;

$type = $annonce['type_transaction'] ?? '';

// Logique d'affichage selon type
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


/* =========================
   UPDATE ANNONCE
========================= */

if(isset($_POST['update'])){

    // =========================
    // RECUPERATION DONNEES FORM
    // =========================
    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $prix = $_POST['prix'] ?? 0;
    $categorie = $_POST['categorie'] ?? '';
    $type_transaction = $_POST['type_transaction'] ?? '';
    $etat = $_POST['etat'] ?? '';
    $matiere = $_POST['matiere'] ?? '';
    $niveau = $_POST['niveau'] ?? '';

    // =========================
    // GESTION IMAGE (AMELIORATION)
    // =========================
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

    // =========================
    // REGLE METIER : DON = 0€
    // =========================
    if($type_transaction === 'don'){
        $prix = 0;
    }

    /*
      PROF :
      UPDATE sécurisé avec prepared statement
    */

    $sqlUpdate = mysqli_prepare($dataBaseConnection,"
        UPDATE annonce 
        SET titre=?, description=?, prix=?, categorie=?, type_transaction=?, etat=?, matiere=?, niveau=?, image=?
        WHERE id_annonce=?
    ");

    mysqli_stmt_bind_param(
        $sqlUpdate,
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

    mysqli_stmt_execute($sqlUpdate);

    // Redirection après modification
    header("Location: ../../pages/annonces/index.php");
    exit;
}


/* =========================
   DELETE ANNONCE
========================= */

if(isset($_POST['delete'])){

    $sqlDelete = mysqli_prepare($dataBaseConnection,"DELETE FROM annonce WHERE id_annonce = ?");
    mysqli_stmt_bind_param($sqlDelete,"i",$id_annonce);
    mysqli_stmt_execute($sqlDelete);

    header("Location: ../../pages/annonces/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier annonce</title>

<?php include '../../includes/header.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

<h2 class="mb-4">✏️ Modifier l'annonce</h2>

<form method="post" enctype="multipart/form-data">

    <!-- TITRE -->
    <div class="mb-3">
        <label>Titre</label>
        <input type="text" name="titre" class="form-control"
               value="<?= htmlspecialchars($annonce['titre']) ?>" required>
    </div>

    <!-- DESCRIPTION -->
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required><?= htmlspecialchars($annonce['description']) ?></textarea>
    </div>

    <!-- PRIX -->
    <?php if($showPrix): ?>
    <div class="mb-3">
        <label>Prix (€)</label>
        <input type="number" name="prix" class="form-control"
               value="<?= htmlspecialchars($annonce['prix']) ?>">
    </div>
    <?php endif; ?>

    <!-- CATEGORIE -->
    <div class="mb-3">
        <label>Catégorie</label>
        <select name="categorie" class="form-select">
            <option value="materiel" <?= $annonce['categorie']=='materiel'?'selected':'' ?>>Matériel</option>
            <option value="service" <?= $annonce['categorie']=='service'?'selected':'' ?>>Service</option>
            <option value="coiffure" <?= $annonce['categorie']=='coiffure'?'selected':'' ?>>Coiffure</option>
            <option value="educatif" <?= $annonce['categorie']=='educatif'?'selected':'' ?>>Éducatif</option>
        </select>
    </div>

    <!-- TYPE TRANSACTION -->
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

    <!-- ETAT -->
    <?php if($showEtat): ?>
    <div class="mb-3">
        <label>État</label>
        <input type="text" name="etat" class="form-control"
               value="<?= htmlspecialchars($annonce['etat']) ?>">
    </div>
    <?php endif; ?>

    <!-- MATIERE -->
    <?php if($showMatiere): ?>
    <div class="mb-3">
        <label>Matière</label>
        <input type="text" name="matiere" class="form-control"
               value="<?= htmlspecialchars($annonce['matiere']) ?>">
    </div>
    <?php endif; ?>

    <!-- NIVEAU -->
    <?php if($showNiveau): ?>
    <div class="mb-3">
        <label>Niveau</label>
        <input type="text" name="niveau" class="form-control"
               value="<?= htmlspecialchars($annonce['niveau']) ?>">
    </div>
    <?php endif; ?>

    <!-- IMAGE -->
    <div class="mb-3">
        <label>Image (optionnel)</label>
        <input type="file" name="image" class="form-control">
        <small>Vous pouvez laisser vide pour garder l'image actuelle.</small>
    </div>

    <!-- ACTIONS -->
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