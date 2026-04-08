<?php
session_start();
require_once '../../config/dataBase.php';

$errors = [];
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $categorie = $_POST['categorie'] ?? '';
    $type_transaction = $_POST['type_transaction'] ?? '';
    $sous_categorie = $_POST['sous_categorie'] ?? '';
    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $prix = $_POST['prix'] ?? 0;
    $etat = $_POST['etat'] ?? '';
    $vendeur = $_POST['vendeur'] ?? '';
    $matiere = $_POST['matiere'] ?? '';
    $niveau = $_POST['niveau'] ?? '';

    if(!$categorie || !$titre || !$description || !$vendeur){
        $errors[] = "Veuillez remplir tous les champs obligatoires.";
    }

    // Si c'est un don, on force le prix à 0
    if($type_transaction === 'don'){
        $prix = 0;
    }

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

    if(empty($errors)){
        $userId = 1;

        $sql = mysqli_prepare($dataBaseConnection, "INSERT INTO annonce 
            (titre, description, prix, categorie, image, type_transaction, etat, vendeur, matiere, niveau, id_users, date_creation)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

        mysqli_stmt_bind_param($sql,
            "ssisssssssi", 
            $titre, $description, $prix, $categorie, $imagePath, $type_transaction, $etat, $vendeur, $matiere, $niveau, $userId
        );

        if(mysqli_stmt_execute($sql)){
            header("Location: ../../pages/annonces/index.php");
            exit;
        } else {
            $errors[] = "Erreur lors de l'enregistrement : " . mysqli_stmt_error($sql);
        }

        mysqli_stmt_close($sql);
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
<style>
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    font-family: 'Segoe UI', sans-serif;
}

.glass-card {
    backdrop-filter: blur(15px) saturate(180%);
    -webkit-backdrop-filter: blur(15px) saturate(180%);
    background-color: rgba(17, 25, 40, 0.7);
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 8px 32px rgba(0,0,0,0.37);
    padding: 2rem;
    color: #fff;
}

h2 {
    color: #ffd700;
}

label {
    font-weight: 600;
    color: #e0e0e0;
}

.form-control, .form-select {
    border-radius: 12px;
    background-color: rgba(255,255,255,0.1);
    border: none;
    color: #fff;
}

.form-control::placeholder {
    color: rgba(255,255,255,0.7);
}

.form-select option {
    color: #000;
}

.btn-primary {
    background-color: #1e3c72;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    transition: 0.3s;
}

.btn-primary:hover {
    background-color: #2a5298;
}

.btn-outline-secondary {
    color: #fff;
    border-color: #fff;
}

.btn-outline-secondary:hover {
    background-color: rgba(255,255,255,0.2);
    border-color: #fff;
}

.hidden { display: none; }
</style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="glass-card">
                <h2 class="fw-bold mb-3">📄 Publier une annonce</h2>
                <p class="text-light mb-4">Remplissez les informations pour publier votre annonce</p>

                <?php if($errors): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php foreach($errors as $e) echo "<div>$e</div>"; ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data">

                    <!-- Catégorie -->
                    <div class="mb-4">
                        <label class="form-label">Catégorie</label>
                        <select name="categorie" class="form-select form-select-lg" id="categorieSelect" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="materiel">Matériel</option>
                            <option value="service">Service</option>
                        </select>
                    </div>

                    <!-- Type -->
                    <div class="mb-4 hidden" id="typeTransactionDiv">
                        <label class="form-label">Type</label>
                        <select name="type_transaction" class="form-select form-select-lg" id="typeTransactionSelect">
                            <option value="">-- Sélectionner --</option>
                        </select>
                    </div>

                    <!-- Sous-catégorie (offre/demande) -->
                    <div class="mb-4 hidden" id="sousCategorieDiv">
                        <label class="form-label">Offre ou Demande</label>
                        <select name="sous_categorie" class="form-select form-select-lg" id="sousCategorieSelect">
                            <option value="">-- Sélectionner --</option>
                        </select>
                    </div>

                    <!-- Titre -->
                    <div class="mb-4">
                        <label class="form-label">Titre de l'annonce</label>
                        <input type="text" name="titre" class="form-control form-control-lg" required>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control form-control-lg" rows="4" required></textarea>
                    </div>

                    <!-- Prix / Gratuit -->
                    <div class="mb-4 hidden" id="prixDiv">
                        <label class="form-label">Prix (€)</label>
                        <input type="number" name="prix" class="form-control form-control-lg">
                        <input type="text" name="prix_gratuit" class="form-control form-control-lg hidden" value="Gratuit" disabled>
                    </div>

                    <!-- Etat -->
                    <div class="mb-4 hidden" id="etatDiv">
                        <label class="form-label">État</label>
                        <input type="text" name="etat" class="form-control form-control-lg">
                    </div>

                    <!-- Matière -->
                    <div class="mb-4 hidden" id="matiereDiv">
                        <label class="form-label">Matière</label>
                        <input type="text" name="matiere" class="form-control form-control-lg">
                    </div>

                    <!-- Niveau -->
                    <div class="mb-4 hidden" id="niveauDiv">
                        <label class="form-label">Niveau</label>
                        <input type="text" name="niveau" class="form-control form-control-lg">
                    </div>

                    <!-- Nom -->
                    <div class="mb-4">
                        <label class="form-label">Votre nom</label>
                        <input type="text" name="vendeur" class="form-control form-control-lg" required>
                    </div>

                    <!-- Image -->
                    <div class="mb-4">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control form-control-lg">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1">Publier l'annonce</button>
                        <a href="index.php" class="btn btn-outline-secondary btn-lg flex-grow-1">Retour</a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const categorieSelect = document.getElementById('categorieSelect');
const typeTransactionDiv = document.getElementById('typeTransactionDiv');
const typeTransactionSelect = document.getElementById('typeTransactionSelect');
const sousCategorieDiv = document.getElementById('sousCategorieDiv');
const sousCategorieSelect = document.getElementById('sousCategorieSelect');
const prixDiv = document.getElementById('prixDiv');
const etatDiv = document.getElementById('etatDiv');
const matiereDiv = document.getElementById('matiereDiv');
const niveauDiv = document.getElementById('niveauDiv');

const types = {
    materiel: ['vente','echange'],
    service: ['don','cours','coiffure'],
};

const offresDemandes = ['offre','demande'];

const show = el => el.classList.remove('hidden');
const hide = el => el.classList.add('hidden');

categorieSelect.addEventListener('change', () => {
    const cat = categorieSelect.value;
    hide(typeTransactionDiv); hide(prixDiv); hide(etatDiv); hide(matiereDiv); hide(niveauDiv); hide(sousCategorieDiv);
    if(cat){
        typeTransactionSelect.innerHTML = types[cat].map(t => `<option value="${t}">${t.charAt(0).toUpperCase()+t.slice(1)}</option>`).join('');
        show(typeTransactionDiv);
    }
});

typeTransactionSelect.addEventListener('change', () => {
    const cat = categorieSelect.value;
    const type = typeTransactionSelect.value;
    hide(prixDiv); hide(etatDiv); hide(matiereDiv); hide(niveauDiv); hide(sousCategorieDiv);

    if(cat === 'materiel'){
        show(etatDiv);
        if(type === 'vente') show(prixDiv);
        document.querySelector('input[name="prix"]').classList.remove('hidden');
        document.querySelector('input[name="prix_gratuit"]').classList.add('hidden');
    }
    if(cat === 'service'){
        if(type === 'don'){
            show(prixDiv);
            document.querySelector('input[name="prix"]').classList.add('hidden');
            document.querySelector('input[name="prix_gratuit"]').classList.remove('hidden');
        } else if(type === 'cours' || type === 'coiffure'){
            show(prixDiv);
            document.querySelector('input[name="prix"]').classList.remove('hidden');
            document.querySelector('input[name="prix_gratuit"]').classList.add('hidden');
            if(type === 'cours'){ show(matiereDiv); show(niveauDiv); }
            show(sousCategorieDiv);
            sousCategorieSelect.innerHTML = offresDemandes.map(o => `<option value="${o}">${o.charAt(0).toUpperCase()+o.slice(1)}</option>`).join('');
        }
    }
});
</script>
</body>
</html>