<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);

    try {
        $stmt = $conn->prepare("DELETE FROM menu WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode(["status" => "success", "message" => "Produs șters!"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>