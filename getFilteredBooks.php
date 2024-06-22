<?php

require_once './classes/autoload.php';
header('Content-Type: application/json');

// Decode the JSON request body
$data = json_decode(file_get_contents('php://input'), true);

// Check if categories are set in the request
if (isset($data['categories']) && is_array($data['categories'])) {
    $categories = $data['categories'];
    $book = new Book();

    // Get filtered books based on selected categories
    $filteredBooks = $book->getAllBooks($categories);

    echo json_encode(['success' => true, 'books' => $filteredBooks]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid categories']);
}
