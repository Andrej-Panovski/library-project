<?php

session_start();

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $author = new Author();

    $authorId = $_POST['editAuthorSelect'];

    $currentAuthor = $author->getAuthorInfoById($authorId);

    $firstName = ucfirst(trim($_POST['editFirstName'])) ?: $currentAuthor['first_name'];
    $lastName = ucfirst(trim($_POST['editLastName'])) ?: $currentAuthor['last_name'];
    $shortBio = ucfirst(trim($_POST['editShortBio'])) ?: $currentAuthor['short_bio'];


    $errors = [];

    if(isset($_POST['editAuthorBtn'])){

        if(empty($authorId)){
            $errors['editAuthorSelect'] = "Plase choose an author";
        }
    
        if(empty($firstName)){
            $errors['editFirstName'] = "First name can't be empty";
        }else if(!preg_match('/^[a-zA-Z]+$/', $firstName)){
            $errors['editFirstName'] = "First name should only contain letters.";
        } else if(strlen($firstName) < 3){
            $errors['editFirstName'] = "First name needs to be atleast 3 charachters long.";
        }
    
        if(empty($lastName)){
            $errors['editLastName'] = "Last name can't be empty.";
        } else if(!preg_match('/^[a-zA-Z]+$/', $lastName)){
            $errors['editLastName'] = "Last name should only contain letters.";
        } else if(strlen($lastName) < 3){
            $errors['editLastName'] = "Last name needs to be atleast 3 charachters long.";
        }
    
        if(empty($shortBio)){
            $errors['editShortBio'] = "Short biograhphy can't be empty.";
        } else if(strlen($shortBio) < 20){
            $errors['editShortBio'] = "Short biography can't be less than 20 charachters";
        }

        if(!empty($errors)){
            $_SESSION['errorEditAuthor'] = $errors;
            header('Location: adminPage.php');
            exit();
        }

        $edited = $author->updateAuthor($authorId, $firstName, $lastName, $shortBio);

        if($edited){
            $_SESSION['successEditAuthor'] = 'Author edited successfully!';
        }else{
            $_SESSION['errorEditAuthor'] = ['author' => "Error creating author"];
        }
        header('Location: adminPage.php');
        exit();
    }

    if(isset($_POST['deleteAuthorBtn'])){

        if(empty($authorId)){
            $errors['editAuthorSelect'] = "Plase choose an author";
        }

        if(!empty($errors)){
            $_SESSION['errorDeleteAuthor'] = $errors;
            header('Location: adminPage.php');
            exit();
        }
        $deleted = $author->softDeleteAuthor($authorId);

        if($deleted){
            $_SESSION['successDeleteAuthor'] = 'Author deleted successully';
        }else{
            $_SESSION['errorDeleteAuthor'] = 'Error deleting author';
        }

        header('Location: adminPage.php');
        exit();
    }
}