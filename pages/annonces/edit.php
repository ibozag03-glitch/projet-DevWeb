<?php echo'Hello world! this is an edit_file'?>

<?php
session_start();
require_once '../../config/dataBase.php';

// Vérifier qu'un id d'annonce est fourni
if(!isset($_GET['id'])){
    header('Location: index.php');
    exit;
}

$id_annonce = intval($_GET['id']); // intval convertit la valeur en entier, pour sécurité contre injection

// Récupération de l'annonce
$sqlRecuperationAnnonce = mysqli_prepare($dataBaseConnection,"SELECT * FROM annonce WHERE id_annonce = ?");
mysqli_stmt_bind_param($sqlRecuperationAnnonce,"i", $id_annonce);
mysqli_stmt_execute($sqlRecuperationAnnonce);
$resultRecuperationAnnonces = mysqli_stmt_get_result($sqlRecuperationAnnonce);
$annonce = mysqli_fetch_assoc($resultRecuperationAnnonces);

if(!$annonce){
    echo "Annonce introuvable.";
    exit;
}

// Déterminer l'affichage des champs selon type et catégorie
$showPrix = false;
$showEtat = false;
$showMatiere = false;
$showNiveau = false;
$showTypeTransaction = false;

$type = $annonce['type'] ?? '';
$categorie = $annonce['categorie'] ?? '';

if($type === 'materiel'){
    $showPrix = true;
    $showEtat = true;
} elseif($type === 'service'){
    if($categorie === 'cours' || $categorie === 'educatif'){
        $showPrix = true;
        $showMatiere = true;
        $showNiveau = true;
        $showTypeTransaction = true;
    }
} elseif($type === 'coiffure'){
    $showPrix = true;
    $showTypeTransaction = true;
}

// Gestion de la modification
if(isset($_POST['update'])){
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $prix = $_POST['prix'] ?? 0;
    $categorie = $_POST['categorie'];
    $type_transaction = $_POST['type_transaction'];
    $etat = $_POST['etat'] ?? '';
    $matiere = $_POST['matiere'] ?? '';
    $niveau = $_POST['niveau'] ?? '';

    $sqlModification = mysqli_prepare($dataBaseConnection,"UPDATE annonce 
        SET titre=?, description=?, prix=?, categorie=?, type_transaction=?, etat=?, matiere=?, niveau=?
        WHERE id_annonce=?
    ");
    mysqli_stmt_bind_param($sqlModification,"ssisssssi", $titre, $description, $prix, $categorie, $type_transaction, $etat, $matiere, $niveau, $id_annonce);
    mysqli_stmt_execute($sqlModification);

    header("Location: index.php");
    exit;
}

// Gestion de la suppression
if(isset($_POST['delete'])){
    $sqlSuppression = mysqli_prepare($dataBaseConnection,"DELETE FROM annonce WHERE id_annonce = ?");
    mysqli_stmt_bind_param($sqlSuppression,"i", $id_annonce);
    mysqli_stmt_execute($sqlSuppression);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier l'annonce</title>
<?php include '../../includes/header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<style>
    .section-add { margin-top: 1rem; border: 1px dashed #ccc; padding: 1rem; }
</style>
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">✏️ Modifier l'annonce</h2>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control" value="<?php echo htmlspecialchars($annonce['titre']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($annonce['description']); ?></textarea>
        </div>

        <?php if($showPrix): ?>
        <div class="mb-3">
            <label class="form-label">Prix (€)</label>
            <input type="number" name="prix" class="form-control" value="<?php echo htmlspecialchars($annonce['prix']); ?>">
        </div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Catégorie</label>
            <select name="categorie" class="form-select" required>
                <option value="materiel" <?php if($annonce['categorie']=='materiel') echo 'selected'; ?>>Matériel</option>
                <option value="service" <?php if($annonce['categorie']=='service') echo 'selected'; ?>>Service</option>
                <option value="coiffure" <?php if($annonce['categorie']=='coiffure') echo 'selected'; ?>>Coiffure</option>
                <option value="educatif" <?php if($annonce['categorie']=='educatif') echo 'selected'; ?>>Aide scolaire / Cours</option>
            </select>
        </div>

        <?php if($showTypeTransaction): ?>
        <div class="mb-3">
            <label class="form-label">Type de transaction</label>
            <select name="type_transaction" class="form-select" required>
                <option value="vente" <?php if($annonce['type_transaction']=='vente') echo 'selected'; ?>>Vente</option>
                <option value="echange" <?php if($annonce['type_transaction']=='echange') echo 'selected'; ?>>Échange</option>
                <option value="offre" <?php if($annonce['type_transaction']=='offre') echo 'selected'; ?>>Offre</option>
                <option value="demande" <?php if($annonce['type_transaction']=='demande') echo 'selected'; ?>>Demande</option>
                <option value="don" <?php if($annonce['type_transaction']=='don') echo 'selected'; ?>>Don</option>
            </select>
        </div>
        <?php endif; ?>

        <?php if($showEtat): ?>
        <div class="mb-3">
            <label class="form-label">État</label>
            <input type="text" name="etat" class="form-control" value="<?php echo htmlspecialchars($annonce['etat']); ?>">
        </div>
        <?php endif; ?>

        <?php if($showMatiere): ?>
        <div class="mb-3">
            <label class="form-label">Matière (si service éducatif)</label>
            <input type="text" name="matiere" class="form-control" value="<?php echo htmlspecialchars($annonce['matiere']); ?>">
        </div>
        <?php endif; ?>

        <?php if($showNiveau): ?>
        <div class="mb-3">
            <label class="form-label">Niveau (si service éducatif)</label>
            <input type="text" name="niveau" class="form-control" value="<?php echo htmlspecialchars($annonce['niveau']); ?>">
        </div>
        <?php endif; ?>

        <!-- Section additionnelle pour styliser l'annonce -->
        <div class="section-add">
            <h5>💡 Section supplémentaire</h5>
            <p>Ajoute ici des bullets, images supplémentaires ou sous-sections si tu veux.</p>
        </div>

        <div class="d-flex gap-3 mt-4">
            <button type="submit" name="update" class="btn btn-primary">💾 Enregistrer</button>
            <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Supprimer cette annonce ?');">🗑 Supprimer</button>
            <a href="index.php" class="btn btn-secondary">↩ Retour</a>
        </div>
    </form>
</div>
</body>
</html>