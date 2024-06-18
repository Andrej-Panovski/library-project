<?php

session_start();

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $book = new Book();

    $bookId = $_POST['restoreBookSelect'];


    $errors = [];

    if(isset($_POST['restoreBookBtn'])){

        if(empty($bookId)){
            $errors['restoreBookSelect'] = "Please choose an book";
        }
    }

    if(!empty($errors)){
        $_SESSION['errorRestoreBook'] = $errors;
        header('Location: adminPage.php');
        exit();
    }

    $restored = $book->restoreBook($bookId);

    if($restored){
        $_SESSION['successRestoreBook'] = 'Book restored successfully!';
    }else{
        $_SESSION['errorRestoreBook'] = ['Book' => "Error creating book"];
    }
    header('Location: adminPage.php');
    exit();
}