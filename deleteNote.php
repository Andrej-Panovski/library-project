<?php

require_once './classes/autoload.php';

header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['username'])) {
        echo json_encode(['success' => false, 'message' => 'Log in to delete a note']);
        exit();
    }

    $noteId = isset($_POST['noteId']) ? $_POST['noteId'] : null;

    if ($noteId) {
        $note = new Note();
        $deleted = $note->deleteNote($noteId);

        if ($deleted) {
            echo json_encode(['success' => true, 'message' => 'Note deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error deleting note']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Note ID not provided']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
