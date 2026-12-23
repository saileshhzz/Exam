<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = $_POST['title'];
    $rating = $_POST['rating'];

    $stmt = $pdo->prepare("INSERT INTO items (title, rating) VALUES (?, ?, ?)");
    $stmt->execute([$title, $rating]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Movie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add New Movie</h1>
    <form method="post" action="add.php">
        <div class="form-grid">
            <div>
                <label> Movies</label>
                <input type="text" name="name" placeholder="Enter title" required>
            </div>
            <div>
            </div>
            <div>
                <label>Rating</label>
                <input type="number" step="0.01" name="Rating" placeholder="0.00" required>
            </div>
        </div>
        <br>
        <button type="submit">Save Item</button>
        <a href="index.php" class="btn" style="background:#6c757d;">Cancel</a>
    </form>
</body>
</html>