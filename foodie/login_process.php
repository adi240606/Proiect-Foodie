<?php
// sv trimite raspuns catre json
header('Content-Type: application/json');

require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($user['is_verified'] == 0) {
                echo json_encode(["status" => "error", "message" => "Contul nu este activat! Verifică email-ul pentru confirmare."]);
                exit;
            }
        
            if (password_verify($password, $user['PASSWORD'])) {
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                echo json_encode(["status" => "success", "message" => "Autentificare reușită! Bine ai venit, " . $user['username'] . "!"]);
                exit;
            } else {
                echo json_encode(["status" => "error", "message" => "Parolă incorectă!"]);
                exit;
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Nu există niciun cont cu acest email!"]);
            exit;
        }

    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Eroare de sistem: " . $e->getMessage()]);
        exit;
    }
}
?>