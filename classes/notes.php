<?php

class Note{
    
    private PDO $connection;

    protected DB $db;

    protected string $table = 'notes';

    public function __construct(){
        $this->db = DB::getInstance();
        $this->connection = $this->db->getConnection();
    }

    public function addNoteAndReturnId($userId, $bookId, $note) {
        $query = "INSERT INTO {$this->table} (user_id, book_id, note_text)
        VALUES (:userId, :bookId, :note)";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':userId', $userId);
        $stmt->bindParam(':bookId', $bookId);
        $stmt->bindParam(':note', $note);

        if ($stmt->execute()) {
            return $this->connection->lastInsertId(); // Fetch the last inserted ID
        } else {
            return false;
        }
    }

    public function getNoteId($noteText){
        $query = "SELECT id FROM {$this->table} WHERE note_text = :noteText";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':noteText', $noteText);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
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

    public function getNotesByUserAndBook($username, $bookId) {
        $query = "SELECT {$this->table}.id AS noteId, {$this->table}.note_text 
                  FROM {$this->table}
                  JOIN users ON {$this->table}.user_id = users.id
                  WHERE users.username = :username AND {$this->table}.book_id = :bookId";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':bookId', $bookId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}