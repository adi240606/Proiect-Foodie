<?php
require 'db.php';

if (isset($_GET['email']) && isset($_GET['code'])) {
    $email = $_GET['email'];
    $code = $_GET['code'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND v_code = ?");
    $stmt->execute([$email, $code]);

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch();
        
        if ($user['is_verified'] == 1) {
            $msg = urlencode("Acest cont este deja activat! Te poți loga.");
            header("Location: status.php?msg=$msg");
            exit;
        } else {
            $update = $conn->prepare("UPDATE users SET is_verified = 1 WHERE email = ?");
            $update->execute([$email]);
            
            $msg = urlencode("Felicitări! Contul tău Foodie a fost activat cu succes!");
            header("Location: status.php?msg=$msg");
            exit;
        }
    } else {
        $msg = urlencode("Link de verificare invalid sau expirat.");
        header("Location: status.php?msg=$msg");
        exit;
    }
} else {
    $msg = urlencode("Parametri lipsă.");
    header("Location: status.php?msg=$msg");
    exit;
}
?>