<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // criptarea parolei
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // cod unic verificare
    $v_code = bin2hex(random_bytes(16));

    try {
        //  verifica daca emailul exista deja
        $checkEmail = $conn->prepare("SELECT email FROM users WHERE email = ?");
        $checkEmail->execute([$email]);
        
        if ($checkEmail->rowCount() > 0) {
            echo "Acest email este deja înregistrat!";
            exit;
        }

        // insereaza utilizatorul in baza de date
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, v_code, is_verified) VALUES (?, ?, ?, ?, 0)");
        $stmt->execute([$username, $email, $hashed_password, $v_code]);

        $verification_link = "http://localhost/foodie/verify.php?email=$email&code=$v_code";
        
        $to = $email;
        $subject = "Verificare Cont Foodie";
        $message = "Salut $username,\n\nApasă pe linkul de mai jos pentru a-ți activa contul:\n$verification_link";
        $headers = "From: no-reply@foodie.com";

        if(@mail($to, $subject, $message, $headers)) {
            echo "success_real";
            exit;
        } else {
            echo "success_sim?email=" . urlencode($email) . "&code=" . urlencode($v_code);
            exit;
        }

    } catch (PDOException $e) {
        echo "Eroare la înregistrare: " . $e->getMessage();
        exit;
    }
}
?>