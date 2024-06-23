<?php

require_once './classes/autoload.php';

session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
    $firstName = ucfirst(trim($_POST['firstName']));
    $lastName = ucfirst(trim($_POST['lastName']));
    $shortBio = ucfirst(trim($_POST['shortBio']));

    $author = new Author();

    $errors = [];

    if(empty($firstName)){
        $errors['firstName'] = "First name can't be empty.";
    } else if(!preg_match('/^[a-zA-Z ]+$/', $firstName)){
        $errors['firstName'] = "First name should only contain letters.";
    } else if(strlen($firstName) < 3){
        $errors['firstName'] = "First name needs to be atleast 3 charachters long.";
    }

    if(empty($lastName)){
        $errors['lastName'] = "Last name can't be empty.";
    } else if(!preg_match('/^[a-zA-Z ]+$/', $lastName)){
        $errors['lastName'] = "Last name should only contain letters.";
    } else if(strlen($lastName) < 3){
        $errors['lastName'] = "Last name needs to be atleast 3 charachters long.";
    }

    if(empty($shortBio)){
        $errors['shortBio'] = "Short biograhphy can't be empty.";
    } else if(strlen($shortBio) < 20){
        $errors['shortBio'] = "Short biography can't be less than 20 charachters";
    }

    $existingAuthor = $author->getAuthorByName($firstName, $lastName);
    if($existingAuthor){
        $errors['existingAuthor'] = "Author already exists";
    }

    if(!empty($errors)){
        $_SESSION['errorCreateAuthor'] = $errors;
        $_SESSION['formData'] = [
            'firstName' => $firstName,
            'lastName' => $lastName,
            'shortBio' => $shortBio
        ];
        header('Location: adminPage.php');
        exit();
    }

   $added = $author->addAuthor($firstName, $lastName, $shortBio);

   if($added){
    $_SESSION['successCreateAuthor'] = 'Author added successfully!';
   }else{
    $_SESSION['errorCreateAuthor'] = ['author' => "Error creating author"];
   }
   header('Location: adminPage.php');
   exit();


}