<?php 
session_start();
include 'ai_logic.php'; 

// 1. Check if user is logged in
if(!isset($_SESSION['username'])){
    header("Location: ../auth/login.php");
    exit();
}

$external_results = [];
$search_query = "";

// 2. Logic for the Global Wide Search
if (isset($_POST['wide_search'])) {
    $search_query = htmlspecialchars($_POST['medicine_name']);
    $external_results = searchWideMedicine($search_query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medicines - MediSafe</title>
    <link rel="stylesheet" href="style.css">
    
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        
        :root {
            --bg-body: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            --bg-card: #ffffff;
            --text-color: #334155;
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
            transition: background 0.3s ease, color 0.3s ease;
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
        .title h1 { margin: 0; font-size: 36px; font-weight: 800; letter-spacing: 2px; color: white; }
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
        nav a:hover { color: #2ecc71; }
        
        .container { padding: 40px 20px; max-width: 1200px; margin: auto; }
        .section-title { text-align: center; margin-bottom: 40px; font-size: 32px; font-weight: 800; color: #4364F7; }

        /* FLOATING SEARCH BOX */
        .wide-search-box { 
            background: var(--bg-card); 
            padding: 40px; 
            border-radius: 24px; 
            box-shadow: var(--float-shadow); 
            margin-bottom: 60px; 
            text-align: center; 
            transition: transform 0.3s ease;
        }
        
        .search-input { 
            width: 50%; 
            padding: 16px 28px; 
            border: 2px solid var(--border-color); 
            border-radius: 50px; 
            outline: none; 
            font-size: 16px; 
            background: var(--bg-body); 
            color: var(--text-color);
            transition: border-color 0.3s;
        }
        .search-input:focus { border-color: #4364F7; }

        .search-btn { 
            padding: 16px 35px; 
            border-radius: 50px; 
            border: none; 
            background: #2ecc71; 
            color: white; 
            font-weight: 700; 
            cursor: pointer; 
            margin-left: 10px;
            transition: all 0.3s; 
        }
        .search-btn:hover { background: #27ae60; transform: scale(1.05); }

        /* MEDICINE GRID & CARDS */
        .medicine-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        
        .medicine-card, .wide-card { 
            background: var(--bg-card); 
            border-radius: 24px; 
            overflow: hidden; 
            box-shadow: var(--float-shadow); 
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); 
            border: none;
        }

        .medicine-card:hover, .wide-card:hover { 
            transform: translateY(-12px); 
            box-shadow: 0 30px 60px -12px rgba(0,0,0,0.15);
        }

        .med-image { width: 100%; height: 200px; object-fit: cover; }

        .med-info { padding: 25px; }
        .med-info h3 { margin: 0 0 10px 0; font-size: 22px; font-weight: 800; color: #4364F7; }
        
        .dosage-box { 
            background: rgba(46, 204, 113, 0.1); 
            border-left: 4px solid #2ecc71; 
            padding: 12px; 
            border-radius: 8px; 
            margin-top: 15px; 
            font-size: 13px; 
            color: var(--text-color);
        }

        .text-fallback {
            width: 100%;
            height: 150px;
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }
        .text-fallback span { font-weight: 800; color: #4364F7; text-transform: uppercase; letter-spacing: 1px; }

        .category-tag {
            background: #2ecc71;
            color: white;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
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
        Welcome <?php echo htmlspecialchars($_SESSION['username']); ?> | 
        <a class="logout" href="../auth/logout.php">logout</a>
    </div>
</header>

<?php include 'menu.php'; ?>

<div class="container">
    <div class="wide-search-box">
        <h2 style="color: #4364F7; font-weight: 800; margin-top:0;">Global Medicine Database</h2>
        <p style="margin-bottom: 25px; opacity: 0.8;">Search the National Library of Medicine for verified clinical data.</p>
        <form method="POST">
            <input type="text" name="medicine_name" class="search-input" placeholder="Enter drug name (e.g. Metformin)..." required>
            <button type="submit" name="wide_search" class="search-btn">WIDE SEARCH</button>
        </form>

        <?php if ($external_results): ?>
        <div class="external-results" style="margin-top: 40px; border-top: 1px solid var(--border-color); padding-top: 40px;">
            <h3 style="color: #0052D4; margin-bottom: 30px; font-weight: 800;">Global Results</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px;">
                <?php foreach ($external_results as $res): ?>
                    <div class="wide-card">
                        <div class="card-media">
                            <?php if (!empty($res['image'])): ?>
                                <img src="<?php echo $res['image']; ?>" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" style="width:100%; height:150px; object-fit:cover;">
                                <div class="text-fallback" style="display:none;"><span><?php echo $res['name']; ?></span></div>
                            <?php else: ?>
                                <div class="text-fallback"><span><?php echo $res['name']; ?></span></div>
                            <?php endif; ?>
                        </div>
                        <div class="card-content" style="padding: 20px; text-align: left;">
                            <span class="category-tag">Official Record</span>
                            <h4 style="margin: 10px 0 5px 0; font-weight: 800;"><?php echo $res['name']; ?></h4>
                            <p style="font-size: 13px; opacity: 0.7;">Verified pharmaceutical entry via RxNav API.</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <h2 class="section-title">Common Medicines</h2>
    
    <div class="medicine-grid">
        <div class="medicine-card">
            <img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=400" class="med-image">
            <div class="med-info">
                <h3>Paracetamol</h3>
                <p>Relieves pain and fever effectively.</p>
                <div class="dosage-box"><strong>Adults:</strong> 500mg - 1g every 4-6h.</div>
            </div>
        </div>

        <div class="medicine-card">
            <img src="https://images.unsplash.com/photo-1628771065518-0d82f1938462?w=400" class="med-image">
            <div class="med-info">
                <h3>Amoxicillin</h3>
                <p>Broad-spectrum antibiotic for infections.</p>
                <div class="dosage-box"><strong>Adults:</strong> 250mg 3 times daily.</div>
            </div>
        </div>

        <div class="medicine-card">
            <div class="text-fallback" style="height: 200px;"><span>Ibuprofen</span></div>
            <div class="med-info">
                <h3>Ibuprofen</h3>
                <p>Anti-inflammatory for pain and swelling.</p>
                <div class="dosage-box"><strong>Adults:</strong> 200mg - 400mg every 4-6h.</div>
            </div>
        </div>

        <div class="medicine-card">
            <div class="text-fallback" style="height: 200px;"><span>Cetirizine</span></div>
            <div class="med-info">
                <h3>Cetirizine</h3>
                <p>Non-drowsy antihistamine for allergies.</p>
                <div class="dosage-box"><strong>Adults:</strong> 10mg once daily.</div>
            </div>
        </div>

        <div class="medicine-card">
            <div class="text-fallback" style="height: 200px;"><span>Salbutamol</span></div>
            <div class="med-info">
                <h3>Salbutamol</h3>
                <p>Relaxes airway muscles for asthma relief.</p>
                <div class="dosage-box"><strong>Inhalation:</strong> 1-2 puffs as needed.</div>
            </div>
        </div>

        <div class="medicine-card">
            <div class="text-fallback" style="height: 200px;"><span>Loperamide</span></div>
            <div class="med-info">
                <h3>Loperamide</h3>
                <p>Fast-acting relief for acute diarrhea symptoms.</p>
                <div class="dosage-box"><strong>Adults:</strong> 4mg initially, then 2mg per stool.</div>
            </div>
        </div>
    </div>
</div>

</body>
</html>