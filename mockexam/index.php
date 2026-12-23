<?php
require 'connect.php';

$rating  = $_GET['rating'] ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;

$where  = '';
$params = [];

if ($rating !== '') {
    $where    = 'WHERE rating = ?';
    $params[] = $rating;
}

$count = $pdo->prepare("SELECT COUNT(*) FROM exam_movies $where");
$count->execute($params);
$totalPages = max(1, (int)ceil($count->fetchColumn() / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM exam_movies $where ORDER BY movieID DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$movies = $stmt->fetchAll();

$query = http_build_query(['rating' => $rating]);
?>
<!DOCTYPE html>
<html>
<head><title>Movies List</title></head>
<body>
    <h2>Movies List</h2>
    <p><a href="add.php">+ Add New Movie</a></p>

    <form method="get">
        <select name="rating">
            <option value="">All Ratings</option>
            
            <?php foreach ([1, 2, 3, 4, 5] as $r): ?>
                <option value="<?= htmlspecialchars($r) ?>" <?= $rating === $r ? 'selected' : '' ?>><?= htmlspecialchars($r) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
        <a href="index.php">Reset</a>
    </form>

    <br>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Movie ID</th><th>Title</th><th>Rating</th>
        </tr>
        <?php foreach ($movies as $row): ?>
        <tr>
            <td><?= (int)$row['movieid'] ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['rating']) ?></td>
            <td>
          
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$movies): ?>
            <tr><td colspan="4">No records found.</td></tr>
        <?php endif; ?>
    </table>

    <?php if ($totalPages > 1): ?>
        <p>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>&<?= $query ?>"><?= $i === $page ? "<b>[$i]</b>" : $i ?></a>
            <?php endfor; ?>
        </p>
    <?php endif; ?>
</body>
</html>