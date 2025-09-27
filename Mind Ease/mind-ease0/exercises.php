<?php
require_once __DIR__.'/php/config.php';
if (session_status()===PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['uid'])) header('Location:/login.php');
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Exercises — Mind Ease</title>
  <link rel="stylesheet" href="<?= $cssHref ?>">
  <script src="assets/js/theme.js"></script>
  <script>
    // Inherit theme from localStorage
    (function(){
      try {
        const savedTheme = localStorage.getItem('mind-ease-theme') || localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
      } catch(e) {
        document.documentElement.setAttribute('data-theme', 'light');
      }
    })();
  </script>
  <style>
    body {
      /* Use unified backgrounds from assets/css/styles.css (body.exercises) */
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }
    
    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 30px;
      padding: 20px;
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .back-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      color: white;
      padding: 12px 24px;
      border-radius: 30px;
      text-decoration: none;
      transition: all 0.3s ease;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
      font-size: 16px;
    }
    
    /* Light mode button visibility fix */
    [data-theme="light"] .back-btn {
      background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
      color: white;
      box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);
    }
    
    [data-theme="light"] .back-btn:hover {
      background: linear-gradient(135deg, #4338ca 0%, #5b21b6 100%);
      box-shadow: 0 8px 25px rgba(79, 70, 229, 0.5);
    }
    
    .back-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
    
    .exercise-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      padding: 20px;
    }
    
    .exercise-card {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 20px;
      padding: 25px;
      transition: all 0.3s ease;
      color: white;
    }
    
    .exercise-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.2);
      background: rgba(255,255,255,0.1);
    }
    
    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
      body {
        padding: 10px;
      }
      
      .topbar {
        padding: 15px;
        margin-bottom: 20px;
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
      
      .back-btn {
        padding: 15px 25px;
        font-size: 16px;
        width: 100%;
        justify-content: center;
      }
      
      .exercise-grid {
        grid-template-columns: 1fr;
        gap: 15px;
        padding: 10px;
      }
      
      .exercise-card {
        padding: 20px;
        margin-bottom: 10px;
      }
      
      .exercise-card h2 {
        font-size: 20px;
        margin-bottom: 15px;
      }
      
      .exercise-card p {
        font-size: 16px;
        line-height: 1.6;
      }
      
      .btn.primary {
        padding: 15px 25px;
        font-size: 16px;
        width: 100%;
        margin-top: 15px;
      }
    }
    
    /* Small mobile devices */
    @media (max-width: 480px) {
      body {
        padding: 5px;
      }
      
      .topbar {
        padding: 12px;
        margin-bottom: 15px;
      }
      
      .back-btn {
        padding: 12px 20px;
        font-size: 14px;
      }
      
      .exercise-grid {
        padding: 5px;
        gap: 10px;
      }
      
      .exercise-card {
        padding: 15px;
      }
    }

    .exercise-card h2 {
      margin-top: 0;
      margin-bottom: 15px;
      font-size: 22px;
      font-weight: 600;
      color: white;
    }
    
    .exercise-card p {
      margin-bottom: 20px;
      opacity: 0.9;
      line-height: 1.5;
    }
    
    .exercise-card .btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      color: white;
      padding: 12px 24px;
      border-radius: 25px;
      font-weight: 600;
      transition: all 0.3s ease;
      cursor: pointer;
      font-size: 16px;
    }
    
    .exercise-card .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }
    
    /* Dark mode support handled globally in styles.css */
    
    [data-theme="dark"] .topbar {
      background: rgba(15, 23, 42, 0.8);
      border: 1px solid rgba(71, 85, 105, 0.3);
    }
    
    [data-theme="dark"] .exercise-card {
      background: rgba(15, 23, 42, 0.4);
      border-color: rgba(71, 85, 105, 0.3);
    }
    
    [data-theme="dark"] .exercise-card:hover {
      background: rgba(15, 23, 42, 0.6);
      border-color: rgba(71, 85, 105, 0.4);
    }
    
    /* Light mode backgrounds handled globally in styles.css */
    
    [data-theme="light"] .topbar {
      background: rgba(255, 255, 255, 0.9);
      border: 1px solid rgba(0, 0, 0, 0.1);
      color: #1f2937;
    }
    
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #1a1a1a;
    }
    
    [data-theme="light"] .exercise-card h2 {
      color: #1a1a1a;
      font-weight: 700;
    }
    
    [data-theme="light"] .exercise-card:hover {
      background: rgba(255, 255, 255, 0.25);
      border-color: rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-card p {
      color: #1a1a1a;
      font-weight: 600;
      opacity: 0.9;
    }
  </style>
</head>
<body class="exercises">
  <header class="topbar">
    <a class="btn primary back-btn" href="chat.php">Back to chat</a>
    <div class="spacer"></div>
      <button id="modeToggle" class="btn ghost">🌙</button>
  </header>

  <main class="grid exercise-grid">
    <section class="card exercise-card">
      <h2>Breathing Circle (4-7-8)</h2>
      <p class="muted">A calming breath cycle to slow your nervous system.</p>
      <button class="btn primary" onclick="location.href='exercise_breathing.php'">Start</button>
    </section>

    <section class="card exercise-card">
      <h2>Grounding 5-4-3-2-1</h2>
      <p class="muted">Use your senses to return to the present.</p>
      <button class="btn primary" onclick="location.href='exercise_grounding.php'">Start</button>
    </section>

    <section class="card exercise-card">
      <h2>Positive Mind</h2>
      <p class="muted">Inspiring prompts to broaden your perspective.</p>
      <button class="btn primary" onclick="location.href='exercise_positive.php'">Start</button>
    </section>

    <section class="card exercise-card">
      <h2>Box Breathing</h2>
      <p class="muted">Steady 4-4-4-4 breathing for clarity.</p>
      <button class="btn primary" onclick="location.href='exercise_box.php'">Start</button>
    </section>

    <section class="card exercise-card">
      <h2>Body Scan</h2>
      <p class="muted">Gently notice each body part and release tension.</p>
      <button class="btn primary" onclick="location.href='exercise_bodyscan.php'">Start</button>
    </section>

    <section class="card exercise-card">
      <h2>Muscle Relaxation</h2>
      <p class="muted">Tense and release groups to ease the body.</p>
      <button class="btn primary" onclick="location.href='exercise_pmr.php'">Start</button>
    </section>

    <section class="card exercise-card">
      <h2>Calm Visualization</h2>
      <p class="muted">Imagine a peaceful place and breathe.</p>
      <button class="btn primary" onclick="location.href='exercise_visual.php'">Start</button>
    </section>

    
    <section class="card exercise-card">
      <h2>Affirmations</h2>
      <p class="muted">Short phrases to anchor calm.</p>
      <button class="btn primary" onclick="location.href='exercise_affirm.php'">Start</button>
    </section>
    
    <section class="card exercise-card">
      <h2>Mindful Minute</h2>
      <p class="muted">One minute of focused breathing.</p>
      <button class="btn primary" onclick="location.href='exercise_minute.php'">Start</button>
    </section>

    
  </main>

  <script src="assets/js/exercises.js"></script>
  <script>
    // Force update theme button for exercises page
    function updateExercisesThemeButton() {
        const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
        const modeToggle = document.getElementById('modeToggle');
        if (modeToggle) {
            const newIcon = currentTheme === 'dark' ? '☀️' : '🌙';
            modeToggle.innerHTML = newIcon;
            modeToggle.title = currentTheme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
        }
    }
    
    // Update on page load and theme changes
    setTimeout(updateExercisesThemeButton, 50);
    setTimeout(updateExercisesThemeButton, 200);
    setTimeout(updateExercisesThemeButton, 500);
    window.addEventListener('themeChanged', updateExercisesThemeButton);
  </script>
</body>
</html>
