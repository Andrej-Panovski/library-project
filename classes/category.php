<?php


class Category{

    private PDO $connection;

    protected DB $db;

    protected string $table = 'categories';

    public function __construct(){
        $this->db = DB::getInstance();
        $this->connection = $this->db->getConnection();
    }

    public function getAllCategories(){
       $query = "SELECT * FROM {$this->table} WHERE is_deleted IS NULL";
       $stmt = $this->connection->prepare($query);
       $stmt->execute();

       return $stmt->fetchAll();
    }

    public function addCategory($title){
        $query = "INSERT INTO {$this->table} (title) VALUES (:title)";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':title' , $title); 

        return $stmt->execute();
    }

    public function getCategoryByName($categoryName){
        $query = "SELECT * FROM {$this->table} WHERE title = :categoryName AND is_deleted IS NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':categoryName', $categoryName);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function getCategoryById($categoryId){
        $query = "SELECT * FROM {$this->table} WHERE id = :categoryId AND is_deleted IS NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':categoryId', $categoryId);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function getCategoryIdByName($categoryName){
        $query = "SELECT id FROM {$this->table} WHERE title = :categoryName";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':categoryName', $categoryName);
        $stmt->execute();
        $category = $stmt->fetch();

        return $category['id'];
    }

    public function updateCategory($categoryId, $title){
        $query = "UPDATE {$this->table} SET title = :title WHERE id = :categoryId AND is_deleted IS NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':categoryId', $categoryId);

        return $stmt->execute();
    }

    public function softDeleteCategory($categoryId){
        $query = "UPDATE {$this->table} SET is_deleted = NOW() WHERE id = :categoryId AND is_deleted IS NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':categoryId', $categoryId);

        return $stmt->execute();
    }

    public function getDeletedCategories(){
        $query = "SELECT * FROM {$this->table} WHERE is_deleted IS NOT NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function restoreCategory($categoryId){
        $query = "UPDATE {$this->table} SET is_deleted = NULL WHERE id = :categoryId AND is_deleted IS NOT NULL";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':categoryId', $categoryId);

        return $stmt->execute();
    }
}