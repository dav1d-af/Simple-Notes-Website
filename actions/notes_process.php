<?php
session_start();
require __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $title   = trim($_POST['title'] ?? '');
    $note    = trim($_POST['note'] ?? '');

    if ($title && $note) {
        $stmt = $pdo->prepare(
            "INSERT INTO notes (user_id, title, note_text)
             VALUES (:uid, :title, :note)"
        );
        $stmt->execute([
            ':uid'   => $user_id,
            ':title' => $title,
            ':note'  => $note
        ]);
    }
    // Always go back to homepage
    header('Location: ../homepage.php');
    exit;
}