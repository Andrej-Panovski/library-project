<?php

require_once './classes/autoload.php';

$bookId = isset($_GET['id']) ? $_GET['id'] : null;

$user = new User();

$book =  new Book();

$note =  new Note();

$comment = new Comment();

if(isset($_SESSION['username'])){
    $loggedIn = true;
    $username = $_SESSION['username'];
    $userId = $user->getUserId($username);
    $userNotes = $note->getNotesByUserAndBook($username, $bookId);
}else{
    $loggedIn = false;
}

$bookComments = $comment->getCommentsByBookId($bookId);
$selectedBook = $book->getBookInfoById($bookId);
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
        <a class="navbar-brand" href="index.php"
          ><img src="./images/Brainster.co_.png" alt="LOGO"
        /></a>
      </div>
    </nav>

    <div class="container my-5">
        <div class="row">
                <div class=" mb-4">
                    <div class="card row flex-row align-items-center">
                        <img src="<?php echo $selectedBook['image'] ?>" class="col-6 img-fluid" alt="Cover">
                        <div class="info col-6">
                            <h1><?php echo $selectedBook['title']?></h1>
                            <p>Author: <?php echo $selectedBook['first_name'] . ' ' . $selectedBook['last_name']?></p>
                            <p>Category: <?php echo $selectedBook['categoryName']?></p>
                            <p>Released on: <?php echo $selectedBook['release_date']?></p>
                            <p>Number of pages: <?php echo $selectedBook['num_of_pages']?></p>
                        </div>
                    </div>
                </div>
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
