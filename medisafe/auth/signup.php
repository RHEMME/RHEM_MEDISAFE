<?php
session_start();
require_once __DIR__ . "/../config/db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $hashed_password);
    if ($stmt->execute()) {
        $message = "Signup successful! You can now login.";
        } else {
        $message = "Error: " . $stmt->error;
        }

         $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup - MediSafe</title>
    <link rel="stylesheet" href="../ui/style.css">

    <script>
        // Force immediate theme check to prevent flickering
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        } else {
            document.documentElement.classList.remove('dark-mode');
        }
    </script>

    <style>
    body {
        margin: 0;
        font-family: 'Inter', Arial, sans-serif;
        background: var(--bg-body, #0f172a); 
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: background 0.4s ease;
    }

    .signup-container {
        background: var(--bg-card, #1e293b);
        color: var(--text-color, #f8fafc);
        padding: 40px;
        width: 100%;
        max-width: 360px; /* Responsive cap */
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        text-align: center;
        transition: background 0.4s ease, color 0.4s ease;
        box-sizing: border-box; /* FIX: Prevents inputs from leaking out */
    }

    .signup-container h2 { 
        margin-top: 0;
        margin-bottom: 25px; 
        font-weight: 800;
        letter-spacing: 1px;
    }

    form {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    input[type=text],
    input[type=email],
    input[type=password] {
        width: 100%;
        padding: 12px 15px;
        margin: 8px 0 15px 0;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 6px;
        background-color: var(--bg-body, #0f172a);
        color: var(--text-color, #f8fafc);
        box-sizing: border-box; /* FIX: Critical for alignment */
        font-size: 14px;
    }

    input[type=submit] {
        width: 100%;
        padding: 12px;
        background: #667eea;
        border: none;
        color: white;
        font-size: 16px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
        transition: transform 0.2s, background 0.3s;
        margin-top: 10px;
    }

    input[type=submit]:hover { 
        background: #5563c1; 
        transform: translateY(-2px);
    }

    .message { 
        color: #ef4444; 
        background: rgba(239, 68, 68, 0.1);
        padding: 10px;
        border-radius: 6px;
        font-size: 13px;
        margin-bottom: 15px; 
        width: 100%;
        box-sizing: border-box;
    }

    .login { 
        margin-top: 20px; 
        font-size: 14px; 
        color: #94a3b8;
    }

    .login a { 
        color: #4facfe; 
        text-decoration: none; 
        font-weight: 600;
    }

    .login a:hover { text-decoration: underline; }

    /* Floating Dark Mode Toggle */
    #darkModeToggle {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: var(--bg-card, #1e293b);
        border: 1px solid rgba(255,255,255,0.1);
        padding: 12px;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        font-size: 20px;
        z-index: 1000;
    }
    </style>
</head>

<body>

<div class="signup-container">
    <h2>Create Account</h2>

    <?php if ($message != ""): ?>
        <p class='message'><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <input type="submit" value="Sign Up">
    </form>

    <p class="login">Already have an account? <a href="login.php">Login</a></p>
</div>

<button id="darkModeToggle">🌙</button>

<script>
    const btn = document.getElementById('darkModeToggle');
    const html = document.documentElement;

    // Set initial icon
    if (localStorage.getItem('theme') === 'dark') {
        btn.innerText = "☀️";
    }

    btn.addEventListener('click', () => {
        html.classList.toggle('dark-mode');
        
        if (html.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            btn.innerText = "☀️";
        } else {
            localStorage.setItem('theme', 'light');
            btn.innerText = "🌙";
        }
    });
</script>

</body>
</html>