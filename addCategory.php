<?php

require_once './classes/autoload.php';

session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
    $categoryName = ucfirst(trim($_POST['categoryName']));

    $category = new Category();

    $errors = [];

    if(empty($categoryName)){
        $errors['categoryName'] = "Category can't be empty.";
    } else if(!preg_match('/^[a-zA-Z ]+$/', $categoryName)){
        $errors['categoryName'] = "Category should only contain letters.";
    } else if(strlen($categoryName) < 3){
        $errors['categoryName'] = "Category needs to be atleast 3 charachters long.";
    }

    $existingCategory = $category->getCategoryByName($categoryName);
    if($existingCategory){
        $errors['existingCategory'] = "Category already exists";
    }

    if(!empty($errors)){
        $_SESSION['errorCreateCategory'] = $errors;
        header('Location: adminPage.php');
        exit();
    }

   $added = $category->addCategory($categoryName);

   if($added){
    $_SESSION['successCreateCategory'] = 'Category added successfully!';
   }else{
    $_SESSION['errorCreateCategory'] = ['Category' => "Error creating Category"];
   }
   header('Location: adminPage.php');
   exit();


}