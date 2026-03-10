<nav>
    <a href="/medisafe/ui/index.php">HOME</a>
    <a href="/medisafe/ui/1news.php">NEWS</a>
    <a href="/medisafe/ui/2medicine.php">MEDICINES</a>
    <a href="/medisafe/ui/5viruses.php">VIRUSES</a>
    <a href="/medisafe/ui/3prevention.php">PREVENTION</a>
    <a href="/medisafe/ui/4safety.php">SAFETY</a>
    <a href="/medisafe/ui/6help.php">CARE CENTER</a>
    <a href="/medisafe/ui/7about.php">ABOUT</a>
</nav>

<button id="darkModeToggle" class="floating-circle">🌙</button>
<script>
    const btn = document.getElementById('darkModeToggle');
    const html = document.documentElement;

    // Load saved theme
    if (localStorage.getItem('theme') === 'dark') {
        html.classList.add('dark-mode');
        btn.innerText = "☀️";
    }

    btn.addEventListener('click', () => {
        html.classList.toggle('dark-mode');
        // Save to browser memory
        if (html.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            btn.innerText = "☀️";
        } else {
            localStorage.setItem('theme', 'light');
            btn.innerText = "🌙";
        }
    });
</script>