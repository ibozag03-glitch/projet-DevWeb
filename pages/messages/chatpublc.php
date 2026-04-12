<?php
include '../../config/dataBase.php';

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
      <title>Chat public</title>
</head>
<body>
    <h1>Chat public</h1>
    <p><a href="index.php">Retour aux discussions</a></p>

    <div style="border:1px solid #000; padding:10px; margin-bottom:20px;">
        <!-- <?php while ($msg = mysqli_fetch_assoc($messages)) : ?> -->
            <div style="margin-bottom:10px;">
                <strong><?php echo htmlspecialchars($msg['username']); ?></strong><br>
                <span><?php echo nl2br(htmlspecialchars($msg['contenu'])); ?></span><br>
                <small><?php echo htmlspecialchars($msg['dat_envoi']); ?></small>
            </div>
        <!-- <?php endwhile; ?> -->
    </div>

    <form action="send_message.php" method="POST">
        <input type="hidden" name="id_discussion" value="<?php echo $public_discussion_id; ?>">
        <textarea name="contenu" required></textarea><br>
        <button type="submit">Envoyer</button>
    </form>
</body>
</html>