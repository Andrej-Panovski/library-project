<?php


require_once './classes/autoload.php';

$authors =  new Author();
$allAuthors = $authors->getAllAuthors();

$categories = new Category();
$allCategories = $categories->getAllCategories();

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
      .centered-form {
        height: 80vh;
      }
      img {
        width: 15%;
      }
    </style>
    </head>

    <body class="bg-dark text-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
      <div class="container-fluid">
        <a class="navbar-brand" href="#"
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

    
      <div id="authorSection" class="container-fluid d-flex justify-content-around align-items-center centered-form d-none ">
        <form
          action="addAuthor.php"
          method="POST"
          class="bg-light text-dark col-md-3 p-5 rounded"
        >
          <h1 class="mb-5 text-center">Add a new author!</h1>
          <small><?= isset($_SESSION['successCreateAuthor']) ? $_SESSION['successCreateAuthor'] : ''; 
          unset($_SESSION['successCreateAuthor']);?></small>
          <small><?= isset($_SESSION['errorCreateAuthor']['existingAuthor']) ? $_SESSION['errorCreateAuthor']['existingAuthor'] : '';
          unset($_SESSION['errorCreateAuthor']['existingAuthor']); ?></small>
          <div class="mb-3">
            <label for="firstName" class="form-label fw-bold text-start"
              >First name</label
            >
            <input
              type="text"
              class="form-control"
              id="firstName"
              name="firstName"
            />
            <small><?= isset($_SESSION['errorCreateAuthor']['firstName']) ? $_SESSION['errorCreateAuthor']['firstName'] : '';
            unset($_SESSION['errorCreateAuthor']['firstName']);
             ?></small>
          </div>
          <div class="mb-3">
            <label for="lastName" class="form-label fw-bold text-start"
            >Last name</label
            >
            <input
              type="text"
              class="form-control"
              id="lastName"
              name="lastName"
              />
              <small><?= isset($_SESSION['errorCreateAuthor']['lastName']) ? $_SESSION['errorCreateAuthor']['lastName'] : '';
            unset($_SESSION['errorCreateAuthor']['lastName']); ?></small>
          </div>
          <div class="mb-3">
            <label for="shortBio" class="form-label fw-bold text-start"
              >Short bio</label
              >
            <textarea class="form-control" name="shortBio" id="shortBio"></textarea>
            <small><?= isset($_SESSION['errorCreateAuthor']['shortBio']) ? $_SESSION['errorCreateAuthor']['shortBio'] : '';
            unset($_SESSION['errorCreateAuthor']['shortBio']); ?></small>
          </div>
          <button type="submit" class="btn btn-primary">Add author</button>
        </form>
      </div>

      <div id="bookSection" class="container-fluid d-flex justify-content-around align-item-center centered-form d-none">
      <form
          action="addBook.php"
          method="POST"
          class="col-md-3 bg-light text-dark p-5 rounded"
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

      <div id="categorySection" class="container-fluid d-flex justify-content-around align-items-center centered-form d-none">
      <form
          action="addCategory.php"
          method="POST"
          class="col-md-3 bg-light text-dark p-5 rounded"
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

