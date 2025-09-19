<?php
// delete_note.php
session_start();
require '../includes/db.php';

if (isset($_GET['id'])) {
    $noteId = $_GET['id'];

    // Ensure the note belongs to the logged-in user
    $stmt = $pdo->prepare("SELECT * FROM notes WHERE id = ? AND user_id = ?");
    $stmt->execute([$noteId, $_SESSION['user_id']]);
    $note = $stmt->fetch();

    if ($note) {
        // Delete the note
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
        $stmt->execute([$noteId, $_SESSION['user_id']]);

        // Redirect back to the homepage after deletion
        header('Location: ../homepage.php');
        exit;
    } else {
        // Redirect if note doesn't exist or doesn't belong to the user
        header('Location: ../homepage.php');
        exit;
    }
} else {
    // If no note ID is provided, redirect back
    header('Location: ../homepage.php');
    exit;
}
?>