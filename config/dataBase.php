<!--Ce fichier nous permettra de pouvoir connecter tout les autres fichiers du projet à la base de donnée (BDD)-->
<?php
//Connection à la BDD
$host = 'localhost';
$dataBaseUserName = 'root';
$dataBasePassword = 'root';
$dataBaseName = 'findit';
$dataBaseConnection = mysqli_connect($host, $dataBaseUserName, $dataBasePassword, $dataBaseName);
if(!$dataBaseConnection){
  die('Erreur, BDD non connecteé : '.mysqli_connect_error($dataBaseConnection));
}
echo"BDD connecté";
?>