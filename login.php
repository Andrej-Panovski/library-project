<?php

require_once './classes/autoload.php';

$username = $_POST['username'];
$password = $_POST['password'];

$user = new User();
$userData = $user->getAll();


foreach($userData as $info){
    if($info['username'] === $username && password_verify($password, $info['password'])){
       session_start();
       $_SESSION['username'] = $info['username'];
       header('Location: index.php');
    }
    else{
        echo 'wrong';
    }
}
