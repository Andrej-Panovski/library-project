<?php


require_once './classes/autoload.php';

$authors =  new Author();
$allAuthors = $authors->getAllAuthors();
$allDeletedAuthors = $authors->getDeletedAuthors();

$categories = new Category();
$allCategories = $categories->getAllCategories();
$allDeletedCategories = $categories->getDeletedCategories();

$books = new Book();
$allBooks = $books->getAllBooks();
$allDeletedBooks = $books->getDeletedBooks();

$comments = new Comment();
$allPendingComments = $comments->getAllPendingComments();
$allApprovedComments = $comments->getAllApprovedComments();
$allDeniedComments = $comments->getAllDeniedComments();

if (!isset($_SESSION['userId'])) {
    header("Location: loginPage.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

?>


<!doctype html>
<html lang="en">
    <head>
    <title>Brainster Library</title>
    <link rel="shortcut icon" href="./images/favicon.png" type="image/x-icon" />
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
        <style>
          /*
          .centered-form {
            height: 80vh;
            }
            */
            img {
              width: 15%;
            }
            </style>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <body class="bg-dark text-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
      <div class="container-fluid">
        <a class="navbar-brand" href="index.php"
          ><img src="./images/Brainster.co_.png" alt="LOGO"
        /></a>
      </div>
    </nav>

    <div class="container text-center my-5 py-2">
      <h1><?= 'Welcome' . ' ' . $_SESSION['username'] ?></h1>
      <p>What would you like to manage today?</p>
      <button id="manageAuthorsBtn" class="btn btn-primary">Manage authors</button>
      <button id="manageBooksBtn" class="btn btn-success">Manage books</button>
      <button id="manageCategoriesBtn" class="btn btn-warning text-light">Manage categories</button>
      <button id="manageCommentsBtn" class="btn btn-danger">Manage comments</button>
    </div>

    
      <!-- authors managment -->
     <div id="authorSection" class="container-fluid centered-form d-none">
    <!-- adding a new author -->
    <div class="row justify-content-center">
        <div class="col-12 col-md-4">
            <form action="addAuthor.php" method="POST" class="bg-light text-dark p-5 rounded mb-4">
                <h1 class="mb-5 text-center">Add a new author!</h1>
                <small><?= isset($_SESSION['successCreateAuthor']) ? $_SESSION['successCreateAuthor'] : ''; 
                unset($_SESSION['successCreateAuthor']);?></small>
                <small><?= isset($_SESSION['errorCreateAuthor']['existingAuthor']) ? $_SESSION['errorCreateAuthor']['existingAuthor'] : '';
                unset($_SESSION['errorCreateAuthor']['existingAuthor']); ?></small>
                <div class="mb-3">
                    <label for="firstName" class="form-label fw-bold">First name</label>
                    <input type="text" class="form-control" id="firstName" name="firstName" />
                    <small><?= isset($_SESSION['errorCreateAuthor']['firstName']) ? $_SESSION['errorCreateAuthor']['firstName'] : '';
                    unset($_SESSION['errorCreateAuthor']['firstName']); ?></small>
                </div>
                <div class="mb-3">
                    <label for="lastName" class="form-label fw-bold">Last name</label>
                    <input type="text" class="form-control" id="lastName" name="lastName" />
                    <small><?= isset($_SESSION['errorCreateAuthor']['lastName']) ? $_SESSION['errorCreateAuthor']['lastName'] : '';
                    unset($_SESSION['errorCreateAuthor']['lastName']); ?></small>
                </div>
                <div class="mb-3">
                    <label for="shortBio" class="form-label fw-bold">Short bio</label>
                    <textarea class="form-control" name="shortBio" id="shortBio"></textarea>
                    <small><?= isset($_SESSION['errorCreateAuthor']['shortBio']) ? $_SESSION['errorCreateAuthor']['shortBio'] : '';
                    unset($_SESSION['errorCreateAuthor']['shortBio']); ?></small>
                </div>
                <button type="submit" class="btn btn-primary">Add author</button>
            </form>
        </div>

        <!-- editing and deleting an existing author -->
        <div class="col-12 col-md-4">
            <form action="editAuthor.php" method="POST" class="bg-light text-dark p-5 rounded mb-4">
                <h1 class="mb-5 text-center">Edit existing author</h1>
                <small><?= isset($_SESSION['successEditAuthor']) ? $_SESSION['successEditAuthor'] : ''; 
                unset($_SESSION['successEditAuthor']);?></small>
                <small><?= isset($_SESSION['successDeleteAuthor']) ? $_SESSION['successDeleteAuthor'] : ''; 
                unset($_SESSION['successDeleteAuthor']);?></small>
                <div class="mb-3">
                    <label class="form-label fw-bold" for="editAuthorSelect">Author</label>
                    <select class="form-select" aria-label="Default select example" name="editAuthorSelect" id="editAuthorSelect">
                        <option value="" disabled selected>Select an author</option>
                        <?php foreach($allAuthors as $author) : ?>
                            <option value="<?= $author['id']; ?>"><?= $author['id'] . '. ' . $author['first_name'] . ' ' . $author['last_name'] ?></option>
                        <?php endforeach; ?>
                        <small><?= isset($_SESSION['errorEditAuthor']['editAuthorSelect']) ? $_SESSION['errorEditAuthor']['editAuthorSelect'] : '';
                        unset($_SESSION['errorEditAuthor']['editAuthorSelect']); ?></small>
                        <small><?= isset($_SESSION['errorDeleteAuthor']['editAuthorSelect']) ? $_SESSION['errorDeleteAuthor']['editAuthorSelect'] : '';
                        unset($_SESSION['errorDeleteAuthor']['editAuthorSelect']); ?></small>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="editFirstName" class="form-label fw-bold">First name</label>
                    <input type="text" class="form-control" id="editFirstName" name="editFirstName" />
                    <small><?= isset($_SESSION['errorEditAuthor']['editFirstName']) ? $_SESSION['errorEditAuthor']['editFirstName'] : '';
                    unset($_SESSION['errorEditAuthor']['editFirstName']); ?></small>
                </div>
                <div class="mb-3">
                    <label for="editLastName" class="form-label fw-bold">Last name</label>
                    <input type="text" class="form-control" id="editLastName" name="editLastName" />
                    <small><?= isset($_SESSION['errorEditAuthor']['editLastName']) ? $_SESSION['errorEditAuthor']['editLastName'] : '';
                    unset($_SESSION['errorEditAuthor']['editLastName']); ?></small>
                </div>
                <div class="mb-3">
                    <label for="editShortBio" class="form-label fw-bold">Short bio</label>
                    <textarea class="form-control" name="editShortBio" id="editShortBio"></textarea>
                    <small><?= isset($_SESSION['errorEditAuthor']['editShortBio']) ? $_SESSION['errorEditAuthor']['editShortBio'] : '';
                    unset($_SESSION['errorEditAuthor']['editShortBio']); ?></small>
                </div>
                <button type="submit" class="btn btn-warning" name="editAuthorBtn">Edit author</button>
                <button type="submit" class="btn btn-danger" name="deleteAuthorBtn">Delete author</button>
            </form>
        </div>

        <!-- restore deleted authors -->
        <div class="col-12 col-md-4">
            <form action="restoreAuthor.php" method="POST" class="bg-light text-dark p-5 rounded mb-4">
                <h1 class="mb-5 text-center">Restore deleted author</h1>
                <small><?= isset($_SESSION['successRestoreAuthor']) ? $_SESSION['successRestoreAuthor'] : ''; 
                unset($_SESSION['successRestoreAuthor']);?></small>
                <small><?= isset($_SESSION['errorRestoreAuthor']) ? $_SESSION['errorRestoreAuthor'] : ''; 
                unset($_SESSION['errorRestoreAuthor']);?></small>
                <div class="mb-3">
                    <label class="form-label fw-bold" for="restoreAuthorSelect">Author</label>
                    <select class="form-select" aria-label="Default select example" name="restoreAuthorSelect" id="restoreAuthorSelect">
                        <option value="" disabled selected>Select an author</option>
                        <?php foreach($allDeletedAuthors as $author) : ?>
                            <option value="<?= $author['id']; ?>"><?= $author['id'] . '. ' . $author['first_name'] . ' ' . $author['last_name'] ?></option>
                        <?php endforeach; ?>
                        <small><?= isset($_SESSION['errorRestoreAuthor']['restoreAuthorSelect']) ? $_SESSION['errorRestoreAuthor']['restoreAuthorSelect'] : '';
                        unset($_SESSION['errorRestoreAuthor']['restoreAuthorSelect']); ?></small>
                    </select>
                </div>
                <button type="submit" class="btn btn-danger" name="restoreAuthorBtn">Restore author</button>
            </form>
        </div>
    </div>
</div>




      <!-- books managment -->
    <div id="bookSection" class="container-fluid centered-form d-none">
      <div class="row justify-content-center">
          <!--adding a new book -->
      <div class="col-12 col-md-4">
      <form
          action="addBook.php"
          method="POST"
          class=" bg-light text-dark p-5 rounded"
        >
          <h1 class="mb-5 text-center">Add a new book!</h1>
          <small><?= isset($_SESSION['successCreateBook']) ? $_SESSION['successCreateBook'] : ''; 
          unset($_SESSION['successCreateBook']);?></small>
          <small><?= isset($_SESSION['errorCreateBook']['existingBook']) ? $_SESSION['errorCreateBook']['existingBook'] : '';
          unset($_SESSION['errorCreateBook']['existingBook']); ?></small>
          <div class="mb-3">
            <label for="title" class="form-label fw-bold text-start"
              >Title</label
            >
            <input
              type="text"
              class="form-control"
              id="title"
              name="title"
            />
            <small><?= isset($_SESSION['errorCreateBook']['title']) ? $_SESSION['errorCreateBook']['title'] : '';
            unset($_SESSION['errorCreateBook']['title']); ?></small>
          </div>
          <div class="mb-3">
          <label class="form-label fw-bold" for="authorSelect">Author</label>
          <select class="form-select" aria-label="Default select example" name="authorSelect" id="authorSelect">
            <option value="" disabled selected>Select an author</option>
            <?php            
             foreach($allAuthors as $author) :?>
            <option value="<?= $author['id']; ?>"><?= $author['first_name'] . ' ' . $author['last_name'] ?></option>
            <?php endforeach; ?>
            <small><?= isset($_SESSION['errorCreateBook']['authorSelect']) ? $_SESSION['errorCreateBook']['authorSelect'] : '';
            unset($_SESSION['errorCreateBook']['authorSelect']); ?></small>
          </select>
          </div>
          <div class="mb-3">
          <label class="form-label fw-bold" for="categorySelect">Category</label>
          <select class="form-select" aria-label="Default select example" name="categorySelect" id="categorySelect">
            <option value="" disabled selected>Select a category</option>
            <?php            
             foreach($allCategories as $category) :?>
            <option value="<?= $category['id']; ?>"><?= $category['title']?></option>
            <?php endforeach; ?>
            <small><?= isset($_SESSION['errorCreateBook']['categorySelect']) ? $_SESSION['errorCreateBook']['categorySelect'] : '';
            unset($_SESSION['errorCreateBook']['categorySelect']); ?></small>
          </select>
          </div>


          <div class="mb-3">
            <label class="form-label fw-bold" for="releaseDate">Choose date of release</label>
            <input class="form-control" type="date" name="releaseDate" id="releaseDate">
            <small><?= isset($_SESSION['errorCreateBook']['releaseDate']) ? $_SESSION['errorCreateBook']['releaseDate'] : '';
            unset($_SESSION['errorCreateBook']['releaseDate']); ?></small>
          </div>

          <div class="mb-3">
            <label for="numberOfPages" class="form-label fw-bold text-start"
              >Number of pages</label
            >
            <input
              type="number"
              class="form-control"
              id="numberOfPages"
              name="numberOfPages"
            />
            <small><?= isset($_SESSION['errorCreateBook']['numberOfPages']) ? $_SESSION['errorCreateBook']['numberOfPages'] : '';
            unset($_SESSION['errorCreateBook']['numberOfPages']); ?></small>
          </div>

          <div class="mb-3">
            <label for="imageUrl" class="form-label fw-bold text-start"
              >Enter image URL of cover</label
            >
            <input
              type="text"
              class="form-control"
              id="imageUrl"
              name="imageUrl"
            />
            <small><?= isset($_SESSION['errorCreateBook']['imageUrl']) ? $_SESSION['errorCreateBook']['imageUrl'] : '';
            unset($_SESSION['errorCreateBook']['imageUrl']); ?></small>
          </div>
          <button type="submit" class="btn btn-primary">Add book</button>
        </form>
      </div>

        <!-- editing and deleting an existing book -->
      <div class="col-12 col-md-4">
      <form
          action="editBook.php"
          method="POST"
          class="bg-light text-dark  p-5 rounded"
          id="editDeleteBookForm"
        >
          <h1 class="mb-5 text-center">Edit existing book</h1>

          <small><?= isset($_SESSION['successEditBook']) ? $_SESSION['successEditBook'] : ''; 
          unset($_SESSION['successEditBook']);?></small>

          <small><?= isset($_SESSION['successDeleteBookNew']) ? $_SESSION['successDeleteBookNew'] : ''; 
          unset($_SESSION['successDeleteBookNew']);?></small>

           <!--book Select-->
           <div class="mb-3">
          <label class="form-label fw-bold" for="editChooseBook">Choose a book to edit</label>
          <select class="form-select" aria-label="Default select example" name="editChooseBook" id="editChooseBook">
            <option value="" disabled selected>Select a book</option>
            <?php            
             foreach($allBooks as $book) :?>
            <option value="<?= $book['id']; ?>"><?=$book['id'] . '. ' . $book['title'] ?></option>
            <?php endforeach; ?>
            <small><?= isset($_SESSION['errorEditBook']['editChooseBook']) ? $_SESSION['errorEditBook']['editChooseBook'] : '';
            unset($_SESSION['errorEditBook']['editChooseBook']); ?></small>

            <small><?= isset($_SESSION['errorDeleteBookNew']['editChooseBook']) ? $_SESSION['errorDeleteBookNew']['editChooseBook'] : '';
            unset($_SESSION['errorDeleteBookNew']['editChooseBook']); ?></small>
          </select>
          </div>

          <div class="mb-3">
            <label for="editTitle" class="form-label fw-bold text-start"
              >Title</label
            >
            <input
              type="text"
              class="form-control"
              id="editTitle"
              name="editTitle"
            />
            <small><?= isset($_SESSION['errorEditBook']['editTitle']) ? $_SESSION['errorEditBook']['editTitle'] : '';
            unset($_SESSION['errorEditBook']['editTitle']);
             ?></small>
          </div>
          
        <!--author Select-->
          <div class="mb-3">
          <label class="form-label fw-bold" for="editAuthorForBookSelect">Author</label>
          <select class="form-select" aria-label="Default select example" name="editAuthorForBookSelect" id="editAuthorForBookSelect">
            <option value="" disabled selected>Select an author</option>
            <?php            
             foreach($allAuthors as $author) :?>
            <option value="<?= $author['id']; ?>"><?=$author['id'] . '. ' . $author['first_name'] . ' ' . $author['last_name'] ?></option>
            <?php endforeach; ?>
            <small><?= isset($_SESSION['errorEditBook']['editAuthorForBookSelect']) ? $_SESSION['errorEditBook']['editAuthorForBookSelect'] : '';
            unset($_SESSION['errorEditBook']['editAuthorForBookSelect']); ?></small>

            <small><?= isset($_SESSION['errorDeleteBookNew']['editAuthorForBookSelect']) ? $_SESSION['errorDeleteBookNew']['editAuthorForBookSelect'] : '';
            unset($_SESSION['errorDeleteBookNew']['editAuthorForBookSelect']); ?></small>
          </select>
          </div>

          <!---Category select-->
          <div class="mb-3">
          <label class="form-label fw-bold" for="editCategoryForBookSelect">Category</label>
          <select class="form-select" aria-label="Default select example" name="editCategoryForBookSelect" id="editCategoryForBookSelect">
            <option value="" disabled selected>Select a category</option>
            <?php            
             foreach($allCategories as $category) :?>
            <option value="<?= $category['id']; ?>"><?=$category['id'] . '. ' . $category['title'] ?></option>
            <?php endforeach; ?>
            <small><?= isset($_SESSION['errorEditBook']['editCategoryForBookSelect']) ? $_SESSION['errorEditBook']['editCategoryForBookSelect'] : '';
            unset($_SESSION['errorEditBook']['editCategoryForBookSelect']); ?></small>

            <small><?= isset($_SESSION['errorDeleteBookNew']['editCategoryForBookSelect']) ? $_SESSION['errorDeleteBookNew']['editCategoryForBookSelect'] : '';
            unset($_SESSION['errorDeleteBookNew']['editCategoryForBookSelect']); ?></small>
          </select>
          </div>

          <div class="mb-3">
            <label for="editReleaseDate" class="form-label fw-bold text-start"
              >Choose date of release</label
            >
            <input
              type="date"
              class="form-control"
              id="editReleaseDate"
              name="editReleaseDate"
            />
            <small><?= isset($_SESSION['errorEditBook']['editReleaseDate']) ? $_SESSION['errorEditBook']['editReleaseDate'] : '';
            unset($_SESSION['errorEditBook']['editReleaseDate']);
             ?></small>
          </div>

          <div class="mb-3">
            <label for="editNumberOfPages" class="form-label fw-bold text-start"
            >Number of pages</label
            >
            <input
              type="number"
              class="form-control"
              id="editNumberOfPages"
              name="editNumberOfPages"
              />
              <small><?= isset($_SESSION['errorEditBook']['editNumberOfPages']) ? $_SESSION['errorEditBook']['editNumberOfPages'] : '';
            unset($_SESSION['errorEditBook']['editNumberOfPages']); ?></small>
          </div>

          <div class="mb-3">
            <label for="editImageUrl" class="form-label fw-bold text-start"
              >Image Url for cover</label
              >
            <input type="text" class="form-control" name="editImageUrl" id="editImageUrl" />
            <small><?= isset($_SESSION['errorEditBook']['editImageUrl']) ? $_SESSION['errorEditBook']['editImageUrl'] : '';
            unset($_SESSION['errorEditBook']['editImageUrl']); ?></small>
          </div>

          <input type="hidden" id="actionType" name="actionType" value="delete">

          <button type="submit" class="btn btn-warning" name="editBookBtn">Edit book</button>
          <button type="button" id="deleteBookNewBtn" class="btn btn-danger" name="deleteBookNewBtn">Delete book</button>
      </form>
      </div>

      <!-- restore deleted books -->
      <div class="col-12 col-md-4">
            <form action="restoreBook.php" method="POST" class="bg-light text-dark p-5 rounded mb-4">
                <h1 class="mb-5 text-center">Restore deleted Book</h1>
                <small><?= isset($_SESSION['successRestoreBook']) ? $_SESSION['successRestoreBook'] : ''; 
                unset($_SESSION['successRestoreBook']);?></small>
                <small><?= isset($_SESSION['errorRestoreBook']) ? $_SESSION['errorRestoreBook'] : ''; 
                unset($_SESSION['errorRestoreBook']);?></small>
                <div class="mb-3">
                    <label class="form-label fw-bold" for="restoreBookSelect">Book</label>
                    <select class="form-select" aria-label="Default select example" name="restoreBookSelect" id="restoreBookSelect">
                        <option value="" disabled selected>Select an Book</option>
                        <?php foreach($allDeletedBooks as $book) : ?>
                            <option value="<?= $book['id']; ?>"><?= $book['id'] . '. ' . $book['title']  ?></option>
                        <?php endforeach; ?>
                        <small><?= isset($_SESSION['errorRestoreBook']['restoreBookSelect']) ? $_SESSION['errorRestoreBook']['restoreBookSelect'] : '';
                        unset($_SESSION['errorRestoreBook']['restoreBookSelect']); ?></small>
                    </select>
                </div>
                <button type="submit" class="btn btn-danger" name="restoreBookBtn">Restore Book</button>
            </form>
        </div>
      </div>
    </div>

      <!-- categories managment -->
      <div id="categorySection" class="container-fluid centered-form d-none">

     <div class="row justify-content-center">
       <!-- add new category-->
       <div class="col-12 col-md-4">
      <form
          action="addCategory.php"
          method="POST"
          class="bg-light text-dark p-5 rounded"
        >
          <h1 class="mb-5 text-center">Add a new category!</h1>
          <small><?= isset($_SESSION['successCreateCategory']) ? $_SESSION['successCreateCategory'] : ''; 
          unset($_SESSION['successCreateCategory']);?></small>
          <small><?= isset($_SESSION['errorCreateCategory']['existingCategory']) ? $_SESSION['errorCreateCategory']['existingCategory'] : '';
          unset($_SESSION['errorCreateCategory']['existingCategory']); ?></small>
          <div class="mb-3">
            <label for="categoryName" class="form-label fw-bold text-start"
              >Category name</label
            >
            <input
              type="text"
              class="form-control"
              id="categoryName"
              name="categoryName"
            />
            <small><?= isset($_SESSION['errorCreateCategory']['categoryName']) ? $_SESSION['errorCreateCategory']['categoryName'] : '';
            unset($_SESSION['errorCreateCategory']['categoryName']); ?></small>
          </div>
          <button type="submit" class="btn btn-primary">Add category</button>
        </form>
      </div>

         <!-- editing and deleting an existing category -->
         <div class="col-12 col-md-4">
         <form
          action="editCategory.php"
          method="POST"
          class="bg-light text-dark p-5 rounded"
        >
          <h1 class="mb-5 text-center">Edit existing category</h1>

          <small><?= isset($_SESSION['successEditCategory']) ? $_SESSION['successEditCategory'] : ''; 
          unset($_SESSION['successEditCategory']);?></small>

          <small><?= isset($_SESSION['successDeleteCategory']) ? $_SESSION['successDeleteCategory'] : ''; 
          unset($_SESSION['successDeleteCategory']);?></small>
          

          <div class="mb-3">
          <label class="form-label fw-bold" for="editCategorySelect">Category</label>
          <select class="form-select" aria-label="Default select example" name="editCategorySelect" id="editCategorySelect">
            <option value="" disabled selected>Select a Category</option>
            <?php            
             foreach($allCategories as $category) :?>
            <option value="<?= $category['id']; ?>"><?=$category['id'] . '. ' . $category['title']?></option>
            <?php endforeach; ?>
            <small><?= isset($_SESSION['errorEditCategory']['editCategorySelect']) ? $_SESSION['errorEditCategory']['editCategorySelect'] : '';
            unset($_SESSION['errorEditCategory']['editCategorySelect']); ?></small>

            <small><?= isset($_SESSION['errorDeleteCategory']['editCategorySelect']) ? $_SESSION['errorDeleteCategory']['editCategorySelect'] : '';
            unset($_SESSION['errorDeleteCategory']['editCategorySelect']); ?></small>
          </select>
          </div>

          <div class="mb-3">
            <label for="editCategoryName" class="form-label fw-bold text-start"
              >Category name</label
            >
            <input
              type="text"
              class="form-control"
              id="editCategoryName"
              name="editCategoryName"
            />
            <small><?= isset($_SESSION['errorEditCategory']['editCategoryName']) ? $_SESSION['errorEditCategory']['editCategoryName'] : '';
            unset($_SESSION['errorEditCategory']['editCategoryName']);
             ?></small>
          </div>
          
          <button type="submit" class="btn btn-warning" name="editCategoryBtn">Edit Category</button>
          <button type="submit" class="btn btn-danger" name="deleteCategoryBtn">Delete Category</button>
        </form>
         </div>

        <!-- restore deleted categories -->
      <div class="col-12 col-md-4">
            <form action="restoreCategory.php" method="POST" class="bg-light text-dark p-5 rounded mb-4">
                <h1 class="mb-5 text-center">Restore deleted Category</h1>
                <small><?= isset($_SESSION['successRestoreCategory']) ? $_SESSION['successRestoreCategory'] : ''; 
                unset($_SESSION['successRestoreCategory']);?></small>
                <small><?= isset($_SESSION['errorRestoreCategory']) ? $_SESSION['errorRestoreCategory'] : ''; 
                unset($_SESSION['errorRestoreCategory']);?></small>
                <div class="mb-3">
                    <label class="form-label fw-bold" for="restoreCategorySelect">Category</label>
                    <select class="form-select" aria-label="Default select example" name="restoreCategorySelect" id="restoreCategorySelect">
                        <option value="" disabled selected>Select an Category</option>
                        <?php foreach($allDeletedCategories as $category) : ?>
                            <option value="<?= $category['id']; ?>"><?= $category['id'] . '. ' . $category['title']  ?></option>
                        <?php endforeach; ?>
                        <small><?= isset($_SESSION['errorRestoreCategory']['restoreCategorySelect']) ? $_SESSION['errorRestoreCategory']['restoreCategorySelect'] : '';
                        unset($_SESSION['errorRestoreCategory']['restoreCategorySelect']); ?></small>
                    </select>
                </div>
                <button type="submit" class="btn btn-danger" name="restoreCategoryBtn">Restore Category</button>
            </form>
        </div>
     </div>
      </div>


        <!-- comments managment -->
    <div id="commentSection" class="container-fluid centered-form d-none">
        <div class="row justify-content-center">
          <!---Pending comments--->
            <div class="col-12 col-md-4">
                <h1>Manage Pending Comments</h1>
                <?php foreach ($allPendingComments as $comment) : ?>
                    <div class="comment bg-light text-dark p-3 my-3 mx-2 rounded row">
                        <h3><?= $comment['username']; ?> for book <?= $comment['book_title']?> said:</h3>
                        <p><i>"<?= $comment['comment_text']; ?>"</i></p>
                        <small><?= $comment['created_at']; ?></small>
                        <form action="managePendingComment.php" method="POST" class="mt-3">
                            <input type="hidden" name="commentId" value="<?= $comment['id']; ?>" />
                            <button type="submit" name="approveComment" class="btn btn-success">Approve</button>
                            <button type="submit" name="denyComment" class="btn btn-danger">Deny</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <!----Approved comments---->
            <div class="col-12 col-md-4">
                <h1>Manage Approved Comments</h1>
                <?php foreach ($allApprovedComments as $comment) : ?>
                    <div class="comment bg-light text-dark p-3 my-3 mx-2 rounded row">
                        <h3><?= $comment['username']; ?> for book <?= $comment['book_title']?> said:</h3>
                        <p><i>"<?= $comment['comment_text']; ?>"</i></p>
                        <small><?= $comment['created_at']; ?></small>
                        <form action="manageApprovedComment.php" method="POST" class="mt-3">
                            <input type="hidden" name="approvedCommentId" value="<?= $comment['id']; ?>" />
                            <button type="submit" name="denyApprovedComment" class="btn btn-danger">Deny</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

              <!----Denied comments---->
              <div class="col-12 col-md-4">
                <h1>Manage Denied Comments</h1>
                <?php foreach ($allDeniedComments as $comment) : ?>
                    <div class="comment bg-light text-dark p-3 my-3 mx-2 rounded row">
                        <h3><?= $comment['username']; ?> for book <?= $comment['book_title']?> said:</h3>
                        <p><i>"<?= $comment['comment_text']; ?>"</i></p>
                        <small><?= $comment['created_at']; ?></small>
                        <form action="manageDeniedComment.php" method="POST" class="mt-3">
                            <input type="hidden" name="denyCommentId" value="<?= $comment['id']; ?>" />
                            <button type="submit" name="restoreDeniedComment" class="btn btn-success">Restore</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
   

 
    <?php include 'footer.php'; ?>
         
         <script
         src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>
        
        <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"
        ></script>
        <script src="./js/adminPage.js"></script>
    </body>
</html>

