<?php

class Comment{
    
    private PDO $connection;

    protected DB $db;

    protected string $table = 'comments';

    public function __construct(){
        $this->db = DB::getInstance();
        $this->connection = $this->db->getConnection();
    }

    public function addComment($userId, $bookId, $comment){
        $query = "INSERT INTO {$this->table} (user_id, book_id, comment_text)
        VALUES (:userId, :bookId, :comment)";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':bookId', $bookId);
        $stmt->bindParam(':comment', $comment);

        return $stmt->execute();
    }

    public function getAllPendingComments(){
        $query = "SELECT c.*, u.username AS username, b.title AS book_title
        FROM comments c
        JOIN users u ON c.user_id = u.id
        JOIN books b ON c.book_id = b.id
        WHERE c.approved = 0 AND c.denied = 0";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getAllDeniedComments(){
        $query = "SELECT c.*, u.username AS username, b.title AS book_title
        FROM comments c
        JOIN users u ON c.user_id = u.id
        JOIN books b ON c.book_id = b.id
        WHERE c.approved = 0 AND c.denied = 1";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getAllApprovedComments(){
        $query = "SELECT c.*, u.username AS username, b.title AS book_title
        FROM {$this->table} c
        JOIN users u ON c.user_id = u.id
        JOIN books b ON c.book_id = b.id
        WHERE c.approved = 1 AND c.denied = 0";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getCommentsByBookId($bookId){
        $query = "SELECT c.id, c.comment_text, c.approved, c.created_at,
        u.id, u.username,
        b.id, b.title
        FROM {$this->table} c
        JOIN users u ON c.user_id = u.id
        JOIN books b ON c.book_id = b.id
        WHERE b.id = :bookId AND c.approved = 1";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':bookId', $bookId);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function approveComment($commentId){
        $query = "UPDATE {$this->table} SET approved = 1 WHERE id = :commentId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':commentId', $commentId);
        
        return $stmt->execute();
    }

    public function denyComment($commentId){
        $query = "UPDATE {$this->table} SET denied = 1 WHERE id = :commentId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':commentId', $commentId);
        
        return $stmt->execute();
    }
}