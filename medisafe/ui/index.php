<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: /medisafe/auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Dashboard - MediSafe</title>
    
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        
        /* UPDATED LIGHT MODE VARIABLES FOR FLOATING UI */
        :root {
            --bg-body: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            --bg-card: #ffffff;
            --text-color: #334155;
            --border-color: rgba(0,0,0,0.05);
            /* Soft layered shadow for "floating" effect */
            --float-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        }

        .dark-mode {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --text-color: #f1f5f9;
            --border-color: #334155;
            --float-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }
        
        body { 
            margin: 0; 
            font-family: 'Inter', sans-serif; 
            background: var(--bg-body); 
            background-attachment: fixed;
            color: var(--text-color); 
            transition: background 0.3s ease, color 0.3s ease;
        }
        
        /* HEADER STYLES */
        .main-header { 
            background: linear-gradient(135deg, #0052D4, #4364F7, #6FB1FC); 
            padding: 25px 50px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 4px solid #2ecc71; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
        }
        
        .logo-area { display: flex; align-items: center; gap: 15px; }
        .shield { font-size: 60px; color: #2ecc71; line-height: 1; }
        .title h1 { 
            margin: 0; 
            font-size: 36px; 
            font-weight: 800; 
            letter-spacing: 2px; 
            color: white; 
            text-transform: uppercase;
        }
        .title p { margin: 4px 0 0 0; font-size: 16px; color: #e0eafc; }
        .user-area { color: white; font-size: 15px; font-weight: 600; }
        
        .logout { 
            background: #e74c3c; 
            color: white; 
            padding: 8px 16px; 
            text-decoration: none; 
            border-radius: 6px; 
            margin-left: 10px; 
            transition: background 0.3s; 
        }
        .logout:hover { background: #c0392b; }

        /* NAV WITH FROSTED GLASS EFFECT */
        nav { 
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            text-align: center; 
            padding: 15px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
            position: sticky; 
            top: 0; 
            z-index: 100; 
            border-bottom: 1px solid var(--border-color);
        }

        .dark-mode nav {
            background: rgba(30, 41, 59, 0.9);
        }
        
        nav a { 
            color: #4364F7; 
            margin: 0 20px; 
            text-decoration: none; 
            font-weight: 600; 
            text-transform: uppercase; 
            font-size: 14px; 
            letter-spacing: 1px; 
            transition: color 0.3s; 
        }
        nav a:hover { color: #2ecc71; }

        /* CONTAINER */
        .container {
            max-width: 1100px;
            margin: auto;
            padding: 40px 20px;
        }

        /* WELCOME SECTION FLOATING */
        .welcome-card {
            background: var(--bg-card);
            color: var(--text-color);
            padding: 45px;
            border-radius: 24px;
            box-shadow: var(--float-shadow);
            max-width: 800px;
            margin: 0 auto 50px auto;
            text-align: center;
            border: none;
            transition: transform 0.3s ease;
        }

        /* --- UPDATED WELCOME FONT STYLE --- */
        .welcome-card p { 
            font-size: 20px; 
            line-height: 1.8; 
            color: #546e7a; 
            font-weight: 500; 
            letter-spacing: 0.2px;
            max-width: 90%;
            margin: 20px auto 0 auto;
        }

        .welcome-card p strong {
            color: #4364F7;
            font-weight: 700;
        }

        .dark-mode .welcome-card p {
            color: #94a3b8;
        }

        .dark-mode .welcome-card p strong {
            color: #60a5fa;
        }

        /* DASHBOARD GRID FLOATING */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .info-card {
            background: var(--bg-card);
            padding: 35px;
            border-radius: 24px;
            box-shadow: var(--float-shadow);
            text-align: center;
            border: none; /* Removed physical border */
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        /* Subtle top colored indicator instead of heavy border */
        .info-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 6px;
            background: #4364F7;
        }
        
        .info-card.med-db::before { background: #2ecc71; }
        .info-card.virus-tr::before { background: #e74c3c; }

        .info-card:hover { 
            transform: translateY(-15px);
            box-shadow: 0 30px 60px -12px rgba(0,0,0,0.12);
        }

        .sdg-tag {
            background: rgba(38, 189, 226, 0.1); /* Subtle transparency */
            color: #26bde2;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            display: inline-block;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .btn-link {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 28px;
            background: #4364F7;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            transition: background 0.3s, transform 0.2s;
        }
        .btn-link:hover { background: #0052D4; transform: scale(1.05); }

        .mission-strip {
            background: var(--bg-card);
            padding: 35px;
            border-radius: 24px;
            text-align: center;
            box-shadow: var(--float-shadow);
            border: none;
        }
    </style>
</head>
<body>

<header class="main-header">
    <div class="logo-area">
        <div class="shield">🛡️</div>
        <div class="title">
            <h1>MEDISAFE</h1>
            <p>Your Trusted Health Companion</p>
        </div>
    </div>
    <div class="user-area">
        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> | 
        <a class="logout" href="/medisafe/auth/logout.php">Logout</a>
    </div>
</header>

<?php include 'menu.php'; ?>

<div class="container">
    <div class="welcome-section">
        <div class="welcome-card">
            <h2 style="color: #4364F7; font-size: 36px; margin-top:0; font-weight:800;">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>Welcome to your health dashboard. Use the navigation above to explore <strong> medicines</strong>, check <strong>safety protocols</strong>, or speak with our <strong>AI Assistant</strong>.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="info-card">
            <span class="sdg-tag">Target 3.8</span>
            <h3>MediSafe AI</h3>
            <p>Consult with Gemini 2.5 Flash for instant health information and safety advice.</p>
            <a href="6help.php" class="btn-link">Speak to AI</a>
        </div>

        <div class="info-card med-db">
            <span class="sdg-tag" style="background: rgba(76, 159, 56, 0.1); color: #4c9f38;">Target 3.b</span>
            <h3>Medical Database</h3>
            <p>Access critical information on essential medicines and proper usage guidelines.</p>
            <a href="2medicine.php" class="btn-link">View Medicines</a>
        </div>

        <div class="info-card virus-tr">
            <span class="sdg-tag" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;">Target 3.3</span>
            <h3>Virus Tracker</h3>
            <p>Stay informed about communicable diseases and preventive measures.</p>
            <a href="5viruses.php" class="btn-link">Latest Updates</a>
        </div>
    </div>

    <div class="mission-strip">
        <h3 style="margin-top:0; color: #4364F7; font-weight:800;">Our Mission</h3>
        <p style="margin-bottom:0; font-size: 16px;">MediSafe supports <strong>Universal Health Coverage</strong> by providing accessible digital health services and medical awareness to all users.</p>
    </div>
</div>

</body>
</html>