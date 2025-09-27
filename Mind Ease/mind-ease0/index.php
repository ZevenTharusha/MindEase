<?php require_once __DIR__.'/php/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <?php
    // robust css path builder
    $scriptDir = str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME']));
    if ($scriptDir === '/' || $scriptDir === '\\') $scriptDir = '';
    $cssFile = __DIR__.'/assets/css/styles.css';
    $ver = file_exists($cssFile) ? filemtime($cssFile) : time();
    $cssHref = $scriptDir . '/assets/css/styles.css?v=' . $ver;
  ?>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Release Your Mind</title>
  <link rel="stylesheet" href="<?= htmlspecialchars($cssHref, ENT_QUOTES, 'UTF-8') ?>">
  <style>
    #balls { position: fixed; left:0; top:0; width:100vw; height:100vh; z-index: -1; pointer-events:none; }
    .topbar, .hero { position: relative; z-index: 1; }
    /* Button styles for consistent visibility */
    .btn { 
        display: inline-flex; 
        align-items: center; 
        justify-content: center; 
        padding: 10px 14px; 
        border-radius: 22px; 
        border: 1px solid transparent; 
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff; 
        text-decoration: none; 
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn:hover { 
        filter: brightness(1.06); 
        transform: translateY(-1px);
    }
    .btn.ghost { 
        background: transparent; 
        border: 2px solid rgba(255,255,255,0.8); 
        color: #fff; 
    }
    .btn.ghost:hover {
        background: rgba(255,255,255,0.1);
        border-color: rgba(255,255,255,1);
    }
    
    /* Light mode button overrides */
    [data-theme="light"] .btn.ghost {
        border: 2px solid rgba(102, 126, 234, 0.8);
        color: #667eea;
    }
    [data-theme="light"] .btn.ghost:hover {
        background: rgba(102, 126, 234, 0.1);
        border-color: #667eea;
    }
    
    .btn.cta {
      display: inline-block;
      padding: 1em 2em;
      font-size: 1.2em;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #fff;
      border: none;
      border-radius: 2em;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 2em;
      text-decoration: none;
      position: relative;
      overflow: hidden;
    }
    .btn.cta:hover { 
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    }
    .btn.cta::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }
    .btn.cta:hover::before {
      left: 100%;
    }
    
    .chat-bubble {
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 20px;
      padding: 20px;
      margin: 20px 0;
      animation: fadeInUp 0.8s ease-out;
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      25% { transform: translateY(-20px) rotate(5deg); }
      50% { transform: translateY(-10px) rotate(0deg); }
      75% { transform: translateY(-15px) rotate(-5deg); }
    }
    
    @keyframes pulse {
      0%, 100% { opacity: 0.4; transform: scale(1); }
      50% { opacity: 0.7; transform: scale(1.05); }
    }
    
    .ball {
      animation: float 8s ease-in-out infinite, pulse 4s ease-in-out infinite;
    }

    /* Dark mode button styling */
    .btn.dark-mode {
        background: transparent;
        border: 2px solid rgba(255,255,255,0.8);
        color: #fff;
        padding: 8px 12px;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: all 0.3s ease;
        margin-left: auto;
    }
    
    .btn.dark-mode:hover {
        background: rgba(255,255,255,0.1);
        border-color: rgba(255,255,255,1);
        transform: scale(1.1);
    }
    
    /* Light mode dark mode button overrides */
    [data-theme="light"] .btn.dark-mode {
        border: 2px solid rgba(102, 126, 234, 0.8);
        color: #667eea;
    }
    [data-theme="light"] .btn.dark-mode:hover {
        background: rgba(102, 126, 234, 0.1);
        border-color: #667eea;
    }
    
    /* Topbar layout */
    .topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        position: relative;
        z-index: 10;
    }
    
    .spacer {
        flex: 1;
    }
    
    /* Expand blur effect to whole page */
    body.landing {
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    
    /* Enhanced blur effect for all elements */
    .topbar, .hero, .chat-bubble {
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
    }
    
    /* Counselor registration link styling */
    .counselor-link {
        color: rgba(255, 255, 255, 0.9);
        font-weight: 500;
    }
    
    .counselor-register-link {
        color: #4facfe;
        text-decoration: underline;
        font-weight: 600;
        transition: all 0.3s ease;
        text-shadow: 0 1px 3px rgba(79, 172, 254, 0.3);
    }
    
    .counselor-register-link:hover {
        color: #00f2fe;
        text-shadow: 0 2px 8px rgba(0, 242, 254, 0.5);
        transform: translateY(-1px);
    }
    
    /* Light mode counselor link styling */
    [data-theme="light"] .counselor-link {
        color: rgba(0, 0, 0, 0.8);
    }
    
    [data-theme="light"] .counselor-register-link {
        color: #667eea;
        text-shadow: 0 1px 3px rgba(102, 126, 234, 0.3);
    }
    
    [data-theme="light"] .counselor-register-link:hover {
        color: #764ba2;
        text-shadow: 0 2px 8px rgba(118, 75, 162, 0.4);
    }
  </style>
</head>
<body class="landing">
  <header class="topbar">
    <img src="assets/img/logo.svg" alt="School Support Chat" class="logo">
    <div class="spacer"></div>
    <button id="modeToggle" class="btn dark-mode" title="Toggle theme">🌙</button>
  </header>

  <main class="hero">
    <div class="chat-bubble">
      <h1>Release Your Mind</h1>
      <p class="muted">Your safe space to talk about anything. We're here to listen and help.</p>
      <div class="chat-message">
        <div class="message-bubble">
          <p>👋 Hi there! What's on your mind today?</p>
        </div>
      </div>
      
      <div style="text-align: center;">
        <a href="login.php" class="btn cta">Start Your Journey</a>
        <div class="counselor-link" style="margin-top: 20px; font-size: 14px;">
          <span>Are you a counselor?</span> 
          <a href="counselor_signup.php" class="counselor-register-link">Register here</a>
        </div>
      </div>
    </div>
  </main>

  <div id="balls"></div>

  <script src="assets/js/theme.js"></script>
  <script>
    const colors = ['#667eea','#764ba2','#f093fb','#f5576c','#4facfe','#00f2fe'];
    const balls = document.getElementById('balls');
    
    for(let i=0;i<15;i++){
      const b = document.createElement('div');
      b.className='ball';
      const s = 40 + Math.random()*80;
      b.style.width=b.style.height = s+'px';
      b.style.background = colors[i%colors.length];
      b.style.left = Math.random()*90+'vw';
      b.style.top  = (10+Math.random()*70)+'vh';
      b.style.position = 'absolute';
      b.style.borderRadius = '50%';
      b.style.opacity = 0.3;
      b.style.animationDelay = (Math.random()*4)+'s';
      b.style.animationDuration = (6 + Math.random()*4)+'s';
      balls.appendChild(b);
    }
    // theme toggling handled by assets/js/theme.js
    
    // Force update theme button for index page
    function updateIndexThemeButton() {
        const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
        const modeToggle = document.getElementById('modeToggle');
        if (modeToggle) {
            // Fix: Reverse the logic - moon for light mode, sun for dark mode
            const newIcon = currentTheme === 'light' ? '🌙' : '☀️';
            modeToggle.innerHTML = newIcon;
            modeToggle.title = currentTheme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
            console.log('Index page: Updated theme button to', newIcon, 'for theme', currentTheme);
        }
    }
    
    // Update on page load and theme changes
    setTimeout(updateIndexThemeButton, 50);
    setTimeout(updateIndexThemeButton, 200);
    setTimeout(updateIndexThemeButton, 500);
    window.addEventListener('themeChanged', updateIndexThemeButton);
    
    // Also add click handler to ensure immediate update
    document.getElementById('modeToggle').addEventListener('click', () => {
        setTimeout(updateIndexThemeButton, 10);
    });
  </script>
</body>
</html>
