<?php

session_start();

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $category = new Category();

    $categoryId = $_POST['restoreCategorySelect'];


    $errors = [];

    if(isset($_POST['restoreCategoryBtn'])){

        if(empty($categoryId)){
            $errors['restoreCategorySelect'] = "Please choose a category";
        }
    }

    if(!empty($errors)){
        $_SESSION['errorRestoreCategory'] = $errors;
        header('Location: adminPage.php');
        exit();
    }

    $restored = $category->restoreCategory($categoryId);

    if($restored){
        $_SESSION['successRestoreCategory'] = 'Category restored successfully!';
    }else{
        $_SESSION['errorRestoreCategory'] = ['Category' => "Error creating category"];
    }
    header('Location: adminPage.php');
    exit();
}