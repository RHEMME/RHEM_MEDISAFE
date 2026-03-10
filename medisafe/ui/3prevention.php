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
    
    <title>Prevention Guide - MediSafe</title>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        
        :root {
            --bg-body: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            --bg-card: #ffffff;
            --text-color: #1e293b;
            --border-color: rgba(0,0,0,0.05);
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
            transition: background 0.4s ease, color 0.4s ease;
        } 
        
        /* HEADER */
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
        .title h1 { margin: 0; font-size: 36px; font-weight: 800; letter-spacing: 2px; color: white; text-transform: uppercase;}
        .title p { margin: 4px 0 0 0; font-size: 16px; color: #e0eafc; }
        .user-area { color: white; font-size: 15px; font-weight: 600; }
        .logout { background: #e74c3c; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; margin-left: 10px; transition: background 0.3s; }
        .logout:hover { background: #c0392b; }
        
        /* NAV WITH FROSTED GLASS */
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
        .dark-mode nav { background: rgba(30, 41, 59, 0.9); }
        nav a { color: #4364F7; margin: 0 20px; text-decoration: none; font-weight: 600; text-transform: uppercase; font-size: 14px; letter-spacing: 1px; transition: color 0.3s; }
        nav a:hover { color: #2ecc71; }
        
        /* LAYOUT */
        .container { padding: 60px 20px; max-width: 1200px; margin: auto; }
        .section-title { text-align: center; margin-bottom: 10px; font-size: 42px; font-weight: 800; color: #4364F7; text-transform: uppercase; letter-spacing: 2px;}
        .section-subtitle { text-align: center; margin-bottom: 80px; color: var(--text-color); opacity: 0.8; font-size: 18px; font-weight: 500; }

        /* TIMELINE */
        .timeline { position: relative; max-width: 1000px; margin: 0 auto; }

        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background: linear-gradient(to bottom, #4364F7, #2ecc71); 
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -3px;
            border-radius: 10px;
        }

        .timeline-box {
            padding: 10px 60px;
            position: relative;
            background-color: inherit;
            width: 50%;
            box-sizing: border-box;
        }

        .timeline-box::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            right: -13px;
            background-color: var(--bg-card); 
            border: 4px solid #2ecc71;
            top: 40px;
            border-radius: 50%;
            z-index: 1;
            box-shadow: 0 0 15px rgba(46, 204, 113, 0.5);
        }

        .left { left: 0; }
        .right { left: 50%; }
        .right::after { left: -13px; }

        /* CONTENT CARDS */
        .content {
            padding: 35px;
            background-color: var(--bg-card);
            position: relative;
            border-radius: 24px;
            box-shadow: var(--float-shadow);
            border: none;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .content:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 30px 60px -12px rgba(0,0,0,0.15);
        }

        .content h3 {
            margin: 0 0 15px 0;
            font-size: 24px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .content p {
            margin: 0;
            color: var(--text-color);
            line-height: 1.8;
            font-size: 16px;
            font-weight: 400;
            opacity: 0.9;
        }

        .icon { font-size: 36px; }

        /* Mobile Responsiveness for Timeline */
        @media screen and (max-width: 768px) {
            .timeline::after { left: 31px; }
            .timeline-box { width: 100%; padding-left: 70px; padding-right: 25px; }
            .timeline-box::after { left: 18px; }
            .right { left: 0%; }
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
    <h2 class="section-title">The Blueprint for Health</h2>
    <p class="section-subtitle">Core protocols to reinforce your immune system and prevent infection.</p>
    
    <div class="timeline">
        
        <div class="timeline-box left">
            <div class="content">
                <h3 style="color: #f97316;"><span class="icon">🥩</span> Safe Food Handling</h3>
                <p>Prevent foodborne pathogens like Salmonella and E. coli by cooking meats to safe internal temperatures, washing produce thoroughly, and strictly using separate cutting boards for raw meat and vegetables.</p>
            </div>
        </div>

        <div class="timeline-box right">
            <div class="content">
                <h3 style="color: #14b8a6;"><span class="icon">🦟</span> Vector Shielding</h3>
                <p>Protect against mosquito and tick-borne diseases by eliminating standing water around your home, using DEET-based insect repellent, and installing proper window screens to create a physical barrier.</p>
            </div>
        </div>

        <div class="timeline-box left">
            <div class="content">
                <h3 style="color: #ef4444;"><span class="icon">🩹</span> Immediate Wound Care</h3>
                <p>Microscopic cuts are doorways for bacteria like Staph or Tetanus. Always wash scrapes immediately with soap and water, apply an antibacterial ointment, and keep them covered with a sterile bandage.</p>
            </div>
        </div>

        <div class="timeline-box right">
            <div class="content">
                <h3 style="color: #a855f7;"><span class="icon">😷</span> Respiratory Defense</h3>
                <p>In highly crowded or poorly ventilated areas, wearing a high-quality mask (like an N95) drastically reduces the inhalation of aerosolized viruses and protects your lungs from airborne pollutants.</p>
            </div>
        </div>

        <div class="timeline-box left">
            <div class="content">
                <h3 style="color: #3b82f6;"><span class="icon">💧</span> Deep Hydration</h3>
                <p>Staying hydrated keeps the mucous membranes in your eyes, nose, and mouth moist, which acts as the primary physical line of defense to trap and expel invading pathogens before they enter the system.</p>
            </div>
        </div>

        <div class="timeline-box right">
            <div class="content">
                <h3 style="color: #64748b;"><span class="icon">🚫</span> Personal Boundaries</h3>
                <p>Never share personal hygiene items such as toothbrushes, razors, or lip balm. These items harbor infectious agents that can pass directly into your bloodstream or mucous membranes.</p>
            </div>
        </div>
        
    </div>
</div>

</body>
</html>