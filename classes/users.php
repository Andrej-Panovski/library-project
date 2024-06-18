<?php

class User{

    private PDO $connection;

    protected string $table = 'users';

    protected DB $db;

    public function __construct()
    {
        $this->db = DB::getInstance();
        $this->connection = $this->db->getConnection();
    }

    public function getAll(){
        $query = "SELECT * FROM {$this->table}";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function addUser($username, $password){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO {$this->table} (username, password) VALUES(:username, :password)";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashedPassword);

        $stmt->execute();
    }

    public function isUsernameTaken($username){
    $query = "SELECT 1 FROM {$this->table} WHERE username = :username LIMIT 1";
    $stmt = $this->connection->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $result = $stmt->fetch();

    return $result !== false;
}
    public function getUserId($username){
        $query = "SELECT id FROM {$this->table} WHERE username = :username";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
    }
}