<?php
session_start();
require 'db_connect.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$page = $_GET['page'] ?? 1;
$limit = 12;
$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM videos WHERE 1";
$params = [];

if ($search) {
    $sql .= " AND title LIKE :search";
    $params['search'] = "%$search%";

    // zapis historii w sesji
    $_SESSION['history'][] = $search;
}

if ($category) {
    $sql .= " AND category = :category";
    $params['category'] = $category;
}

$sql .= " ORDER BY upload_date DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $val) {
    $stmt->bindValue(":$key", $val);
}

$stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

$stmt->execute();
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
