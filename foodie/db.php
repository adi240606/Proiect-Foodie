<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "foodie_db";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Conexiunea a eșuat: " . $e->getMessage());
}
?>