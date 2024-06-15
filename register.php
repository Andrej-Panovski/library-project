<?php

require_once './classes/autoload.php';

$username = $_POST['username'];
$password = $_POST['password'];

$user = new User();
$user->addUser($username, $password);