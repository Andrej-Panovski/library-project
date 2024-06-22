<?php

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $bookId = $_POST['bookId'];
    $commentId = $_POST['commentId'];
    $comment = new Comment();

    if(isset($_POST['deleteComment'])){
        $comment->deleteComment($commentId);
        header("Location: bookPage.php?id={$bookId}");
        exit();
    }
}