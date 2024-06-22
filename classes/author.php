<?php

class Author{

    private PDO $connection;

    protected DB $db;

    protected string $table = 'authors';

    public function __construct(){
        $this->db = DB::getInstance();
        $this->connection = $this->db->getConnection();
    }

    public function addAuthor($firstName, $lastName, $shortBio){
        $query = "INSERT INTO {$this->table} (first_name, last_name, short_bio) 
        VALUES (:firstName, :lastName, :shortBio)";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':firstName', $firstName);
        $stmt->bindParam(':lastName', $lastName);
        $stmt->bindParam(':shortBio', $shortBio);

        return $stmt->execute();
    }

    public function getAllAuthors(){
        $query = "SELECT * FROM {$this->table} WHERE is_deleted IS NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getAuthorById($authorId){
        $query = "SELECT * FROM {$this->table} WHERE id = :authorId AND is_deleted IS NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':authorId', $authorId);

        return $stmt->fetch();
    }

    public function getAuthorByName($firstName, $lastName){
        $query = "SELECT * FROM {$this->table} WHERE first_name = :firstName AND last_name = :lastName";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':firstName', $firstName);
        $stmt->bindParam(':lastName', $lastName);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function getAuthorIdByName($fullName){
        list($firstName, $lastName) = explode(' ', $fullName, 2);
        $query = "SELECT id FROM {$this->table} WHERE first_name = :firstName AND last_name = :lastName";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':firstName', $firstName);
        $stmt->bindParam(':lastName', $lastName);
        $stmt->execute();
        $author = $stmt->fetch();

        return $author['id'];
    }

    public function updateAuthor($authorId, $firstName, $lastName, $shortBio){
        $query = "UPDATE {$this->table} 
        SET first_name = :firstName, last_name = :lastName, short_bio = :shortBio 
        WHERE id = :authorId AND is_deleted IS NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':firstName', $firstName);
        $stmt->bindParam(':lastName', $lastName);
        $stmt->bindParam(':shortBio', $shortBio);
        $stmt->bindParam(':authorId', $authorId);

        return $stmt->execute();
    }

    public function getAuthorInfoById($authorId) {
        $query = "SELECT id, first_name, last_name, short_bio FROM {$this->table} WHERE id = :authorId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':authorId', $authorId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function softDeleteAuthor($authorId){
       $query = "UPDATE {$this->table} SET is_deleted = NOW() WHERE id = :authorId AND is_deleted IS NULL";
       $stmt = $this->connection->prepare($query);
       $stmt->bindParam(':authorId', $authorId);

       return $stmt->execute();
    }

    public function getDeletedAuthors(){
        $query = "SELECT * FROM {$this->table} WHERE is_deleted IS NOT NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function restoreAuthor($authorId){
        $query = "UPDATE {$this->table} SET is_deleted = NULL WHERE id = :authorId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':authorId', $authorId);

        return $stmt->execute();
    }
}