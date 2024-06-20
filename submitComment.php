<?php

require_once './classes/autoload.php';

// Set the content type to JSON
header('Content-Type: application/json');

$response = [];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_SESSION['username'])) {
            throw new Exception('Log in to submit a comment');
        }

        $userId = $_SESSION['userId'];
        $bookId = isset($_POST['bookId']) ? $_POST['bookId'] : null;
        $text = isset($_POST['text']) ? $_POST['text'] : null;

        if ($bookId === null || $text === null) {
            throw new Exception('Book ID or text is missing');
        }

        $comment = new Comment();
        $userComment = $comment->getCommentByUserAndBookId($userId, $bookId);

        if (!empty($userComment)) {
            throw new Exception('You already have a comment for this book');
        }

        $success = $comment->addComment($userId, $bookId, $text);

        if ($success) {
            $response['success'] = true;
            $response['message'] = 'Comment added';
        } else {
            throw new Exception('Error adding comment');
        }
    } else {
        throw new Exception('Invalid request method');
    }
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

// Output the response as JSON
echo json_encode($response);

