<?php
session_start();
require 'config/db.php';

$token = $_GET['token'] ?? '';
$validToken = false;
$error = null;
$requestError = $_GET['error'] ?? null;

if (!$token) {
    $error = 'Invalid or expired password reset token.';
} else {
    $stmt = $pdo->prepare(
        "SELECT user_id FROM password_resets WHERE token = ? AND expires_at >= NOW()"
    );
    $stmt->execute([$token]);
    $row = $stmt->fetch();

    if ($row) {
        $validToken = true;
    } else {
        $error = 'Invalid or expired password reset token.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password - ModClinic</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}
body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: radial-gradient(circle at top, rgba(37, 99, 235, 0.14), transparent 35%),
                linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
}
/* Logo */
.logo {
    position: absolute;
    top: 40px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: #020617;
    font-weight: 800;
    font-size: 19px;
    letter-spacing: -0.5px;
}
.logo img {
    height: 40px;
    width: auto;
    object-fit: contain;
}
.container {
    width: 100%;
    max-width: 420px;
    padding: 20px;
}
.card {
    background: rgba(255, 255, 255, 0.98);
    padding: 32px;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(37, 99, 235, 0.12), 0 8px 24px rgba(15, 23, 42, 0.08);
    border: 1px solid rgba(37, 99, 235, 0.08);
}
.title {
    text-align: center;
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 20px;
}
.input-group {
    margin-bottom: 14px;
}
label {
    font-size: 13px;
    color: #374151;
    display: block;
    margin-bottom: 5px;
}
input {
    width: 100%;
    padding: 11px;
    border-radius: 10px;
    border: 1px solid #d1d5db;
    font-size: 14px;
}
input:focus {
    outline: none;
    border-color: #2563EB;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
}
.login-btn {
    width: 100%;
    padding: 12px;
    background: #2563EB;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    margin-top: 10px;
}
.login-btn:hover {
    background: #1D4ED8;
}
.footer {
    display: flex;
    justify-content: space-between;
    margin-top: 14px;
    font-size: 13px;
}
.footer a {
    color: #374151;
    text-decoration: none;
}
.footer a:hover {
    text-decoration: underline;
}
.message {
    margin-bottom: 16px;
    padding: 12px 14px;
    border-radius: 10px;
    font-size: 14px;
}
.error {
    background: #FEF2F2;
    color: #B91C1C;
    border: 1px solid #FECACA;
}
.success {
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #D1FAE5;
}
@media (max-width: 480px) {
    .card {
        padding: 24px;
    }
}
</style>
</head>
<body>
<a href="index.html" class="logo">
    <img src="img/ModClinics.png" alt="ModClinics Logo">
    ModClinics
</a>

<div class="container">
    <div class="card">
        <div class="title">Reset Password</div>
        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php elseif ($requestError): ?>
            <div class="message error">Passwords must match and be at least 6 characters long.</div>
        <?php endif; ?>

        <?php if ($validToken): ?>
            <form action="auth/reset_password.php" method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                <div class="input-group">
                    <label>New Password</label>
                    <input type="password" name="password" placeholder="Enter your new password" required>
                </div>
                <div class="input-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Confirm new password" required>
                </div>
                <button type="submit" class="login-btn">Update Password</button>
            </form>
        <?php else: ?>
            <div class="footer">
                <a href="forgot_password.php">Request a new link</a>
                <a href="login.php">Back to Login</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
