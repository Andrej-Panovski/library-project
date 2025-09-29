<?php

require_once './classes/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $user = new User();
    $userData = $user->getAll();

    $errors = [];
    
    
    foreach($userData as $userInfo){
        if($userInfo['username'] === $username && password_verify($password, $userInfo['password'])){
            session_start();
            $_SESSION['username'] = $userInfo['username'];
            $_SESSION['userId'] = $userInfo['id'];
            $_SESSION['role'] = $userInfo['role'];
            if($userInfo['role'] === 'admin'){
                header('Location: adminPage.php');
                exit();
            }
            else{
                header('Location: index.php');
                exit();
            }
        }
        else{
            
            header('Location: loginPage.php');
            
        }
    }
}
