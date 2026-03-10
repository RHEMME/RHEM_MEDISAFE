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
    
    <title>Virus Database - MediSafe</title>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=JetBrains+Mono:wght@500&display=swap');
        
        :root {
            --bg-body: #f1f5f9; 
            --bg-card: rgba(255, 255, 255, 0.9);
            --text-color: #1e293b;
            --nav-bg: rgba(255, 255, 255, 0.85);
            --card-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --border-ui: rgba(67, 100, 247, 0.2);
            --glass-stroke: #ffffff;
        }

        .dark-mode {
            --bg-body: #020617;
            --bg-card: #1e293b;
            --text-color: #f8fafc;
            --nav-bg: #1e293b;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.5);
            --border-ui: rgba(255, 255, 255, 0.1);
            --glass-stroke: rgba(255, 255, 255, 0.1);
        }
        
        body { 
            margin: 0; 
            font-family: 'Inter', sans-serif; 
            background: var(--bg-body); 
            background-image: radial-gradient(var(--border-ui) 1px, transparent 1px);
            background-size: 30px 30px;
            color: var(--text-color); 
            transition: background 0.4s ease, color 0.4s ease;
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
        .shield { font-size: 60px; color: #2ecc71; line-height: 1; filter: drop-shadow(0 0 10px rgba(46, 204, 113, 0.3)); }
        .title h1 { margin: 0; font-size: 36px; font-weight: 800; letter-spacing: 2px; color: white; }
        .title p { margin: 4px 0 0 0; font-size: 16px; color: #e0eafc; }
        .user-area { color: white; font-size: 15px; font-weight: 600; }
        .logout { background: #e74c3c; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; margin-left: 10px; transition: background 0.3s; }
        
        nav { 
            background: var(--nav-bg); 
            backdrop-filter: blur(12px);
            text-align: center; 
            padding: 15px; 
            position: sticky; 
            top: 0; 
            z-index: 100; 
            border-bottom: 1px solid var(--border-ui);
        }
        nav a { color: #4364F7; margin: 0 20px; text-decoration: none; font-weight: 700; text-transform: uppercase; font-size: 14px; transition: 0.3s; }

        .container { padding: 50px 40px; max-width: 1200px; margin: auto; }
        .section-title { 
            text-align: center; 
            font-size: 42px; 
            font-weight: 800;
            background: linear-gradient(to right, #4364F7, #6FB1FC);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase; 
        }
        .section-subtitle { text-align: center; margin-bottom: 50px; color: #64748b; font-family: 'JetBrains Mono', monospace; }
        
        .virus-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .flip-card { background-color: transparent; width: 100%; height: 420px; perspective: 1500px; }
        .flip-card-inner { position: relative; width: 100%; height: 100%; transition: transform 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275); transform-style: preserve-3d; }
        .flip-card:hover .flip-card-inner { transform: rotateY(180deg); }

        .flip-card-front, .flip-card-back {
            position: absolute; width: 100%; height: 100%; backface-visibility: hidden;
            border-radius: 24px; box-shadow: var(--card-shadow); border: 2px solid var(--glass-stroke);
        }

        .flip-card-front {
            background: var(--bg-card); backdrop-filter: blur(8px);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
        }

        .microscope-lens {
            width: 190px; height: 190px; border-radius: 50%; object-fit: cover;
            margin-bottom: 20px; padding: 10px; background: white;
            box-shadow: inset 0 0 15px rgba(0,0,0,0.1); transition: 0.6s ease;
        }
        .flip-card:hover .microscope-lens { transform: scale(1.1) rotate(5deg); }

        .flip-card-back {
            color: white; transform: rotateY(180deg); padding: 35px;
            display: flex; flex-direction: column; justify-content: center; text-align: left;
            font-family: 'JetBrains Mono', monospace;
        }
        .flip-card-back h3 { font-size: 18px; text-transform: uppercase; border-bottom: 2px solid rgba(255,255,255,0.3); padding-bottom: 10px; }

        .data-row {
            margin-bottom: 15px; font-size: 12px; line-height: 1.5;
            background: rgba(0,0,0,0.15); padding: 10px; border-radius: 10px; border-left: 4px solid #fde047;
        }
        .data-row strong { display: block; font-size: 10px; color: #fde047; text-transform: uppercase; margin-bottom: 3px; }
    </style>
</head>
<body>

<header class="main-header">
    <div class="logo-area">
        <div class="shield">🛡️</div>
        <div class="title"><h1>MEDISAFE</h1><p>Your Trusted Health Companion</p></div>
    </div>
    <div class="user-area">Welcome <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> | <a class="logout" href="/medisafe/auth/logout.php">Logout</a></div>
</header>

<?php include 'menu.php'; ?>

<div class="container">
    <h2 class="section-title">Verified Pathogen Samples</h2>
    <p class="section-subtitle">[ ENHANCED MICROSCOPY DATASET ]</p>
    
    <div class="virus-grid">
        
        <div class="flip-card">
            <div class="flip-card-inner">
                <div class="flip-card-front" style="border-color: #ef4444;">
                    <img src="https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?auto=format&fit=crop&w=400&q=80" class="microscope-lens" style="border-color: #ef4444;">
                    <h3 style="color: #ef4444;">Influenza-A</h3>
                </div>
                <div class="flip-card-back" style="background: linear-gradient(135deg, #ef4444, #b91c1c);">
                    <h3>Lab Report</h3>
                    <div class="data-row"><strong>Morphology</strong>Spherical enveloped particles.</div>
                    <div class="data-row"><strong>Transmission</strong>Airborne droplet nuclei.</div>
                    <div class="data-row"><strong>Status</strong>Seasonal monitoring active.</div>
                </div>
            </div>
        </div>

        <div class="flip-card">
            <div class="flip-card-inner">
                <div class="flip-card-front" style="border-color: #f59e0b;">
                    <img src="https://images.unsplash.com/photo-1583324113626-70df0f4deaab?auto=format&fit=crop&w=400&q=80" class="microscope-lens" style="border-color: #f59e0b;">
                    <h3 style="color: #f59e0b;">SARS-CoV-2</h3>
                </div>
                <div class="flip-card-back" style="background: linear-gradient(135deg, #f59e0b, #b45309);">
                    <h3>Lab Report</h3>
                    <div class="data-row"><strong>Morphology</strong>Distinctive protein crown.</div>
                    <div class="data-row"><strong>Transmission</strong>Aerosolized inhalation.</div>
                    <div class="data-row"><strong>Status</strong>Pandemic surveillance.</div>
                </div>
            </div>
        </div>

        <div class="flip-card">
            <div class="flip-card-inner">
                <div class="flip-card-front" style="border-color: #8b5cf6;">
                    <img src="https://images.unsplash.com/photo-1614935151651-0bea6508db6b?auto=format&fit=crop&w=400&q=80" class="microscope-lens" style="border-color: #8b5cf6;">
                    <h3 style="color: #8b5cf6;">Ebolavirus</h3>
                </div>
                <div class="flip-card-back" style="background: linear-gradient(135deg, #8b5cf6, #5b21b6);">
                    <h3>Lab Report</h3>
                    <div class="data-row"><strong>Morphology</strong>Filamentous "Shepherd's Crook".</div>
                    <div class="data-row"><strong>Transmission</strong>Fluid exchange.</div>
                    <div class="data-row"><strong>Status</strong>High-containment protocol.</div>
                </div>
            </div>
        </div>

        <div class="flip-card">
            <div class="flip-card-inner">
                <div class="flip-card-front" style="border-color: #3b82f6;">
                    <img src="https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=400&q=80" class="microscope-lens" style="border-color: #3b82f6;">
                    <h3 style="color: #3b82f6;">Bacteriophage</h3>
                </div>
                <div class="flip-card-back" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                    <h3>Lab Report</h3>
                    <div class="data-row"><strong>Morphology</strong>Icosahedral head / complex tail.</div>
                    <div class="data-row"><strong>Target</strong>Infects specific bacteria.</div>
                    <div class="data-row"><strong>Utility</strong>Phage therapy research.</div>
                </div>
            </div>
        </div>

        <div class="flip-card">
            <div class="flip-card-inner">
                <div class="flip-card-front" style="border-color: #fbbf24;">
                    <img src="https://images.unsplash.com/photo-1579154341098-e4e158cc7f55?auto=format&fit=crop&w=400&q=80" class="microscope-lens" style="border-color: #fbbf24;">
                    <h3 style="color: #fbbf24;">Plasmodium</h3>
                </div>
                <div class="flip-card-back" style="background: linear-gradient(135deg, #fbbf24, #92400e);">
                    <h3>Lab Report</h3>
                    <div class="data-row"><strong>Morphology</strong>Ring-stage intracellular parasite.</div>
                    <div class="data-row"><strong>Vector</strong>Anopheles mosquito.</div>
                    <div class="data-row"><strong>Status</strong>Tropical disease control.</div>
                </div>
            </div>
        </div>

        <div class="flip-card">
            <div class="flip-card-inner">
                <div class="flip-card-front" style="border-color: #10b981;">
                    <img src="https://images.unsplash.com/photo-1583912267550-d44d4a3c5a71?auto=format&fit=crop&w=400&q=80" class="microscope-lens" style="border-color: #10b981;">
                    <h3 style="color: #10b981;">Streptococcus</h3>
                </div>
                <div class="flip-card-back" style="background: linear-gradient(135deg, #10b981, #065f46);">
                    <h3>Lab Report</h3>
                    <div class="data-row"><strong>Morphology</strong>Chains of cocci (spheres).</div>
                    <div class="data-row"><strong>Pathology</strong>Pneumonia / Strep throat.</div>
                    <div class="data-row"><strong>Diagnosis</strong>Gram-positive stain.</div>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>