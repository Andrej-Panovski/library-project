<?php

require_once './classes/autoload.php';

$category = new Category();
$book = new Book();

$categoryFilter = isset($_GET['categories']) ? explode(',', $_GET['categories']) : null;

$allBooks = $book->getAllBooks($categoryFilter);
$allCategories = $category->getAllCategories();

$logged = false; 

if(isset($_SESSION['username'])){
  $logged = true;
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
        <a class="navbar-brand" href="index.php">
            <img src="./images/Brainster.co_.png" alt="LOGO" />
        </a>
        <div class="ms-auto">
            <?php if (!$logged) { ?>
                <a class="btn btn-primary me-2" href="loginPage.php">Login</a>
                <a class="btn btn-success me-2" href="registerPage.php">Register</a>
            <?php } else { ?>
                <a class="btn btn-danger me-2" href="logOut.php">Log-Out</a>
            <?php } ?>
        </div>
    </div>
</nav>

<h1 class="text-center my-5">Welcome, <br> <?php echo isset($_SESSION['username']) ? $_SESSION['username'] . '!' : 'Log in for the full experience!' ?></h1>

<div class="container categories my-5 row">
    <div >
        <p>Select a category:</p>
        <form class="row" id="categoriesForm">
            <?php
            foreach ($allCategories as $category) {
                echo '<div class="col-1 mb-3 mx-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="categories[]" value="' . $category['title'] . '" id="category_' . $category['id'] . '" onchange="updateBooks()">
                            <label class="form-check-label" for="category_' . $category['id'] . '">
                                ' . $category['title'] . '
                            </label>
                        </div>
                      </div>';
            }
            ?> 
        </form>
    </div>
</div>

<div class="container my-5 row" id="booksContainer">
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

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
<script>
    // Function to fetch filtered books based on selected categories
    function updateBooks() {
        const selectedCategories = [];
        document.querySelectorAll('input[name="categories[]"]:checked').forEach((checkbox) => {
            selectedCategories.push(checkbox.value);
        });

        fetch('getFilteredBooks.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ categories: selectedCategories })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayBooks(data.books);
            } else {
                console.error("Error fetching filtered books:", data.message);
            }
        })
        .catch(error => {
            console.error("Error:", error);
        });
    }

    // Function to display books in the container
    function displayBooks(books) {
        const booksContainer = document.getElementById('booksContainer');
        booksContainer.innerHTML = ''; // Clear the existing books

        books.forEach(book => {
            const bookElement = document.createElement('div');
            bookElement.className = 'col-sm-6 col-md-4 col-lg-3 mb-4';
            bookElement.innerHTML = `
                <a class="card" href="bookPage.php?id=${book.id}" class="card-link" data-categories="${book.categoryName}">
                    <div class="card" id="book-${book.id}">
                        <img src="${book.image}" class="card-img-top" alt="Cover">
                        <div class="card-body">
                            <h5 class="card-title">${book.title}</h5>
                            <p class="card-text">Category: ${book.categoryName}</p>
                        </div>
                    </div>
                </a>
            `;
            booksContainer.appendChild(bookElement);
        });
    }

    // Initial load to fetch all books
    document.addEventListener('DOMContentLoaded', () => {
        updateBooks();
    });

    // Event listener for checkbox changes to update books
    document.querySelectorAll('input[name="categories[]"]').forEach((checkbox) => {
        checkbox.addEventListener('change', updateBooks);
    });
</script>
</body>
</html>
