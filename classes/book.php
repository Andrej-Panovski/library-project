<?php

class Book{
    
    protected PDO $connection;

    private DB $db;

    protected string $table = 'books';

    public function __construct(){
        $this->db = DB::getInstance();
        $this->connection = $this->db->getConnection();
    }

    public function addBook($title, $authorId, $categoryId, $releaseDate, $numPages, $imageUrl){
        $query = "INSERT INTO {$this->table} (title, author_id, category_id, release_date, num_of_pages, image)
        VALUES (:title, :authorId, :categoryId, :releaseDate, :numPages, :imageUrl)";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':authorId', $authorId);
        $stmt->bindParam(':categoryId', $categoryId);
        $stmt->bindParam(':releaseDate', $releaseDate);
        $stmt->bindParam(':numPages', $numPages);
        $stmt->bindParam(':imageUrl', $imageUrl);

        return $stmt->execute();
    }

    public function getAllBooks(){
        $query = "SELECT * FROM {$this->table} WHERE is_deleted IS NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function updateBook($bookId, $title, $authorId, $categoryId, $releaseDate, $numPages, $imageUrl){
        $query = "UPDATE {$this->table} 
        SET title = :title, 
        author_id = :authorId, 
        category_id = :categoryId, 
        release_date = :releaseDate, 
        num_of_pages = :numPages, 
        image = :imageUrl
        WHERE id = :bookId AND is_deleted IS NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':bookId', $bookId);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':authorId', $authorId);
        $stmt->bindParam(':categoryId', $categoryId);
        $stmt->bindParam(':releaseDate', $releaseDate);
        $stmt->bindParam(':numPages', $numPages);
        $stmt->bindParam(':imageUrl', $imageUrl);

        return $stmt->execute();
    }

    public function getBookById($bookId){
        $query = "SELECT * FROM {$this->table} WHERE id = :bookId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':bookId', $bookId);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function getBookByName($title){
        $query = "SELECT * FROM {$this->table} WHERE title = :title";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function deleteBook($bookId){
        $query = "UPDATE {$this->table} SET is_deleted = NOW() WHERE id = :bookId AND is_deleted IS NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':bookId', $bookId);
        
        return $stmt->execute();
    }
}