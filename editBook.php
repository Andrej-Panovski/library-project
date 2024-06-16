<?php

//session_start();

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $book = new Book();

    $bookId = $_POST['editChooseBook'];
    $title = ucfirst(trim($_POST['editTitle']));
    $authorSelect = $_POST['editAuthorForBookSelect'];
    $categorySelect = $_POST['editCategoryForBookSelect'];
    $releaseDate = $_POST['editReleaseDate'];
    $numberOfPages = $_POST['editNumberOfPages'];
    $imageUrl = $_POST['editImageUrl'];

    $errors = [];

    if(isset($_POST['editBookBtn'])){

        if(empty($bookId)){
            $errors['editBookSelect'] = "Please choose an Book";
        }
    
        if(empty($title)){
            $errors['editTitle'] = "Title can't be empty.";
        } 
    
        if(empty($authorSelect)){
            $errors['editAuthorForBookSelect'] = "Author can't be empty.";
        } 
    
        if(empty($categorySelect)){
            $errors['editCategoryForBookSelect'] = "Category can't be empty.";
        } 
    
        if(empty($releaseDate)){
            $errors['editReleaseDate'] = "Date of release can't be empty.";
        } 
    
        if(empty($numberOfPages)){
            $errors['editNumberOfPages'] = "Number of pages can't be empty.";
        } 
    
        if(empty($imageUrl)){
            $errors['editImageUrl'] = "URL of cover can't be empty.";
        } 
    
        if(!filter_var($imageUrl, FILTER_VALIDATE_URL)){
            $errors['editImageUrl'] = "Invalid URL";
        }

        if(!empty($errors)){
            $_SESSION['errorEditBook'] = $errors;
            header('Location: adminPage.php');
            exit();
        }
        
        $edited = $book->updateBook($bookId, $title, $authorSelect, $categorySelect, $releaseDate, $numberOfPages, $imageUrl);

        if($edited){
            $_SESSION['successEditBook'] = 'Book edited successfully!';
        }else{
            $_SESSION['errorEditBook'] = ['book' => "Error creating book"];
        }
        header('Location: adminPage.php');
        exit();
    }

    if(isset($_POST['deleteBookNewBtn'])){

        if(empty($bookId)){
            $errors['editBookSelect'] = "Please choose a Book";
        }

        if(!empty($errors)){
            $_SESSION['errorDeleteBookNew'] = $errors;
            header('Location: adminPage.php');
            exit();
        }
        $deleted = $book->deleteBook($bookId);

        if($deleted){
            $_SESSION['successDeleteBookNew'] = 'Book deleted successully';
        }else{
            $_SESSION['errorDeleteBookNew'] = 'Error deleting Book';
        }

        header('Location: adminPage.php');
        exit();
    }
}