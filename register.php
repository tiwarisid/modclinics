<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Etu Clinic Signup</title>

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
    top: 30px;
    left: 40px;
}

.logo img {
    height: 52px;
    width: auto;
    display: block;
}

/* Container */
.container {
    width: 100%;
    max-width: 460px;
    padding: 20px;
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

/* Grid */
.row {
    display: flex;
    gap: 10px;
}

/* Inputs */
.input-group {
    margin-bottom: 14px;
    flex: 1;
}

label {
    font-size: 13px;
    margin-bottom: 5px;
    display: block;
    color: #374151;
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
.btn {
    width: 100%;
    padding: 12px;
    background: #2563EB;
    color: white;
    border: none;
    border-radius: 8px;
    margin-top: 10px;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.18);
}

.btn:hover {
    background: #1D4ED8;
    transform: translateY(-1px);
}

/* Footer */
.footer {
    text-align: center;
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

/* Legal */
.legal {
    margin-top: 12px;
    font-size: 11px;
    color: #9ca3af;
    text-align: center;
}

/* Mobile */
@media (max-width: 480px) {
    .row {
        flex-direction: column;
    }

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
        <div class="title">Create your account</div>

        <!-- Error handling -->
        <?php if (isset($_GET['error'])): ?>
            <div style="color:red; text-align:center; margin-bottom:10px;">
                <?php
                    if ($_GET['error'] == 1) echo "Invalid input or weak password";
                    if ($_GET['error'] == 2) echo "Email already registered";
                ?>
            </div>
        <?php endif; ?>

        <form action="auth/register.php" method="POST">

            <div class="row">
                <div class="input-group">
                    <label>First name</label>
                    <input type="text" name="first_name" placeholder="John" required>
                </div>

                <div class="input-group">
                    <label>Last name</label>
                    <input type="text" name="last_name" placeholder="Doe" required>
                </div>
            </div>

            <div class="input-group">
                <label>Clinic Name</label>
                <input type="text" name="clinic_name" placeholder="Enter your clinic name" required>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create password" required>
            </div>

            <button type="submit" class="btn">Get started</button>

        </form>

        <div class="footer">
            <a href="login.php">Already have an account?</a>
        </div>

        <div class="legal">
            By signing up, you agree to our Terms & Privacy Policy
        </div>
    </div>
</div>

</body>
</html>

