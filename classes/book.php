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

    public function getAllBooks($categoryFilter = null) {
        $query = "SELECT 
                b.id, 
                b.title, 
                b.release_date, 
                b.num_of_pages, 
                b.image, 
                b.is_deleted,
                a.first_name, 
                a.last_name, 
                a.short_bio,
                c.title AS categoryName 
            FROM {$this->table} b 
            INNER JOIN authors a ON b.author_id = a.id
            INNER JOIN categories c ON b.category_id = c.id
            WHERE b.is_deleted IS NULL
        ";
    
        if ($categoryFilter) {
            $placeholders = implode(',', array_fill(0, count($categoryFilter), '?'));
            $query .= " AND c.title IN ($placeholders)";
        }
    
        $stmt = $this->connection->prepare($query);
    
        if ($categoryFilter) {
            foreach ($categoryFilter as $index => $category) {
                $stmt->bindValue($index + 1, $category);
            }
        }
    
        $stmt->execute();
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    public function getBookInfoById($bookId){
        $query = "SELECT b.id, b.title, b.release_date, b.num_of_pages, b.image,
                  a.first_name, a.last_name, a.short_bio,
                  c.title AS categoryName
                  FROM {$this->table} b
                  INNER JOIN authors a ON b.author_id = a.id
                  INNER JOIN categories c ON b.category_id = c.id
                  WHERE b.id = :bookId";
        $stmt =  $this->connection->prepare($query);
        $stmt->bindParam('bookId', $bookId, PDO::PARAM_INT);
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

    public function getDeletedBooks(){
        $query = "SELECT * FROM {$this->table} WHERE is_deleted IS NOT NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function restoreBook($bookId){
        $query = "UPDATE {$this->table} SET is_deleted = NULL WHERE id = :bookId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':bookId', $bookId);

        return $stmt->execute();
    }
}