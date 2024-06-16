<?php

session_start();

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $category = new Category();

    $categoryId = $_POST['editCategorySelect'];
    $categoryName = ucfirst(trim($_POST['editCategoryName']));

    $errors = [];

    if(isset($_POST['editCategoryBtn'])){

        if(empty($categoryId)){
            $errors['editCategorySelect'] = "Please choose a category";
        }
    
        if(empty($categoryName)){
            $errors['editCategoryName'] = "Category name can't be empty";
        }else if(!preg_match('/^[a-zA-Z]+$/', $categoryName)){
            $errors['editCategoryName'] = "Category name should only contain letters.";
        } else if(strlen($categoryName) < 3){
            $errors['editCategoryName'] = "Category name needs to be atleast 3 charachters long.";
        }

        if(!empty($errors)){
            $_SESSION['errorEditCategory'] = $errors;
            header('Location: adminPage.php');
            exit();
        }

        $edited = $category->updateCategory($categoryId, $categoryName);

        if($edited){
            $_SESSION['successEditCategory'] = 'Category edited successfully!';
        }else{
            $_SESSION['errorEditCategory'] = ['category' => "Error creating category"];
        }
        header('Location: adminPage.php');
        exit();
    }

    if(isset($_POST['deleteCategoryBtn'])){

        if(empty($categoryId)){
            $errors['editCategorySelect'] = "Please choose a category";
        }

        if(!empty($errors)){
            $_SESSION['errorDeleteCategory'] = $errors;
            header('Location: adminPage.php');
            exit();
        }
        $deleted = $category->softDeleteCategory($categoryId);

        if($deleted){
            $_SESSION['successDeleteCategory'] = 'Category deleted successully';
        }else{
            $_SESSION['errorDeleteCategory'] = 'Error deleting category';
        }

        header('Location: adminPage.php');
        exit();
    }
}