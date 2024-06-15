<?php

require_once './classes/autoload.php';

session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = ucfirst(trim($_POST['title']));
    $authorSelect = $_POST['authorSelect'];
    $categorySelect = $_POST['categorySelect'];
    $releaseDate = $_POST['releaseDate'];
    $numberOfPages = $_POST['numberOfPages'];
    $imageUrl = $_POST['imageUrl'];

    $book = new Book();

    $errors = [];

    if(empty($title)){
        $errors['title'] = "Title can't be empty.";
    } 

    if(empty($authorSelect)){
        $errors['authorSelect'] = "Author can't be empty.";
    } 

    if(empty($categorySelect)){
        $errors['categorySelect'] = "Category can't be empty.";
    } 

    if(empty($releaseDate)){
        $errors['releaseDate'] = "Date of release can't be empty.";
    } 

    if(empty($numberOfPages)){
        $errors['numberOfPages'] = "Number of pages can't be empty.";
    } 

    if(empty($imageUrl)){
        $errors['imageUrl'] = "URL of cover can't be empty.";
    } 

    if(!filter_var($imageUrl, FILTER_VALIDATE_URL)){
        $errors['imageUrl'] = "Invalid URL";
    }
    
    

    $existingBook = $book->getBookByName($title);
    if($existingBook){
        $errors['existingBook'] = "Book already exists";
    }

    if(!empty($errors)){
        $_SESSION['errorCreateBook'] = $errors;
        header('Location: adminPage.php');
        exit();
    }

   $added = $book->addBook($title, $authorSelect, $categorySelect, $releaseDate, $numberOfPages, $imageUrl);

   if($added){
    $_SESSION['successCreateBook'] = 'Book added successfully!';
   }else{
    $_SESSION['errorCreateBook'] = ['Book' => "Error creating Book"];
   }
   header('Location: adminPage.php');
   exit();
}