<?php
session_start();
if(isset($_SESSION["login"])):
require_once '../../config/dataBase.php';

$errors = [];
$success = '';

// TRAITEMENT FORMULAIRE DE POST DE D'ANNONCE //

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

    /* Règle les dons automatiquement à 0€ */
    if($type_transaction === 'don'){
        $prix = 0;
    }

    /* Rend l'image obligatoire */
    $imagePath = '';

    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){

        $uploadDir = '../../assets/uploads/';
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $imagePath = $uploadDir . $imageName;

        if(!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)){
            $errors[] = "Erreur lors du téléchargement de l'image.";
        }

    } else {
        $errors[] = "L'image est obligatoire.";
    }

    if(empty($errors)){
    
        $id_users = $_SESSION["id_users"];
        //Recupération des information de l'utilisateur
        $sqlUserInfo = "SELECT * FROM users WHERE id_users = $id_users";
        $UserInfo = mysqli_query($dataBaseConnection, $sqlUserInfo);
        $user = mysqli_fetch_assoc($UserInfo);

        $userId = $user["id_users"];

        if(!$userId){
            $errors[] = "Utilisateur non connecté!!!!.";
        } else {

            $sql = mysqli_prepare($dataBaseConnection, "INSERT IGNORE INTO annonce 
                (titre, description, prix, categorie, image, type_transaction, etat, vendeur, matiere, niveau, id_users, date_creation)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            mysqli_stmt_bind_param($sql,"ssdsssssssi",$titre,$description,$prix,$categorie,$imagePath,$type_transaction,$etat,$vendeur,$matiere,$niveau,$userId);

            if(mysqli_stmt_execute($sql)){
                header("Location: ../../index.php");
                exit;
            } else {
                $errors[] = "Erreur SQL : " . mysqli_stmt_error($sql);
            }

            mysqli_stmt_close($sql);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include '../../includes/header.php'; ?>
    <title>Publier une annonce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', sans-serif;
        }
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            font-family: 'Segoe UI', sans-serif;
        }

        .glass-card {
            backdrop-filter: blur(15px);
            background: rgba(17, 25, 40, 0.7);
            border-radius: 20px;
            padding: 2rem;
            color: white;
        }
        .glass-card {
            backdrop-filter: blur(15px);
            background: rgba(17, 25, 40, 0.7);
            border-radius: 20px;
            padding: 2rem;
            color: white;
        }

        .hidden { display: none; }
        .hidden { display: none; }

        /* titre jaune */
        .title-yellow {
            color: #ffd700;
            font-weight: bold;
        }
    </style>
        /* titre jaune */
        .title-yellow {
            color: #ffd700;
            font-weight: bold;
        }
    </style>
</head>

<body>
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
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="glass-card">
    
                    <h2 class="title-yellow">📄 Publier une annonce</h2>

                    <?php if($errors): ?>
                        <div class="alert alert-danger">
                            <?php foreach($errors as $e) echo "<div>$e</div>"; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" enctype="multipart/form-data">

                        <!-- CATEGORIE -->
                        <div class="mb-3">
                            <label>Catégorie</label>
                            <select name="categorie" class="form-select" id="categorieSelect" required>
                                <option value="">-- Choisir --</option>
                                <option value="materiel">Matériel</option>
                                <option value="service">Service</option>
                            </select>
                        </div>

                        <!-- TYPE TRANSACTION -->
                        <div class="mb-3 hidden" id="typeTransactionDiv">
                            <label>Type transaction</label>
                            <select name="type_transaction" class="form-select" id="typeTransactionSelect"></select>
                        </div>

                        <!-- SOUS CATEGORIE -->
                        <div class="mb-3 hidden" id="sousCategorieDiv">
                            <label>Offre / Demande</label>
                            <select name="sous_categorie" class="form-select" id="sousCategorieSelect"></select>
                        </div>

                        <!-- TITRE -->
                        <div class="mb-3">
                            <label>Titre</label>
                            <input type="text" name="titre" class="form-control" required>
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" required></textarea>
                        </div>

                        <!-- PRIX -->
                        <div class="mb-3 hidden" id="prixDiv">
                            <label>Prix (€)</label>
                            <input type="number" name="prix" class="form-control">
                        </div>

                        <!-- ETAT -->
                        <div class="mb-3 hidden" id="etatDiv">
                            <label>État</label>
                            <input type="text" name="etat" class="form-control">
                        </div>

                        <!-- MATIERE -->
                        <div class="mb-3 hidden" id="matiereDiv">
                            <label>Matière</label>
                            <input type="text" name="matiere" class="form-control">
                        </div>

                        <!-- NIVEAU -->
                        <div class="mb-3 hidden" id="niveauDiv">
                            <label>Niveau</label>
                            <input type="text" name="niveau" class="form-control">
                        </div>

                        <!-- VENDUER -->
                        <div class="mb-3">
                            <label>Nom vendeur</label>
                            <input type="text" name="vendeur" class="form-control" required>
                        </div>

        <!-- IMAGE -->
        <div class="mb-3">
            <label>Image *</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <form action="../user/mes-annonces.php" method="POST">
            <input type="hidden" name="id_annonce" value="<?php echo $annonce['id_annonce'];echo"<br>".var_dump($annonce); ?>">
            <button type="submit" class="btn btn-primary w-100">
                Publier
            </button>

        </form>
        

    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        const categorieSelect = document.getElementById('categorieSelect');
        const typeTransactionDiv = document.getElementById('typeTransactionDiv');
        const typeTransactionSelect = document.getElementById('typeTransactionSelect');

        const prixDiv = document.getElementById('prixDiv');
        const etatDiv = document.getElementById('etatDiv');
        const matiereDiv = document.getElementById('matiereDiv');
        const niveauDiv = document.getElementById('niveauDiv');

        const sousCategorieDiv = document.getElementById('sousCategorieDiv');
        const sousCategorieSelect = document.getElementById('sousCategorieSelect');

        const types = {
            materiel: ['vente','echange'],
            service: ['don','cours','coiffure']
        };

        const offresDemandes = ['offre','demande'];

        const show = el => el.classList.remove('hidden');
        const hide = el => el.classList.add('hidden');

        categorieSelect.addEventListener('change', () => {

            hide(typeTransactionDiv);
            hide(prixDiv);
            hide(etatDiv);
            hide(matiereDiv);
            hide(niveauDiv);
            hide(sousCategorieDiv);

            const cat = categorieSelect.value;

            if(cat){
                typeTransactionSelect.innerHTML =
                    types[cat].map(t => `<option value="${t}">${t}</option>`).join('');

                show(typeTransactionDiv);
            }
        });

        typeTransactionSelect.addEventListener('change', () => {

            const cat = categorieSelect.value;
            const type = typeTransactionSelect.value;

            hide(prixDiv);
            hide(etatDiv);
            hide(matiereDiv);
            hide(niveauDiv);
            hide(sousCategorieDiv);

            if(cat === 'materiel'){
                show(etatDiv);

                if(type === 'vente'){
                    show(prixDiv);
                }

                if(type === 'don'){
                    // Pas de prix visible
                    document.querySelector('input[name="prix"]').value = 0;
                }
            }

            if(cat === 'service'){

                if(type === 'don'){
                    //  ON CACHE COMPLETEMENT LE PRIX
                    hide(prixDiv);
                }

                if(type === 'cours' || type === 'coiffure'){
                    show(prixDiv);
                    show(matiereDiv);
                    show(niveauDiv);

                    show(sousCategorieDiv);
                    sousCategorieSelect.innerHTML =
                        offresDemandes.map(o => `<option value="${o}">${o}</option>`).join('');
                }

                if(type === 'don'){
                    hide(prixDiv);
                }
            }
        });
    </script>

</body>
</html>
<?php endif; ?>