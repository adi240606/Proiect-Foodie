<?php
require 'db.php';

session_start();
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $detail = trim($_POST['detail']);
    $price = intval($_POST['price']);

    if (!$user_id) {
        echo json_encode(["status" => "error", "message" => "Trebuie să fii logat pentru a adăuga produse!"]);
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO menu (name, category, detail, price, user_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $category, $detail, $price, $user_id]);
        
        echo json_encode(["status" => "success", "message" => "Produs adăugat cu succes!"]);
        exit;
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Eroare SQL: " . $e->getMessage()]);
        exit;
    }
}
?>