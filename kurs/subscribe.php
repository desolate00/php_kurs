<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'index.php'; // подключение файла с классом базы данных

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = trim($data['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Некорректный email']);
        exit;
    }

    try {
        $database = new Database();
        $conn = $database->getConnection();

        // Проверка, есть ли уже такой email
        $stmt = $conn->prepare("SELECT id FROM subscribers WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Этот email уже подписан']);
            exit;
        }

        // Вставка нового подписчика
        $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (:email)");
        $stmt->execute([':email' => $email]);

        echo json_encode(['success' => true, 'message' => 'Вы успешно подписались!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка базы данных']);
    }
}
?>