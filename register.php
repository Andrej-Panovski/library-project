<?php

require_once './classes/autoload.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
    $username = $_POST['username'];
    $password = $_POST['password'];
    


    $user = new User();

    $errors = [];

    if(isset($_POST['register'])){
        if(empty($username)){
            $errors['username'] = "Username can't be empty";
        }elseif (!preg_match('/^[a-zA-Z][a-zA-Z0-9]{4,}$/', $username)) {
            $errors['username'] = 'Username must begin with letter and atleast 5 charachters long.';
        }
    
        if(empty($password)){
            $errors['password'] = "Password can't be empty";
        }elseif (!preg_match('/^(?=.*\d)(?=.*[A-Za-z])[0-9A-Za-z!@#$%]{8,}$/', $password)) {
            $errors['password'] = 'Password must be 8 charachters long, contain one uppercase letter, one lowercase letter, one number and one special charachter.';
        }
    
    
        if($user->isUsernameTaken($username)){
            $errors['usernameTaken'] = 'This username is already taken';
        }
    
        if(!empty($errors)){
            $_SESSION['errorRegister'] = $errors;
            header('Location: registerPage.php');
            exit();
        }
    
        $user->addUser($username, $password);
        $_SESSION['successRegister'] = 'User registered successfully!';
        header('Location: registerPage.php');
        exit();
    }

    if(isset($_POST['login'])){
        header('Location: loginPage.php');
        exit();
    }
}