<?php
include '../../config/dataBase.php';
include '../../includes/header.php';

// require_once 'protectionmessage.php';

// $public_discussion_id = 1;

// $msgSql = "SELECT m.*, u.username
// FROM message m
// INNER JOIN users u ON u.id = m.users_id
// WHERE m.id_discussion = ?
// ORDER BY m.dat_envoi ASC
// ";
// $msgStmt = mysqli_prepare($conn, $msgSql);
// mysqli_stmt_bind_param($msgStmt, "i", $public_discussion_id);
// mysqli_stmt_execute($msgStmt);
// $messages = mysqli_stmt_get_result($msgStmt);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat public</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Chat public</h1>
        <p><a href="index.php" class="btn btn-secondary">Retour aux discussions</a></p>

        <div style="border:1px solid #000; padding:10px; margin-bottom:20px;">
            <!-- Chat messages here -->
        </div>

        <form action="send_message.php" method="POST">
            <textarea name="contenu" class="form-control" required></textarea><br>
            <button type="submit" class="btn btn-primary mt-2">Envoyer</button>
        </form>
    </div>
</body>
</html>