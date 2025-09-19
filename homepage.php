<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
require 'includes/db.php';

$user_id  = $_SESSION['user_id'];
$username = $_SESSION['username'];

$stmt = $pdo->prepare("SELECT id, title, note_text, created_at
                       FROM notes
                       WHERE user_id = ? 
                       ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/modal.js"></script>
</head>

<body>

    <header class="topbar">
        <div class="topbar-left">
            <h1>Welcome, <?= htmlspecialchars($username) ?>!</h1>
        </div>
        <div class="topbar-right"><a href="actions/logout.php" class="logout-btn">Logout</a></div>
    </header>

    <main class="notes-container">
        <?php if (!$notes): ?>
        <p class="empty-message">No notes yet. Click the + button to add one.</p>
        <?php else: ?>
        <?php foreach ($notes as $n): ?>
        <div class="note-card">
            <h3><?= htmlspecialchars($n['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($n['note_text'])) ?></p>
            <small><?= $n['created_at'] ?></small>
            <!-- Delete Button (hidden by default) -->
            <button class="delete-btn" type="button" onclick="deleteNote(<?= json_encode($n['id']) ?>)">Delete</button>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </main>


    <button class="fab" onclick="openModal()">+</button>

    <div id="noteModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Add Note</h2>
            <form method="post" action="actions/notes_process.php">
                <input type="text" name="title" placeholder="Title" required>
                <textarea name="note" placeholder="Your note..." required></textarea>
                <button type="submit">Save</button>
            </form>
        </div>
    </div>

</body>

</html>