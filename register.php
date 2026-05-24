<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Etu Clinic Signup</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

<style>
    :root {
      --primary: #2563eb;
      --text: #020617;
      --muted: #475569;
      --bg: #ffffff;
    }

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Inter", sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background:
        radial-gradient(circle at 0% 0%, rgba(37, 99, 235, 0.05), transparent 40%),
        radial-gradient(circle at 100% 100%, rgba(59, 130, 246, 0.03), transparent 30%),
        var(--bg);
    color: var(--text);
    overflow: hidden;
}

body::before {
    content: "";
    position: fixed;
    inset: 0;
    background-image: 
        linear-gradient(rgba(15, 23, 42, 0.02) 1px, transparent 1px),
        linear-gradient(90deg, rgba(15, 23, 42, 0.02) 1px, transparent 1px);
    background-size: 100px 100px;
    z-index: -1;
}

/* FLOATING BLOBS */
.blob {
    position: fixed;
    border-radius: 999px;
    filter: blur(70px);
    z-index: -1;
    opacity: 0.25;
    animation: floatBlob 10s ease-in-out infinite;
}
.blob-1 {
    width: 300px;
    height: 300px;
    background: #60a5fa;
    top: -100px;
    left: -100px;
}
.blob-2 {
    width: 250px;
    height: 250px;
    background: #93c5fd;
    right: -50px;
    bottom: -50px;
    animation-delay: 2s;
}
@keyframes floatBlob {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-30px); }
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
    color: var(--text);
    font-weight: 800;
    font-size: 20px;
    letter-spacing: -0.5px;
}

.logo img {
    height: 32px;
    width: 32px;
    object-fit: contain;
}

/* Container */
.container {
    width: 100%;
    max-width: 440px;
    padding: 20px;
    position: relative;
    z-index: 1;
}

/* Card */
.card {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(12px);
    padding: 40px;
    border-radius: 24px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.7);
}

/* Title */
.title {
    text-align: left;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 8px;
    letter-spacing: -0.5px;
}

.subtitle {
    color: var(--muted);
    font-size: 15px;
    margin-bottom: 30px;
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
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 8px;
    display: block;
    color: var(--text);
}

input {
    width: 100%;
    padding: 12px 16px;
    border-radius: 12px;
    border: 1px solid rgba(0, 0, 0, 0.1);
    font-size: 15px;
    transition: 0.2s ease;
    background: white;
}

input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
}

/* Button */
.btn {
    width: 100%;
    padding: 14px;
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 12px;
    margin-top: 20px;
    cursor: pointer;
    font-weight: 600;
    font-size: 15px;
    transition: 0.2s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

/* Footer */
.footer {
    text-align: center;
    margin-top: 14px;
    font-size: 13px;
}

.footer a {
    color: var(--primary);
    font-weight: 600;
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
        gap: 0;
    }

    .card {
        padding: 24px;
    }

    .logo {
        top: 20px;
    }
}
</style>
</head>

<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<a href="index.html" class="logo">
    <img src="img/etu_clinic.png" alt="ETU Clinic Logo">
    ETU Clinics
</a>

<div class="container">
    <div class="card">
        <div class="title">Get started</div>
        <div class="subtitle">Join 500+ modern clinics across India.</div>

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
