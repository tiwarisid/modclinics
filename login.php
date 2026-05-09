<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Etu Clinic Login</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: radial-gradient(circle at top, rgba(37, 99, 235, 0.14), transparent 35%),
                linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
}

/* Container */
.container {
    width: 100%;
    max-width: 420px;
    padding: 20px;
}

/* Logo */
.logo {
    position: absolute;
    top: 30px;
    left: 40px;
}

.logo img {
    height: 52px;
    width: auto;
    display: block;
}

/* Card */
.card {
    background: rgba(255, 255, 255, 0.98);
    padding: 32px;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(37, 99, 235, 0.12), 0 8px 24px rgba(15, 23, 42, 0.08);
    border: 1px solid rgba(37, 99, 235, 0.08);
}

/* Title */
.title {
    text-align: center;
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 20px;
}

/* Inputs */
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
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

input:focus {
    outline: none;
    border-color: #2563EB;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
}

/* Button */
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
    transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.18);
}

.login-btn:hover {
    background: #1D4ED8;
}

/* Footer links */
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

/* Mobile */
@media (max-width: 480px) {
    .card {
        padding: 24px;
    }

    .logo {
        left: 20px;
        top: 20px;
    }
}
</style>
</head>

<body>

<a href="index.html" class="logo">
    <img src="img/etu_clinic.png" alt="ETU Clinic Logo">
</a>

<div class="container">
    <div class="card">
        <div class="title">Welcome back</div>
        <?php if (isset($_GET['error'])): ?>
            <div style="color:red; text-align:center; margin-bottom:10px;">
                Invalid email or password
            </div>
        <?php elseif (isset($_GET['reset'])): ?>
            <div style="color:green; text-align:center; margin-bottom:10px;">
                Your password has been updated. Please log in.
            </div>
        <?php elseif (isset($_GET['success'])): ?>
            <div style="color:green; text-align:center; margin-bottom:10px;">
                Registration successful. You may log in now.
            </div>
        <?php endif; ?>
        <form action="auth/login.php" method="POST">
            <div class="input-group"> 
                <label>Email</label> 
                <input type="email" name="email" placeholder="Enter your email" required> 
            </div> 
            <div class="input-group"> 
                <label>Password</label> 
                <input type="password" name="password" placeholder="Enter your password" required> 
            </div> 
            <button type="submit" class="login-btn">Log In</button> 
        </form>

        <div class="footer">
            <a href="register.php">Register</a>
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
    </div>
</div>

</body>
</html>