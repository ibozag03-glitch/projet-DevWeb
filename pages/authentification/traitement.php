<!-- Ce fichier nous permettra de conserver les utilisateur deja enregisrté dans la base de donnée apres avoir cree leur compte -->
<?php
$servername = '192.168.1.190';
$username  = 'root';
$password = 'root';

try {
    $bdd = new PDO("mysql:host=$servername;dbname=findit", $username, $password);
     $bdd ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // set the PDO error mode to exception
  
    echo "Connected successfully";
} {
    echo "Connection failed: " . $e->getMessage();
}
if (isset($_POST ['register'])){
    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];
    $email=$_POST['email'];
     $adresse=$_POST['adresse'];
    $mdp=$_POST['mdp'];
   
    $requete = $bdd->prepare("INSERT INTO users ( 0, nom, prenom, email, adresse, mdp) VALUES (:nom, :prenom, :email, :adresse, :mdp)");
    $requete->execute(
        array(
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email,
        'adresse' => $adresse,
        'mdp' => $mdp
    )
    );
    $reponse = $requete->fetchAll(PDO::FETCH_ASSOC);
    //permet d'obtenir une reponse une fois les données stockées.
    var_dump($reponse);
    header('Location: index.php');
    }
?>