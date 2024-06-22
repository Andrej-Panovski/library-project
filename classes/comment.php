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

    public function getCommentByUserAndBookId($userId, $bookId){
        $query = "SELECT * FROM {$this->table} WHERE user_id = :userId AND book_id = :bookId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':bookId', $bookId);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getCommentInfoByUserId($userId, $bookId){
        $query = "SELECT c.id AS comment_id, c.user_id, c.book_id, c.comment_text, c.approved, c.created_at, c.denied,
                  u.username, u.id,
                  b.title, b.id 
                  FROM {$this->table} c
                  INNER JOIN users u ON c.user_id = u.id
                  INNER JOIN books b ON c.book_id = b.id
                  WHERE u.id = :userId AND b.id = :bookId";
        $stmt =  $this->connection->prepare($query);
        $stmt->bindParam('userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam('bookId', $bookId, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetch();
    }

    public function approveComment($commentId){
        $query = "UPDATE {$this->table} SET approved = 1 , denied = 0 WHERE id = :commentId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':commentId', $commentId);
        
        return $stmt->execute();
    }

    public function denyComment($commentId){
        $query = "UPDATE {$this->table} SET denied = 1 , approved = 0 WHERE id = :commentId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':commentId', $commentId);
        
        return $stmt->execute();
    }

    public function deleteComment($commentId){ 
        $query = "DELETE FROM {$this->table} WHERE id = :commentId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':commentId', $commentId);
    
        return $stmt->execute();
    }
}