<?php

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $commentId = $_POST['denyCommentId'];

    $comment = new Comment();

    if(isset($_POST['restoreDeniedComment'])){
        $comment->approveComment($commentId);
        $_SESSION['successRestoreComment'] = 'Comment restored successfully';
    }

    header('Location: adminPage.php');
    exit();
}