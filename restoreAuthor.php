<?php

session_start();

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $author = new Author();

    $authorId = $_POST['restoreAuthorSelect'];


    $errors = [];

    if(isset($_POST['restoreAuthorBtn'])){

        if(empty($authorId)){
            $errors['restoreAuthorSelect'] = "Please choose an author";
        }
    }

    if(!empty($errors)){
        $_SESSION['errorRestoreAuthor'] = $errors;
        header('Location: adminPage.php');
        exit();
    }

    $restored = $author->restoreAuthor($authorId);

    if($restored){
        $_SESSION['successRestoreAuthor'] = 'Author restored successfully!';
    }else{
        $_SESSION['errorRestoreAuthor'] = ['author' => "Error creating author"];
    }
    header('Location: adminPage.php');
    exit();
}