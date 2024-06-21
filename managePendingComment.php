<?php

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $commentId = $_POST['commentId'];

    $comment = new Comment();

    if(isset($_POST['approveComment'])){
        $comment->approveComment($commentId);
        $_SESSION['successApproveComment'] = 'Comment approved successfully';
    }

    if(isset($_POST['denyComment'])){
        $comment->denyComment($commentId);
        $_SESSION['successdenyComment'] = 'Comment denyd successfully';
    }

    header('Location: adminPage.php');
    exit();
}