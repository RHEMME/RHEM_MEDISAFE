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
    
    <title>Safety & First Aid - MediSafe</title>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        
        :root {
            --bg-body: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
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
        .title h1 { margin: 0; font-size: 36px; font-weight: 800; letter-spacing: 2px; color: white; text-transform: uppercase; }
        .title p { margin: 4px 0 0 0; font-size: 16px; color: #e0eafc; }
        .user-area { color: white; font-size: 15px; font-weight: 600; }
        .logout { background: #e74c3c; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; margin-left: 10px; transition: background 0.3s; }
        .logout:hover { background: #c0392b; }
        
        /* NAV */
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
        
        .container { padding: 40px 20px; max-width: 900px; margin: auto; }
        
        /* PULSING SOS BANNER */
        .sos-banner {
            background: #fee2e2;
            border: 2px solid #ef4444;
            color: #b91c1c;
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            font-weight: 800;
            font-size: 18px;
            margin-bottom: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            animation: pulse-red 2s infinite;
        }

        .dark-mode .sos-banner { background: #450a0a; color: #fca5a5; }

        @keyframes pulse-red {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1.02); box-shadow: 0 0 0 20px rgba(239, 68, 68, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        /* ACCORDION (DETAILS) */
        details {
            background: var(--bg-card);
            margin-bottom: 20px;
            border-radius: 18px;
            box-shadow: var(--float-shadow);
            border: 1px solid var(--border-color);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        details[open] {
            border-left: 8px solid #ef4444; 
            transform: scale(1.02);
        }

        summary {
            padding: 22px 30px;
            font-size: 20px;
            font-weight: 800;
            color: #4364F7;
            cursor: pointer;
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.3s;
        }

        summary:hover { background: rgba(67, 100, 247, 0.05); }

        summary::after {
            content: '+';
            font-size: 24px;
            font-weight: 400;
            transition: transform 0.3s ease;
        }

        details[open] summary::after {
            content: '−';
            color: #ef4444;
            transform: rotate(180deg);
        }

        .panel-content {
            padding: 10px 30px 30px 30px;
            color: var(--text-color);
            line-height: 1.8;
            font-size: 16px;
            border-top: 1px solid var(--border-color);
        }

        .panel-content li { margin-bottom: 12px; }

        .warning-text {
            color: #ef4444;
            font-weight: 800;
            background: rgba(239, 68, 68, 0.1);
            padding: 10px 15px;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .instruction-img {
            margin: 20px 0;
            border-radius: 12px;
            width: 100%;
            max-width: 500px;
        }
    </style>
</head>
<body>

<header class="main-header">
    <div class="logo-area">
        <div class="shield">🛡️</div>
        <div class="title"><h1>MEDISAFE</h1><p>Your Trusted Health Companion</p></div>
    </div>
    <div class="user-area">
        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> | 
        <a class="logout" href="/medisafe/auth/logout.php">Logout</a>
    </div>
</header>

<?php include 'menu.php'; ?>

<div class="container">
    
    <div class="sos-banner">
        🚨 IN A SEVERE EMERGENCY, CALL EMERGENCY SERVICES (911) IMMEDIATELY 🚨
    </div>

    <h2 style="text-align: center; color: #4364F7; margin-bottom: 40px; font-weight: 800; font-size: 32px;">First Aid Action Protocols</h2>

    <details>
        <summary>Cardiac Arrest (CPR)</summary>
        <div class="panel-content">
            <p class="warning-text">If the person is unconscious and not breathing normally, begin CPR immediately.</p>
            
            <ol>
                <li><strong>Call for help:</strong> Dial emergency services or instruct someone specifically to do it.</li>
                <li><strong>Position hands:</strong> Place the heel of one hand on the center of the chest. Place your other hand on top.</li>
                <li><strong>Push hard and fast:</strong> Push straight down at least 2 inches at a rate of 100-120 compressions per minute.</li>
                <li><strong>Keep going:</strong> Do not stop until professional help arrives or an AED is ready.</li>
            </ol>
        </div>
    </details>

    <details>
        <summary>Choking (Heimlich Maneuver)</summary>
        <div class="panel-content">
            <p class="warning-text">If the person cannot cough, speak, or breathe, act quickly.</p>
            
            <ol>
                <li><strong>Stand behind them:</strong> Wrap your arms around their waist.</li>
                <li><strong>Make a fist:</strong> Place the thumb side just above their navel.</li>
                <li><strong>Thrust upward:</strong> Give quick, upward thrusts into the abdomen until the object is forced out.</li>
            </ol>
        </div>
    </details>

    <details>
        <summary>Stroke (F.A.S.T.)</summary>
        <div class="panel-content">
            <p class="warning-text">Time is critical. Use the F.A.S.T. method to identify symptoms.</p>
            [Image explaining the FAST stroke acronym: Face, Arms, Speech, Time]
            <ol>
                <li><strong>Face:</strong> Ask the person to smile. Does one side droop?</li>
                <li><strong>Arms:</strong> Ask them to raise both arms. Does one drift downward?</li>
                <li><strong>Speech:</strong> Is their speech slurred or strange?</li>
                <li><strong>Time:</strong> If any signs are present, call emergency services immediately.</li>
            </ol>
        </div>
    </details>

    <details>
        <summary>Severe Bleeding</summary>
        <div class="panel-content">
            <ol>
                <li><strong>Apply direct pressure:</strong> Use a clean cloth or sterile bandage to press firmly on the wound.</li>
                <li><strong>Elevate:</strong> Raise the injury above the level of the heart if possible.</li>
                <li><strong>Add layers:</strong> If blood soaks through, add more cloth on top. Do not remove the base layer.</li>
            </ol>
        </div>
    </details>

    <details>
        <summary>Burns & Scalds</summary>
        <div class="panel-content">
            <ol>
                <li><strong>Cool the burn:</strong> Run under cool (not cold) running water for 10-15 minutes.</li>
                <li><strong>Remove tight items:</strong> Remove rings or watches before swelling starts.</li>
                <li><strong>Cover loosely:</strong> Use sterile, non-adhesive gauze or plastic wrap.</li>
                <li><strong class="warning-text">DO NOT:</strong> Do not apply butter, ice, or ointments to a fresh burn.</li>
            </ol>
        </div>
    </details>

    <details>
        <summary>Seizures</summary>
        <div class="panel-content">
            <ol>
                <li><strong>Keep them safe:</strong> Move nearby objects (furniture, etc.) away to prevent injury.</li>
                <li><strong>Cushion the head:</strong> Place something soft like a folded jacket under their head.</li>
                <li><strong>Time it:</strong> If the seizure lasts more than 5 minutes, call 911.</li>
                <li><strong class="warning-text">DO NOT:</strong> Do not restrain the person or put anything in their mouth.</li>
            </ol>
        </div>
    </details>

</div>

</body>
</html>