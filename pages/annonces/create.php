<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);ces ligne sont inutile.
// error_reporting(E_ALL);

session_start();
// On commente temporairement la vérification de login car tu n'as pas encore la page login
// if(!isset($_SESSION['user_id'])){
//     header("Location: ../../login.php");
//     exit;
// }

require_once '../../config/dataBase.php';

$errors = [];
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Récupération des champs du formulaire de création d'annonces
    $type = $_POST['type'] ?? '';
    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $prix = $_POST['prix'] ?? 0;
    $categorie = $_POST['categorie'] ?? '';
    $etat = $_POST['etat'] ?? '';
    $vendeur = $_POST['vendeur'] ?? '';
    $type_transaction = $_POST['type_transaction'] ?? '';
    $matiere = $_POST['matiere'] ?? '';
    $niveau = $_POST['niveau'] ?? '';

    // Validation simple
    if(!$type || !$titre || !$description || !$vendeur){
        $errors[] = "Veuillez remplir tous les champs obligatoires.";
    }

    // Gestion de l'image
    $imagePath = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
        $uploadDir = '../../assets/uploads/';
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $imagePath = $uploadDir . $imageName;
        if(!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)){
            $errors[] = "Erreur lors du téléchargement de l'image.";
        }
    }

    // Insertion en BDD si pas d'erreur
    if(empty($errors)){
        $userId = 1; // Simulation utilisateur connecté

        $sqlInsertionAnnonces = mysqli_prepare($dataBaseConnection,"INSERT INTO annonce 
            (titre, description, prix, categorie, image, type_transaction, etat, vendeur, matiere, niveau, id_users, date_creation)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        mysqli_stmt_bind_param($sqlInsertionAnnonces,
            "ssisssssssi", 
            $titre, $description, $prix, $categorie, $imagePath, $type_transaction, $etat, $vendeur, $matiere, $niveau, $userId
        );

        if(mysqli_stmt_execute($sqlInsertionAnnonces)){
            header("Location: index.php");
            exit;
        } else {
            $errors[] = "Erreur lors de l'enregistrement en base de données : " . mysqli_stmt_error($sqlInsertionAnnonces);
        }

        mysqli_stmt_close($sqlInsertionAnnonces);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<?php include '../../includes/header.php'; ?>
<title>Publier une annonce</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">📄 Publier une annonce</h2>
        <p class="text-muted">Remplissez les informations pour publier votre annonce</p>
    </div>

    <?php if($errors): ?>
        <div class="alert alert-danger">
            <?php foreach($errors as $e) echo "<div>$e</div>"; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">

        <!-- Type de l'annonce -->
        <div class="mb-3">
            <label class="form-label"><strong>Type</strong></label>
            <select name="type" class="form-select" id="typeSelect" required>
                <option value="">-- Sélectionner --</option>
                <option value="materiel">Matériel</option>
                <option value="service">Service</option>
                <option value="coiffure">Coiffure</option>
            </select>
        </div>

        <!-- Catégorie dynamique -->
        <div class="mb-3" id="categorieDiv" style="display:none;">
            <label class="form-label"><strong>Catégorie</strong></label>
            <select name="categorie" class="form-select" id="categorieSelect">
                <!-- Options remplies par JS -->
            </select>
        </div>

        <!-- Type transaction pour services aide scolaire -->
        <div class="mb-3" id="typeTransactionDiv" style="display:none;">
            <label class="form-label"><strong>Type</strong></label>
            <select name="type_transaction" class="form-select">
                <option value="">-- Sélectionner --</option>
                <option value="offre">Offre</option>
                <option value="demande">Demande</option>
            </select>
        </div>

        <!-- Titre -->
        <div class="mb-3">
            <label class="form-label"><strong>Titre de l'annonce</strong></label>
            <input type="text" name="titre" class="form-control" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label"><strong>Description</strong></label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <!-- Prix -->
        <div class="mb-3" id="prixDiv" style="display:none;">
            <label class="form-label"><strong>Prix (€ par heure si service)</strong></label>
            <input type="number" name="prix" class="form-control" min="0">
        </div>

        <!-- Etat -->
        <div class="mb-3" id="etatDiv" style="display:none;">
            <label class="form-label"><strong>État</strong></label>
            <input type="text" name="etat" class="form-control">
        </div>

        <!-- Matière et niveau (services éducatifs) -->
        <div class="mb-3" id="matiereDiv" style="display:none;">
            <label class="form-label"><strong>Matière</strong></label>
            <input type="text" name="matiere" class="form-control">
        </div>
        <div class="mb-3" id="niveauDiv" style="display:none;">
            <label class="form-label"><strong>Niveau</strong></label>
            <input type="text" name="niveau" class="form-control">
        </div>

        <!-- Nom du vendeur -->
        <div class="mb-3">
            <label class="form-label"><strong>Votre nom</strong></label>
            <input type="text" name="vendeur" class="form-control" required>
        </div>

        <!-- Image -->
        <div class="mb-3">
            <label class="form-label"><strong>Image</strong></label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-dark">Publier l'annonce</button>
        <a href="index.php" class="btn btn-secondary">Retour</a>
    </form>
</div>

<script>
const typeSelect = document.getElementById('typeSelect');
const categorieDiv = document.getElementById('categorieDiv');
const categorieSelect = document.getElementById('categorieSelect');
const typeTransactionDiv = document.getElementById('typeTransactionDiv');
const prixDiv = document.getElementById('prixDiv');
const etatDiv = document.getElementById('etatDiv');
const matiereDiv = document.getElementById('matiereDiv');
const niveauDiv = document.getElementById('niveauDiv');

const categories = {
    materiel: ['vente', 'echange'],
    service: ['dons', 'cours'], // ici "cours" = aide scolaire
    coiffure: ['offre', 'demande']
};

typeSelect.addEventListener('change', () => {
    const val = typeSelect.value;
    if(val){
        categorieDiv.style.display = 'block';
        categorieSelect.innerHTML = categories[val].map(c => `<option value="${c}">${c}</option>`).join('');

        // Affichage dynamique selon type et catégorie
        if(val === 'materiel'){
            prixDiv.style.display = 'block';
            etatDiv.style.display = 'block';
            matiereDiv.style.display = 'none';
            niveauDiv.style.display = 'none';
            typeTransactionDiv.style.display = 'none';
        } else if(val === 'service'){
            prixDiv.style.display = 'none'; // par défaut, gratuit pour dons
            etatDiv.style.display = 'none';
            matiereDiv.style.display = 'none';
            niveauDiv.style.display = 'none';
            typeTransactionDiv.style.display = 'none';
        } else if(val === 'coiffure'){
            prixDiv.style.display = 'block';
            etatDiv.style.display = 'none';
            matiereDiv.style.display = 'none';
            niveauDiv.style.display = 'none';
            typeTransactionDiv.style.display = 'block';
        }
    } else {
        categorieDiv.style.display = 'none';
        prixDiv.style.display = 'none';
        etatDiv.style.display = 'none';
        matiereDiv.style.display = 'none';
        niveauDiv.style.display = 'none';
        typeTransactionDiv.style.display = 'none';
    }
});

// Changement selon catégorie pour services
categorieSelect.addEventListener('change', () => {
    const cat = categorieSelect.value;
    const type = typeSelect.value;

    if(type === 'service'){
        if(cat === 'dons'){
            prixDiv.style.display = 'none';
            matiereDiv.style.display = 'none';
            niveauDiv.style.display = 'none';
            typeTransactionDiv.style.display = 'none';
        } else if(cat === 'cours'){
            prixDiv.style.display = 'block';
            matiereDiv.style.display = 'block';
            niveauDiv.style.display = 'block';
            typeTransactionDiv.style.display = 'block';
        }
    }
});
</script>
</body>
</html>