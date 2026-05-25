<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $detail = trim($_POST['detail']);
    $price = intval($_POST['price']);

    try {
        $stmt = $conn->prepare("UPDATE menu SET name = ?, detail = ?, price = ? WHERE id = ?");
        $stmt->execute([$name, $detail, $price, $id]);
        
        echo json_encode(["status" => "success", "message" => "Produs actualizat!"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>