<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: /medisafe/auth/login.php");
    exit();
}

// --- SECURE AI API CONNECTION START ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'ask_ai') {
    $userMessage = $_POST['message'];
    $apiKey = 'AIzaSyBXdHLsAQOhR5iYlo4keS3AUEycWu-M41U';

    if (empty($apiKey)) {
        echo "Error: API Key missing.";
        exit;
    }

    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $apiKey;

    $prompt = "You are a helpful, professional medical assistant AI for the app MediSafe. Keep answers brief (under 3 sentences), easy to understand, and always advise seeing a doctor for serious issues. The user says: " . $userMessage;

    $data = [
        "contents" => [
            ["parts" => [["text" => $prompt]]]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    
    if(curl_errno($ch)){
        echo "Connection Error: " . curl_error($ch);
        curl_close($ch);
        exit;
    }
    curl_close($ch);

    $json = json_decode($response, true);
   
    if (isset($json['error'])) {
        echo "Google Error: " . $json['error']['message'];
        exit;
    }

    if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
        echo $json['candidates'][0]['content']['parts'][0]['text'];
    } else {
        echo "I'm having trouble connecting. Please try again or consult a real doctor.";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Medical Assistance - MediSafe</title>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        
        /* HEADER AND BASE STYLES COPIED FROM MEDICINE PAGE */
        :root {
            --bg-body: #f4f7f6;
            --bg-card: #ffffff;
            --text-main: #2c3e50;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --input-bg: #ffffff;
        }

        .dark-mode {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --input-bg: #1e293b;
        }

        body { 
            margin: 0; 
            font-family: 'Inter', sans-serif; 
            background: var(--bg-body); 
            color: var(--text-main); 
            transition: background 0.3s ease, color 0.3s ease;
        }
        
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
        
        nav { 
            background: var(--bg-card); 
            text-align: center; 
            padding: 15px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
            position: sticky; 
            top: 0; 
            z-index: 100; 
            transition: background 0.3s ease;
        }
        nav a { color: #4364F7; margin: 0 20px; text-decoration: none; font-weight: 600; text-transform: uppercase; font-size: 14px; letter-spacing: 1px; transition: color 0.3s; }
        nav a:hover { color: #2ecc71; }

        /* PORTAL SPECIFIC STYLES */
        .container { padding: 40px; max-width: 1000px; margin: auto; }
        .section-title { text-align: center; margin-bottom: 10px; font-size: 36px; color: #1a5bb8; }
        .dark-mode .section-title { color: #60a5fa; }
        .section-subtitle { text-align: center; margin-bottom: 40px; color: var(--text-muted); }

        .choice-container { display: flex; gap: 30px; justify-content: center; margin-bottom: 40px; }
        .choice-card { background: var(--bg-card); width: 45%; padding: 40px 20px; text-align: center; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); cursor: pointer; transition: 0.3s; border: 2px solid transparent; }
        .choice-card h3 { color: var(--text-main); margin-bottom: 10px; }
        .choice-card p { color: var(--text-muted); }
        .choice-card:hover { transform: translateY(-5px); border-color: #4364F7; }

        .portal-section { display: none; background: var(--bg-card); border-radius: 16px; padding: 30px; border-top: 5px solid #ccc; animation: fadeIn 0.5s; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .chat-box { background: var(--bg-body); border-radius: 12px; height: 350px; padding: 20px; overflow-y: auto; margin-bottom: 20px; display: flex; flex-direction: column; gap: 15px; border: 1px solid var(--border-color); }
        .message { max-width: 75%; padding: 12px 16px; border-radius: 12px; font-size: 15px; line-height: 1.5; }
        .ai-message { background: #ede9fe; color: #4c1d95; align-self: flex-start; }
        .dark-mode .ai-message { background: #2e1065; color: #e9d5ff; }
        .user-message { background: #0052D4; color: white; align-self: flex-end; }

        .chat-input-area { display: flex; gap: 10px; }
        .chat-input-area input { flex-grow: 1; padding: 15px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--input-bg); color: var(--text-main); }
        .chat-input-area button { background: #8b5cf6; color: white; border: none; padding: 0 25px; border-radius: 8px; font-weight: 600; cursor: pointer; }

        .doc-form input, .doc-form textarea, .doc-form select { width: 100%; box-sizing: border-box; margin-bottom: 15px; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--input-bg); color: var(--text-main); }
        .back-btn { background: none; border: none; color: var(--text-muted); cursor: pointer; font-weight: 600; margin-bottom: 20px; }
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
    <h2 class="section-title">How can we help you today?</h2>
    <p class="section-subtitle">Choose between instant AI guidance or booking a verified medical professional.</p>

    <div class="choice-container" id="choice-menu">
        <div class="choice-card" onclick="openPortal('ai')">
            <div style="font-size:60px;">🤖</div>
            <h3>MediSafe AI</h3>
            <p>Ask medical questions and get instant, intelligent answers.</p>
        </div>
        <div class="choice-card" onclick="openPortal('doc')">
            <div style="font-size:60px;">🩺</div>
            <h3>Real Doctor</h3>
            <p>Schedule a secure telemedicine appointment with a licensed physician.</p>
        </div>
    </div>

    <div id="ai-portal" class="portal-section" style="border-top-color: #8b5cf6;">
        <button class="back-btn" onclick="goBack()">&larr; Back</button>
        <h3 style="color: #8b5cf6;">🤖 MediSafe AI Assistant</h3>
        <div class="chat-box" id="chat-box">
            <div class="message ai-message">Hello! I'm the MediSafe AI. How can I assist you with your health today?</div>
        </div>
        <div class="chat-input-area">
            <input type="text" id="user-input" placeholder="Type your message..." onkeypress="if(event.key==='Enter')sendMessage()">
            <button id="send-btn" onclick="sendMessage()">Send</button>
        </div>
    </div>

    <div id="doc-portal" class="portal-section" style="border-top-color: #2ecc71;">
        <button class="back-btn" onclick="goBack()">&larr; Back</button>
        <h3 style="color: #2ecc71;">🩺 Request Appointment</h3>
        <form class="doc-form" onsubmit="event.preventDefault(); alert('Request sent successfully!'); goBack();">
            <input type="text" placeholder="Full Name" required>
            <select required>
                <option value="">Consultation Type</option>
                <option>General Checkup</option>
                <option>Urgent Consultation</option>
            </select>
            <textarea rows="4" placeholder="Describe your concern..." required></textarea>
            <button type="submit" style="background:#2ecc71; color:white; border:none; padding:15px; border-radius:8px; width:100%; font-weight:800; cursor:pointer;">Request Now</button>
        </form>
    </div>
</div>

<script>
    function openPortal(type) {
        document.getElementById('choice-menu').style.display = 'none';
        document.getElementById(type + '-portal').style.display = 'block';
    }

    function goBack() {
        document.getElementById('ai-portal').style.display = 'none';
        document.getElementById('doc-portal').style.display = 'none';
        document.getElementById('choice-menu').style.display = 'flex';
    }

    async function sendMessage() {
        const input = document.getElementById('user-input');
        const btn = document.getElementById('send-btn');
        const box = document.getElementById('chat-box');
        const text = input.value.trim();
        if(!text) return;

        box.innerHTML += `<div class="message user-message">${text}</div>`;
        input.value = '';
        box.scrollTop = box.scrollHeight;

        btn.disabled = true;
        btn.innerText = '...';

        const formData = new FormData();
        formData.append('action', 'ask_ai');
        formData.append('message', text);

        try {
            const res = await fetch('', { method: 'POST', body: formData });
            const aiText = await res.text();
            box.innerHTML += `<div class="message ai-message">${aiText}</div>`;
        } catch (err) {
            box.innerHTML += `<div class="message ai-message" style="color:red;">Connection error.</div>`;
        } finally {
            btn.disabled = false;
            btn.innerText = 'Send';
            box.scrollTop = box.scrollHeight;
        }
    }
</script>
</body>
</html>