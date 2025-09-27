<?php 
require_once __DIR__.'/php/config.php'; 
// Redirect to login page since it now has both login and signup forms
header('Location: login.php');
exit;
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sign Up — Mind Ease</title>
  <link rel="stylesheet" href="<?= $cssHref ?>">
  <style>
    :root {
      --bg-gradient-light: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --bg-gradient-dark: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
      --container-bg-light: rgba(255,255,255,0.1);
      --container-bg-dark: rgba(0,0,0,0.3);
      --text-light: #333;
      --text-dark: #fff;
    }

    [data-theme="dark"] {
      --bg-gradient: var(--bg-gradient-dark);
      --container-bg: var(--container-bg-dark);
      --text-color: var(--text-dark);
    }

    [data-theme="light"] {
      --bg-gradient: var(--bg-gradient-light);
      --container-bg: var(--container-bg-light);
      --text-color: var(--text-light);
    }

    body {
      background: var(--bg-gradient);
      color: var(--text-color);
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .theme-toggle {
      position: fixed;
      top: 20px;
      right: 20px;
      background: var(--container-bg);
      border: 1px solid rgba(255,255,255,0.2);
      color: var(--text-color);
      border-radius: 50%;
      width: 50px;
      height: 50px;
      font-size: 20px;
      cursor: pointer;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      z-index: 1000;
    }

    .theme-toggle:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .redirect-container {
      text-align: center;
      background: var(--container-bg);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.3);
      max-width: 500px;
      margin: 20px;
    }

    .redirect-container h1 {
      margin-bottom: 20px;
      color: var(--text-color);
    }

    .redirect-container p {
      margin-bottom: 30px;
      color: var(--text-color);
      opacity: 0.8;
    }

    .btn {
      display: inline-block;
      padding: 12px 24px;
      background: var(--bg-gradient);
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
  </style>
</head>
<body>
  <button class="theme-toggle" id="themeToggle" title="Toggle Dark/Light Mode">🌓</button>
  
  <div class="redirect-container">
    <h1>🎯 Sign Up Page</h1>
    <p>The signup functionality has been moved to the login page for better user experience. You can now sign up and login from the same page!</p>
    <a href="login.php" class="btn">Go to Login/Signup</a>
  </div>

  <script>
    // Theme toggle functionality
    const themeToggle = document.getElementById('themeToggle');
    const html = document.documentElement;
    
    // Load saved theme
    const savedTheme = localStorage.getItem('theme') || 'light';
    html.setAttribute('data-theme', savedTheme);
    
    themeToggle.addEventListener('click', () => {
      const currentTheme = html.getAttribute('data-theme');
      const newTheme = currentTheme === 'light' ? 'dark' : 'light';
      
      html.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme', newTheme);
      
      // Update button text
      themeToggle.textContent = newTheme === 'light' ? '🌓' : '☀️';
    });
    
    // Update button text on load
    themeToggle.textContent = savedTheme === 'light' ? '🌓' : '☀️';
  </script>
</body>
</html>
