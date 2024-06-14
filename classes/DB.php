<?php

class DB{

    private static ?self $instance = null;

    private PDO $connection;

    private function __construct(){
        $dsn = 'mysql:host=localhost;dbname=brainster-library';
        $username = 'root';
        $password = '';
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        $this->connection = $pdo;
    }

    public static function getInstance(): self{
        if(!self::$instance){
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getConnection(){
        return $this->connection;
    }
}