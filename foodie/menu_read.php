<?php
session_start();

require 'db.php';

try {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        
        $stmt = $conn->prepare("SELECT * FROM menu WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($products);
        exit;
    } else {
        echo json_encode([]);
        exit;
    }
} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Eroare bază de date: " . $e->getMessage()]);
    exit;
}
?>