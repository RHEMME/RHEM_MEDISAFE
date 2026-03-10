<?php
session_start();
require_once __DIR__ . '/../config/db_connect.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, username, email, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];

        // Updated to index.php
        header("Location: /medisafe/ui/index.php");
        exit();
    } else {
        $message = "Sorry, incorrect email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - MediSafe</title>
    <link rel="stylesheet" href="../ui/style.css">

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <style>
    body {
        margin: 0;
        font-family: 'Inter', Arial, sans-serif;
        background: var(--bg-body, #0f172a);
        height: 100vh;
        display: flex;
        flex-direction: column; /* Allows toggle to sit below or stay fixed */
        justify-content: center;
        align-items: center;
        transition: background 0.4s ease;
    }

    .login-container {
        background: var(--bg-card, #1e293b);
        color: var(--text-color, #f8fafc);
        padding: 40px;
        width: 100%;
        max-width: 350px; /* Responsive cap */
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        text-align: center;
        transition: background 0.4s ease, color 0.4s ease;
        box-sizing: border-box; /* FIX: Prevents inputs from leaking out */
    }

    .login-container h2 { 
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

    input[type=email], input[type=password] {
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
        background: #4facfe;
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
        background: #3b8de0;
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

    .signup { 
        margin-top: 20px; 
        font-size: 14px; 
        color: #94a3b8;
    }

    .signup a { 
        color: #4facfe; 
        text-decoration: none; 
        font-weight: 600;
    }

    .signup a:hover { text-decoration: underline; }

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
    }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login</h2>

    <?php if ($message != ""): ?>
        <p class='message'><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <input type="submit" value="Login">
    </form>

    <p class="signup">Don't have an account? <a href="signup.php">Sign Up</a></p>
</div>

<button id="darkModeToggle">🌙</button>

<script>
    const btn = document.getElementById('darkModeToggle');
    const html = document.documentElement;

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