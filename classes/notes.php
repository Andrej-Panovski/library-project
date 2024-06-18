<?php

class Note{
    
    private PDO $connection;

    protected DB $db;

    protected string $table = 'notes';

    public function __construct(){
        $this->db = DB::getInstance();
        $this->connection = $this->db->getConnection();
    }

    public function addNote($userId, $bookId, $note){
        $query = "INSERT INTO {$this->table} (user_id, book_id, note_text)
        VALUES (:userId, :bookId, :note)";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':bookId', $bookId);
        $stmt->bindParam(':note', $note);

        return $stmt->execute();
    }

    public function getNoteByBookId($bookId){
        $query = "SELECT * FROM {$this->table} WHERE book_id = :bookId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':bookId', $bookId);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function updateNote($noteId, $note){
        $query = "UPDATE {$this->table} SET note_text = :note WHERE id = :noteId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':noteId', $noteId);
        $stmt->bindParam(':note', $note);

        return $stmt->execute();
    }

    public function deleteNote($noteId){
        $query = "DELETE FROM {$this->table} WHERE id = :noteId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':noteId', $noteId);
        
        return $stmt->execute();
    }

    public function getNotesByUserAndBook($username, $bookId){
        $query = "SELECT {$this->table}.*, users.username
                  FROM {$this->table}
                  JOIN users ON {$this->table}.user_id = users.id
                  WHERE users.username = :username AND {$this->table}.book_id = :bookId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':bookId', $bookId);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}