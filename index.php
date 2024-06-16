<?php

require_once './classes/autoload.php';

$category = new Category();
$book = new Book();

$categoryFilter = isset($_GET['categories']) ? explode(',', $_GET['categories']) : null;

$allBooks = $book->getAllBooks($categoryFilter);
$allCategories = $category->getAllCategories();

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
    <a class="btn btn-primary" href="loginPage.php">Login</a>
    <a class="btn btn-success" href="registerPage.php">Register</a>
    </nav>

    <div class="container categories">
        <?php
        foreach($allCategories as $category){
            echo '<label><input type="checkbox" name="categories[]" value="' . $category['title'] . '" onchange="updateBooks()">' . $category['title'] . '</label>';
        }
        ?> 
    </div>

    <div class="container my-5">
        <div class="row">
            <?php
            foreach ($allBooks as $book) {
                echo '
                <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                    <a class="card" href="bookPage.php?id=' . $book['id'] . '" class="card-link" data-categories="' . $book['categoryName'] . '">
                        <div class="card" id="book-' . $book['id'] . '">
                            <img src="' . $book['image'] . '" class="card-img-top" alt="Cover">
                            <div class="card-body">
                                <h5 class="card-title">' . $book['title'] . '</h5>
                                <p class="card-text">Category: ' . $book['categoryName'] . '</p>
                            </div>
                        </div>
                    </a>
                </div>';
            }
            ?>
        </div>
    </div>


        

        <!-- Bootstrap JavaScript Libraries -->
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
    </body>
</html>
