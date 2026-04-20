<?php
require_once 'db.php';

$category_slug = isset($_GET['category']) ? trim($_GET['category']) : null;

$db = new Database();
$pdo = $db->getConnection();

if ($category_slug) {
    if (!preg_match('/^[a-z0-9_-]{3,50}$/', $category_slug)) {
        echo json_encode(['error' => 'Некорректный формат категории.']);
        exit;
    }
    $sql = "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE c.slug = :slug";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':slug' => $category_slug]);
} else {
    // Все товары
    $sql = "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id";
    $stmt = $pdo->query($sql);
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($products);
?>