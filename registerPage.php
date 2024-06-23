<?php

require_once './classes/autoload.php';

?>

<!DOCTYPE html>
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
    <div class="d-flex justify-content-center align-items-center centered-form">
      <div class="container col-md-6">
        <form
          action="register.php"
          method="POST"
          class="bg-light text-dark p-5 rounded"
        >
          <h1 class="mb-5 text-center">Register user!</h1>
          <p><?= isset($_SESSION['successRegister']) ? $_SESSION['successRegister'] : "" ?></p>
          <div class="mb-3">
            <label for="username" class="form-label fw-bold text-start"
              >Username</label
            >
            <input
              type="text"
              class="form-control"
              id="username"
              name="username"
            />
            <small><?= !empty($_SESSION['errorRegister']['username']) ? $_SESSION['errorRegister']['username'] : ''; ?></small>
                  <small><?= !empty($_SESSION['errorRegister']['usernameTaken']) ? $_SESSION['errorRegister']['usernameTaken'] : ''; ?></small>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label fw-bold text-start"
              >Password</label
            >
            <input
              type="password"
              class="form-control"
              id="password"
              name="password"
            />
            <small><?= !empty($_SESSION['errorRegister']['password']) ? $_SESSION['errorRegister']['password'] : ''; ?></small>
          </div>
          <button name="register" type="submit" class="btn btn-primary">Register</button>
        <?php 
          echo isset($_SESSION['successRegister']) ? 
          '<button name="login" type="submit" class="btn btn-success">Log In</button'  : "" ?>
        </form>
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
  </body>
</html>

<?php
unset($_SESSION['errorRegister']);
unset($_SESSION['successRegister']);

