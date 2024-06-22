<?php

require_once './classes/autoload.php';

header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['username'])) {
        echo json_encode(['success' => false, 'message' => 'Log in to edit a note']);
        exit();
    }
    $username = $_SESSION['username'];
    $noteText = $_POST['noteText'];
    $bookId = isset($_POST['bookId']) ? $_POST['bookId'] : null;
    $note = new Note();
    
    $noteId = $note->getNoteId($noteText);


  $updated = $note->updateNote($noteId, $noteText);

    if ($updated) {
        echo json_encode(['success' => true, 'message' => 'Note edited successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error editing note']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
