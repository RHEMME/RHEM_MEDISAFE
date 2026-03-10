<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: /medisafe/auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>About Our Mission - MediSafe</title>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        
        body { 
            margin: 0; 
            font-family: 'Inter', sans-serif; 
            background: var(--bg-body, #fafafa); 
            color: var(--text-color, #2c3e50); 
            transition: background 0.4s ease, color 0.4s ease;
        }

        /* --- SYNCHRONIZED THEME VARIABLES --- */
        :root {
            --bg-body: #fafafa;
            --bg-card: #ffffff;
            --text-main: #2c3e50;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --sdg-blue: #26bde2;
            --sdg-green: #4c9f38;
            --accent-primary: #4364F7;
            --shadow-sm: 0 4px 6px rgba(0,0,0,0.05);
            --shadow-lg: 0 10px 30px rgba(0,0,0,0.05);
        }

        .dark-mode {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.4);
        }
        
        /* --- HEADER STYLES (COPIED FROM FIRST AID) --- */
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
        .title h1 { margin: 0; font-size: 36px; font-weight: 800; letter-spacing: 2px; color: white; }
        .title p { margin: 4px 0 0 0; font-size: 16px; color: #e0eafc; }
        .user-area { color: white; font-size: 15px; font-weight: 600; }
        .logout { background: #e74c3c; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; margin-left: 10px; transition: background 0.3s; }
        .logout:hover { background: #c0392b; }
        
        /* --- MENU STYLES --- */
        nav { 
            background: var(--bg-card, white); 
            text-align: center; 
            padding: 15px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
            position: sticky; 
            top: 0; 
            z-index: 100; 
            transition: background 0.4s ease;
        }
        nav a { color: #4364F7; margin: 0 20px; text-decoration: none; font-weight: 600; text-transform: uppercase; font-size: 14px; letter-spacing: 1px; transition: color 0.3s; }

        /* --- CONTENT LAYOUT --- */
        .container { padding: 60px 40px; max-width: 1100px; margin: auto; }
        
        .mission-hero { text-align: center; margin-bottom: 70px; }
        .mission-hero h2 {
            font-size: 48px;
            font-weight: 800;
            color: var(--accent-primary);
            margin-bottom: 15px;
            letter-spacing: -1px;
        }
        .mission-hero p { font-size: 18px; color: var(--text-muted); max-width: 700px; margin: auto; }
        
        .main-target-card {
            background: var(--bg-card);
            border-left: 10px solid var(--sdg-blue);
            padding: 45px;
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 60px;
        }
        .main-target-card h3 { font-size: 28px; margin: 0 0 5px 0; color: var(--accent-primary); }
        .main-target-card h4 {
            color: var(--sdg-blue);
            font-size: 20px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .grid-header { text-align: center; margin-bottom: 40px; font-size: 28px; font-weight: 800; color: var(--text-main); }
        
        .target-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }
        .target-card {
            background: var(--bg-card);
            padding: 30px;
            border-radius: 18px;
            border-top: 5px solid var(--sdg-green);
            box-shadow: var(--shadow-sm);
            transition: all 0.4s ease;
        }
        .target-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .summary-box {
            background: var(--bg-card);
            padding: 40px;
            border-radius: 20px;
            margin-top: 70px;
            border: 2px dashed var(--accent-primary);
            text-align: center;
        }
        
        strong { color: var(--accent-primary); }
        .dark-mode strong { color: #60a5fa; }
    </style>
</head>
<body>

<header class="main-header">
    <div class="logo-area">
        <div class="shield">🛡️</div>
        <div class="title"><h1>MEDISAFE</h1><p>Your Trusted Health Companion</p></div>
    </div>
    <div class="user-area">
        Welcome <?php echo htmlspecialchars($_SESSION['username']); ?> | 
        <a class="logout" href="/medisafe/auth/logout.php">Logout</a>
    </div>
</header>

<?php include 'menu.php'; ?>

<div class="container">
    <section class="mission-hero">
        <h2>Our Global Mission</h2>
        <p>MediSafe is built on the foundation of the United Nations Sustainable Development Goals to ensure health equity through technology.</p>
    </section>

    <article class="main-target-card">
        <h3>Main Target Connected: SDG 3.8</h3>
        <h4>Universal Health Coverage</h4>
        <p>Ensuring that everyone, everywhere, can access high-quality health information and services without financial hardship. MediSafe fulfills this through:</p>
        <ul>
            <li><strong>Digital Health Repository:</strong> Instant access to critical data on medicines, viruses, and prevention.</li>
            <li><strong>Safety Intelligence:</strong> Curated guidelines for daily life and emergency preparedness.</li>
            <li><strong>The Consultation Tier:</strong> A seamless bridge between AI-driven advice and licensed medical professionals.</li>
        </ul>
    </article>

    <h2 class="grid-header">Additional SDG 3 Targets</h2>

    <div class="target-grid">
        <section class="target-card">
            <h3>Target 3.3</h3>
            <p><strong>Communicable Disease Awareness:</strong> We provide educational deep-dives into COVID-19, Tuberculosis, and HIV/AIDS, empowering users with knowledge.</p>
        </section>
        
        <section class="target-card">
            <h3>Target 3.d</h3>
            <p><strong>Health Risk & Preparedness:</strong> Our real-time Health News Feed keeps users informed about global outbreaks, enabling rapid response.</p>
        </section>

        <section class="target-card">
            <h3>Target 3.b</h3>
            <p><strong>Access to Medicines:</strong> By demystifying proper usage and treatment protocols, we increase the safety of medical knowledge.</p>
        </section>
    </div>

    <footer class="summary-box">
        <h3>Mission Summary</h3>
        <p>MediSafe champions <strong>SDG 3 Target 3.8</strong> by providing a free digital gateway to medical expertise, building a safer world—one click at a time.</p>
    </footer>
</div>

</body>
</html>