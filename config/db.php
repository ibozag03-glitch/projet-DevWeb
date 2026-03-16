<!--Ce fichier nous permettra de pouvoir connecter tout les autres fichiers du projet à la base de donnée (BDD)-->
<?php
//Connection à la BDD
$host = 'localhost';
$dbName = 'devweb_projet';
$dbUserName = 'root';
$dbPassword = '';
$dbConnect = mysqli_connect($host, $dbName, $dbUserName, $dbPassword);
if(!dbConnect){
  die('Erreur, BDD non connecteé : '.mysqli_connect_error());
}


?>
