<?php

require_once './classes/autoload.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['categories']) && is_array($data['categories'])) {
    $categories = $data['categories'];
    $book = new Book();

    $filteredBooks = $book->getAllBooks($categories);

    echo json_encode(['success' => true, 'books' => $filteredBooks]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid categories']);
}
