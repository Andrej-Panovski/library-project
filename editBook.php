<?php



require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $book = new Book();
    $bookId = $_POST['editChooseBook'];
    $currentBook = $book->getBookInfoById($bookId);

    $title = ucfirst(trim($_POST['editTitle'])) ?: $currentBook['title'];
    $authorSelect = $_POST['editAuthorForBookSelect'] ?? $currentBook['author_id']; // Using null coalescing operator
    $categorySelect = $_POST['editCategoryForBookSelect'] ?? $currentBook['category_id']; // Using null coalescing operator
    $releaseDate = $_POST['editReleaseDate'] ?: $currentBook['release_date'];
    $numberOfPages = $_POST['editNumberOfPages'] ?: $currentBook['num_of_pages'];
    $imageUrl = $_POST['editImageUrl'] ?: $currentBook['image'];

    $errors = [];

    if(isset($_POST['editBookBtn'])){

        if(empty($bookId)){
            $errors['editBookSelect'] = "Please choose a Book";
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
            $_SESSION['errorEditBook'] = ['book' => "Error editing book"];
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
            $_SESSION['successDeleteBookNew'] = 'Book deleted successfully';
        }else{
            $_SESSION['errorDeleteBookNew'] = 'Error deleting Book';
        }

        header('Location: adminPage.php');
        exit();
    }
}

