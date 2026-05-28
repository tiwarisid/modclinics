<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../forgot_password.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../forgot_password.php?error=1");
    exit;
}

require '../config/db.php';

try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $pdo->exec("CREATE TABLE IF NOT EXISTS password_resets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            token VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            created_at DATETIME NOT NULL,
            INDEX (token),
            INDEX (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + 3600);

        $stmt = $pdo->prepare(
            "INSERT INTO password_resets (user_id, token, expires_at, created_at) VALUES (?, ?, ?, NOW())"
        );
        $stmt->execute([$user['id'], $token, $expiresAt]);

        $protocol = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
        $resetLink = sprintf(
            '%s://%s/modclinic_password.php?token=%s',
            $protocol,
            $_SERVER['HTTP_HOST'],
            urlencode($token)
        );

        $subject = 'Password Reset - Mod Clinic';
        $message = "Hello,\n\nYou requested a password reset for your Mod Clinic account.\n\nClick the following link to reset your password:\n\n{$resetLink}\n\nThis link will expire in 1 hour.\n\nIf you did not request this, please ignore this email.\n\nBest regards,\nMod Clinic Team";

        $headers = "From: noreply@modclinic.com\r\n";
        $headers .= "Reply-To: noreply@modclinic.com\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        mail($email, $subject, $message, $headers);
    }
} catch (Exception $e) {
    // Do not leak technical details. Always show a generic response.
}

header("Location: ../forgot_password.php?sent=1");
exit;
