<?php
require_once './classes/autoload.php';

header('Content-Type: application/json');


if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'Log in to view notes']);
    exit();
}


$username = $_SESSION['username'];
$user = new User();

$userId = $user->getUserId($username);


$bookId = isset($_GET['bookId']) ? $_GET['bookId'] : null;

if ($bookId) {
    $note = new Note();
    $notes = $note->getNotesByUserAndBook($userId, $bookId);

    if ($notes) {
        echo json_encode(['success' => true, 'notes' => $notes]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No notes found for this user and book']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid book ID']);
}

