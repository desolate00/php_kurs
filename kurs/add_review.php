<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'index.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $name = trim($data['name'] ?? '');
    $message = trim($data['message'] ?? '');
    $rating = intval($data['rating'] ?? 5);

    if (!$name) {
        echo json_encode(['success' => false, 'message' => 'Имя не указано']);
        exit;
    }
    if (!$message) {
        echo json_encode(['success' => false, 'message' => 'Сообщение не указано']);
        exit;
    }
    if ($rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'Некорректный рейтинг']);
        exit;
    }
    

    try {
        $database = new Database();
        $conn = $database->getConnection();

        $stmt = $conn->prepare("INSERT INTO reviews (name, message, rating, date) VALUES (:name, :message, :rating, NOW())");
        $stmt->execute([
            ':name' => $name,
            ':message' => $message,
            ':rating' => $rating
        ]);

        echo json_encode(['success' => true, 'message' => 'Отзыв добавлен']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка базы данных']);
    }
}
?>