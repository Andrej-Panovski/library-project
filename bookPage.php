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
    //$userId = $_SESSION['userId'];
    $userId = $user->getUserId($username);
    $userNotes = $note->getNotesByUserAndBook($username, $bookId);

    $usersComment = $comment->getCommentInfoByUserId($userId, $bookId);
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
                            <div class="add-comment">
                      <?php
                      if ($loggedIn) { ?>
                        <div id="commentContainer">
                                <h3>Add a comment</h3>
                                <form id="commentAddForm">
                                  <textarea id="commentText" class="form-control"></textarea> 
                                  <button class="btn btn-primary" type="submit">Submit</button>
                                </form>
                                <p id="commentStatus"></p>
                              </div>

                              <div id="noteContainer">
                                <h3>Add a note</h3>
                                <form id="noteAddForm">
                                  <textarea name="noteText" class="form-control noteText"></textarea> 
                                  <button class="btn btn-primary" type="submit">Submit</button>
                                </form>
                                <div id="notesList">

                                </div>
                              </div>
                     <?php }
                      ?>
                    </div>
                        </div>
                    </div>
                </div>
        </div>

       
        </div>
        <!---comments--->
        <h1>Comments</h1>
        <?php if($loggedIn && is_array($usersComment) && ($usersComment['username'] === $username)) { ?>
                   <div class="comment bg-secondary text-dark p-3 my-3 mx-2 rounded row">
                        <h3> <?= $username  ?> for book <?= $selectedBook['title'] ?> said:</h3>
                        <p><?= $usersComment['comment_id'] ?></p>
                        <p><i><?= $usersComment['comment_text'] ?></i></p>
                        <small><?=  $usersComment['created_at'] ?></small>
                        <small><?=  $usersComment['approved'] ? 'Approved' : 'Denied' ?> </small>
                        <form action="deleteComment.php" method="POST" class="mt-3">
                            <input type="hidden" name="bookId" value="<?= $bookId ?>" />
                            <input type="hidden" name="commentId" value="<?= $usersComment['comment_id'] ?>" />
                          <button type="submit" name="deleteComment" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
       <?php } else{
          echo 'You have no comment';
        }?>
                
                <?php foreach ($bookComments as $comment) : ?>
                  <?php if ((isset($_SESSION['username'])) && ($comment['username'] === $username)) continue; ?>
                    <div class="comment bg-light text-dark p-3 my-3 mx-2 rounded row">
                        <h3><?= $comment['username']; ?> for book <?= $selectedBook['title']?> said:</h3>
                        <p><i>"<?= $comment['comment_text']; ?>"</i></p>
                        <small><?= $comment['created_at']; ?></small>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php include 'footer.php'; ?>

<script>
  const userId = <?php echo json_encode($userId);?>;
  console.log("User ID:", userId);
</script>
    <script>
      const bookId = <?php echo json_encode($bookId);?>;
      console.log("PHP bookId:", bookId);
    </script>
    <script src="./js/commentAdd.js"></script>
    <script src="./js/noteAdd.js"></script>
        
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
