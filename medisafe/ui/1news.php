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
    <title>Live Health News - MediSafe</title>
    
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        
        /* UPDATED VARIABLES FOR FLOATING EFFECT */
        :root {
            --bg-body: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); /* Subtle background gradient */
            --bg-card: #ffffff;
            --bg-read-more: #f9fafb;
            --text-main: #2c3e50;
            --text-muted: #64748b;
            --border-color: rgba(0,0,0,0.05); /* Softer borders */
            --title-color: #4364F7;
            /* Layered shadow for depth */
            --float-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }

        .dark-mode {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --bg-read-more: #161e2d;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --title-color: #60a5fa;
            --float-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        body { 
            margin: 0; 
            font-family: 'Inter', sans-serif; 
            background: var(--bg-body); 
            background-attachment: fixed; /* Keeps gradient smooth while scrolling */
            color: var(--text-main); 
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* HEADER STYLES */
        .main-header { background: linear-gradient(135deg, #0052D4, #4364F7, #6FB1FC); padding: 25px 50px; display: flex; justify-content: space-between; align-items: center; border-bottom: 4px solid #2ecc71; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .logo-area { display: flex; align-items: center; gap: 15px; }
        .shield { font-size: 60px; color: #2ecc71; line-height: 1; }
        .title h1 { margin: 0; font-size: 36px; font-weight: 800; letter-spacing: 2px; color: white; }
        .title p { margin: 4px 0 0 0; font-size: 16px; color: #e0eafc; }
        .user-area { color: white; font-size: 15px; font-weight: 600; }
        .logout { background: #e74c3c; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; margin-left: 10px; transition: background 0.3s; }
        .logout:hover { background: #c0392b; }
        
        /* MENU STYLES */
        nav { 
            background: var(--bg-card); 
            text-align: center; 
            padding: 15px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
            position: sticky; 
            top: 0; 
            z-index: 100; 
            border-bottom: 1px solid var(--border-color);
            backdrop-filter: blur(8px); /* Frosted glass effect for light mode */
        }
        nav a { color: #4364F7; margin: 0 20px; text-decoration: none; font-weight: 600; text-transform: uppercase; font-size: 14px; letter-spacing: 1px; transition: color 0.3s; }
        .dark-mode nav a { color: #60a5fa; }
        nav a:hover { color: #2ecc71; }
        
        /* MAIN LAYOUT */
        .container { padding: 50px 40px; max-width: 1200px; margin: auto; }
        .section-title { text-align: center; margin-bottom: 10px; font-size: 32px; color: var(--title-color); font-weight: 800; }
        .section-subtitle { text-align: center; margin-bottom: 40px; color: var(--text-muted); font-size: 16px; }
        
        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        /* UPDATED NEWS CARD FOR FLOATING EFFECT */
        .news-card {
            background: var(--bg-card);
            border-radius: 20px; /* More rounded for a modern look */
            overflow: hidden;
            box-shadow: var(--float-shadow);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            display: flex;
            flex-direction: column;
            border: none; /* Removed the hard border-top to allow it to 'float' */
            position: relative;
        }

        /* Sublte indicator bar instead of thick border */
        .news-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: #4364F7;
        }

        .news-card:hover {
            transform: translateY(-15px); /* Lifts much higher */
            box-shadow: 0 30px 60px -12px rgba(50, 50, 93, 0.15), 0 18px 36px -18px rgba(0, 0, 0, 0.2);
        }

        .news-info {
            padding: 30px;
            flex-grow: 1;
        }

        .news-info h3 {
            margin: 0 0 15px 0;
            color: var(--text-main);
            font-size: 19px;
            font-weight: 700;
            line-height: 1.5;
        }

        .news-date {
            color: var(--text-muted);
            font-size: 13px;
            background: rgba(67, 100, 247, 0.05); /* Subtle pill background for date */
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
        }

        /* READ MORE BUTTON AREA */
        .read-more-box {
            background: var(--bg-read-more);
            padding: 20px;
            text-align: center;
            border-top: 1px solid var(--border-color);
        }

        .read-more-box a {
            color: var(--title-color);
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s;
        }
        
        .read-more-box a:hover {
            color: #2ecc71;
            letter-spacing: 2px; /* Slight expansion on hover */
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
        Welcome <?php echo htmlspecialchars($_SESSION['username']); ?> | 
        <a class="logout" href="/medisafe/auth/logout.php">Logout</a>
    </div>
</header>

<?php include 'menu.php'; ?>

<div class="container">
    <h2 class="section-title">Live Health News Feed</h2>
    <p class="section-subtitle">Auto-updating globally from top health sources.</p>
    
    <div class="news-grid">
        
        <?php
        $rss_url = 'https://news.google.com/rss/headlines/section/topic/HEALTH?hl=en-US&gl=US&ceid=US:en';
        $feed = @simplexml_load_file($rss_url);
        
        if($feed) {
            $limit = 9;
            $count = 0;
            
            foreach($feed->channel->item as $item) {
                if($count >= $limit) break;
                
                $title = $item->title;
                $link = $item->link;
                $date = date("F j, Y, g:i a", strtotime($item->pubDate)); 
                
                echo '<div class="news-card">';
                echo '  <div class="news-info">';
                echo '      <h3>' . htmlspecialchars($title) . '</h3>';
                echo '      <div class="news-date">📅 ' . htmlspecialchars($date) . '</div>';
                echo '  </div>';
                echo '  <div class="read-more-box">';
                echo '      <a href="' . htmlspecialchars($link) . '" target="_blank">Read Full Article &rarr;</a>';
                echo '  </div>';
                echo '</div>';
                
                $count++;
            }
        } else {
            echo '<p style="text-align:center; grid-column: 1 / -1;">Unable to load the latest news at this time. Please check your internet connection.</p>';
        }
        ?>

    </div>
</div>

</body>
</html>