<?php
session_start();
include '../../config/dataBase.php';

if (!isset($_SESSION['id_users'])) {
    header('Location: ../authentification/login.php');
    exit();
}
if($_SERVER["REQUEST_METHOD"] === 'POST'){
    
    $currentUserId = $_SESSION['id_users'];
    $vendeurId = (int) $_POST["vendeur_id"];
    $id_annonce = (int) $_POST["id_annonce"];

    if($currentUserId == $vendeurId){ die("Pas possible"); }

    $sqlRecuperationDiscussion = "SELECT id_discussion FROM discussion WHERE id_annonce = ? AND (user1_id = ? AND user2_id = ?)";
    $recuperationDiscussion = mysqli_prepare($dataBaseConnection, $sqlRecuperationDiscussion);
    
    mysqli_stmt_bind_param($recuperationDiscussion, "iii", $id_annonce, $vendeurId, $currentUserId);
    mysqli_stmt_execute($recuperationDiscussion);
    
    $resultRecuperationDiscussion = mysqli_stmt_get_result($recuperationDiscussion);
    

    if($discussion = mysqli_fetch_assoc($resultRecuperationDiscussion)){
        $id_discussion = $discussion["id_discussion"];
    }else{   
        $sqlInsertionDiscussion = "INSERT INTO discussion (id_annonce, user1_id, user2_id) VALUES (?,?,?)";
        $insertionDiscussion = mysqli_prepare($dataBaseConnection, $sqlInsertionDiscussion);

        mysqli_stmt_bind_param($insertionDiscussion, "iii", $id_annonce, $vendeurId, $currentUserId);
        mysqli_stmt_execute($insertionDiscussion);
        
        $resultInsertionDiscussion = mysqli_stmt_get_result($insertionDiscussion);
        $id_discussion = mysqli_insert_id($dataBaseConnection);
    }

    $contenuMessage = "Bonjour, je suis intéréssé par votre annonce !";

    $sqlInsertionMessage = "INSERT INTO message (contenu, id_users, id_discussion) VALUES (?, ?, ?)";
    $insertionMessage = mysqli_prepare($dataBaseConnection, $sqlInsertionMessage);
    
    mysqli_stmt_bind_param($insertionMessage, "sii", $contenuMessage, $currentUserId, $id_discussion);
    mysqli_stmt_execute($insertionMessage);

    header("location: conversation.php?id_discussion=".$id_discussion); exit();

}

// // Récupérer les notifications (messages non lus)
// $notifSql = "SELECT COUNT(*) as unread_count
// FROM message m
// WHERE m.id_user != ? AND m.id_discussion IN (
//     SELECT id_discussion FROM discussion_user WHERE id_user = ?
// )";

// $notifStmt = mysqli_prepare($dataBaseConnection, $notifSql);
// mysqli_stmt_bind_param($notifStmt, "ii", $current_user_id, $current_user_id);
// mysqli_stmt_execute($notifStmt);
// $notifResult = mysqli_stmt_get_result($notifStmt);
// $notif = mysqli_fetch_assoc($notifResult);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discussion start</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Discussion start</h1>
        <div class="alert alert-info">
            Vous avez <strong><?= $notif['unread_count']; ?></strong> nouveau(x) message(s)
        </div>
        <a href="index.php" class="btn btn-primary">Voir mes discussions</a>
    </div>
</body>
</html>
