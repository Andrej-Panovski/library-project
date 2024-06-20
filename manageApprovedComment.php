<?php

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $commentId = $_POST['approvedCommentId'];

    $comment = new Comment();

    if(isset($_POST['denyApprovedComment'])){
        $comment->denyComment($commentId);
        $_SESSION['successDenyComment'] = 'Comment denied successfully';
    }

    header('Location: adminPage.php');
    exit();
}