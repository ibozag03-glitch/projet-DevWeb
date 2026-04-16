<?php
session_start();
include '../../config/dataBase.php';
include '../../includes/header.php';

$bdd = new PDO('mysql:host=192.168.1.190;dbname=findit;charset=utf8;', 'root', 'root');
$recupMessage = $bdd->query('SELECT * FROM message');

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Tous les messages</h1>
        <div class="row">
            <?php while ($message = $recupMessage->fetch()): ?>
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($message['pseudo']); ?></h5>
                            <p class="card-text"><?= htmlspecialchars($message['message']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
