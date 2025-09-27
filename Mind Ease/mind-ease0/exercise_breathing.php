<?php require_once __DIR__.'/php/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Breathing Circle (4-7-8) — Mind Ease</title>
  <link rel="stylesheet" href="<?= $cssHref ?>">
  <script src="assets/js/theme.js"></script>
  <script src="assets/js/notification-system.js"></script>
  <style>
    .exercise-container {
      max-width: 600px;
      margin: 0 auto;
      padding: 20px;
      text-align: center;
    }
    
    .exercise-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 25px;
      padding: 40px;
      margin: 20px 0;
    }
    
    .exercise-title {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 20px;
      color: white;
      text-align: center;
    }
    
    .breathing-circle {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      margin: 30px auto;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }
    
    .breathing-circle.inhale {
      transform: scale(1.3);
      background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    
    .breathing-circle.hold {
      transform: scale(1.3);
      background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    
    .breathing-circle.exhale {
      transform: scale(0.8);
      background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }
    
    .phase-text {
      font-size: 1.8rem;
      font-weight: 600;
      color: white;
      margin: 20px 0;
      min-height: 40px;
    }
    
    .timer-display {
      font-size: 3rem;
      font-weight: 700;
      color: white;
      margin: 20px 0;
      font-family: 'Courier New', monospace;
    }
    
    .control-buttons {
      display: flex;
      gap: 15px;
      justify-content: center;
      margin-top: 30px;
    }
    
    .control-btn {
      padding: 15px 30px;
      font-size: 1.1rem;
      font-weight: 600;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      transition: all 0.3s ease;
      min-width: 120px;
    }
    
    .start-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }
    
    .start-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
    
    .stop-btn {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
      color: white;
    }
    
    .stop-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
    }
    
    .back-btn {
      background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 25px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .back-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
    }
    
    /* Dark mode styles */
    [data-theme="dark"] .exercise-card {
      background: rgba(15, 23, 42, 0.6);
      border: 1px solid rgba(71, 85, 105, 0.3);
    }
    
    [data-theme="dark"] .exercise-title,
    [data-theme="dark"] .phase-text,
    [data-theme="dark"] .timer-display {
      color: white;
    }
    
    /* Light mode styles */
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-title,
    [data-theme="light"] .phase-text,
    [data-theme="light"] .timer-display {
      color: #1a1a1a;
      text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
    }
  </style>
</head>
<body class="exercises">
  <header class="topbar">
    <a class="back-btn" href="exercises.php">Back to exercises</a>
    <div class="spacer"></div>
    <button id="modeToggle" class="btn ghost">🌓</button>
  </header>
  
  <main class="exercise-container">
    <div class="exercise-card">
      <h1 class="exercise-title">Breathing Circle (4-7-8)</h1>
      
      <div class="breathing-circle" id="circle">
        <div class="timer-display" id="timer">4</div>
      </div>
      
      <div class="phase-text" id="phase">Ready to begin</div>
      
      <div class="control-buttons">
        <button class="control-btn start-btn" id="start">Start</button>
        <button class="control-btn stop-btn" id="stop">Stop</button>
      </div>
    </div>
  </main>
  <script>
    let running = false;
    let currentTimer = 0;
    let timerInterval = null;
    const circle = document.getElementById('circle');
    const phase = document.getElementById('phase');
    const timerDisplay = document.getElementById('timer');
    
    function updateTimer(seconds, totalSeconds) {
      timerDisplay.textContent = Math.ceil(seconds);
    }
    
    function startTimer(duration, callback) {
      let timeLeft = duration;
      updateTimer(timeLeft, duration);
      
      timerInterval = setInterval(() => {
        timeLeft -= 0.1;
        updateTimer(timeLeft, duration);
        
        if (timeLeft <= 0) {
          clearInterval(timerInterval);
          callback();
        }
      }, 100);
    }
    
    document.getElementById('start').onclick = async () => {
      if (running) return;
      running = true;
      
      while (running) {
        // Inhale phase (4 seconds)
        phase.textContent = 'Inhale slowly...';
        circle.className = 'breathing-circle inhale';
        await new Promise(resolve => {
          startTimer(4, resolve);
        });
        if (!running) break;
        
        // Hold phase (7 seconds)
        phase.textContent = 'Hold your breath...';
        circle.className = 'breathing-circle hold';
        await new Promise(resolve => {
          startTimer(7, resolve);
        });
        if (!running) break;
        
        // Exhale phase (8 seconds)
        phase.textContent = 'Exhale completely...';
        circle.className = 'breathing-circle exhale';
        await new Promise(resolve => {
          startTimer(8, resolve);
        });
        if (!running) break;
      }
    };
    
    document.getElementById('stop').onclick = () => {
      running = false;
      if (timerInterval) {
        clearInterval(timerInterval);
      }
      phase.textContent = 'Ready to begin';
      circle.className = 'breathing-circle';
      timerDisplay.textContent = '4';
    };
  </script>
</body>
</html>


