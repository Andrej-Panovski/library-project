<?php

require_once './classes/autoload.php';

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    if(!isset($_SESSION['username'])){
        echo json_encode(['success' => false, 'message' => 'Log in to submit a note']);
        exit();
    }

    $userId = $_SESSION['userId'];
    $bookId = isset($_POST['bookId']) ? $_POST['bookId'] : null;
    $noteText = $_POST['noteText'];   

    $note =  new Note();
    $added = $note->addNoteAndReturnId($userId, $bookId, $noteText);

    if($added){
        echo json_encode(['success' => true, 'message' => 'Note added' , 'noteId' => $added]);
    }else{
        echo json_encode(['success' => false, 'message' => 'Error submitting note']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

