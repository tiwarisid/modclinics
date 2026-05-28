<?php
session_start();
$successMessage = $_SESSION['reset_message'] ?? null;
unset($_SESSION['reset_message']);
$error = $_GET['error'] ?? null;
$sent = isset($_GET['sent']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password - ModClinic</title>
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
    font-size: 21px;
    font-weight: 600;
    margin-bottom: 20px;
}
.input-group {
    margin-bottom: 14px;
}
label {
    font-size: 12px;
    color: #374151;
    display: block;
    margin-bottom: 5px;
}
input {
    width: 100%;
    padding: 11px;
    border-radius: 10px;
    border: 1px solid #d1d5db;
    font-size: 13px;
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
    font-size: 13px;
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
    font-size: 12px;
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
    font-size: 13px;
}
.success {
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #D1FAE5;
}
.error {
    background: #FEF2F2;
    color: #B91C1C;
    border: 1px solid #FECACA;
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
    <img src="img/ModClinic.png" alt="ModClinic Logo">
    
</a>

<div class="container">
    <div class="card">
        <div class="title">Reset Your Password</div>
        <?php if ($error): ?>
            <div class="message error">Invalid request. Please try again.</div>
        <?php endif; ?>
        <?php if ($sent): ?>
            <div class="message success">If that email exists, a password reset link has been sent. Please check your inbox.</div>
        <?php endif; ?>
        <form action="auth/forgot_password.php" method="POST">
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <button type="submit" class="login-btn">Send Reset Link</button>
        </form>
        <div class="footer">
            <a href="login.php">Back to Login</a>
            <a href="register.php">Register</a>
        </div>
    </div>
</div>
</body>
</html>
