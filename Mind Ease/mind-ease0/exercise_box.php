<?php require_once __DIR__.'/php/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Box Breathing — Mind Ease</title>
  <link rel="stylesheet" href="<?= $cssHref ?>">
  <script src="assets/js/theme.js"></script>
  <script src="assets/js/notification-system.js"></script>
  <style>
    .exercise-container {
      max-width: 700px;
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
      margin-bottom: 30px;
      color: white;
      text-align: center;
    }
    
    .box-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      margin: 30px 0;
    }
    
    .breathing-box {
      width: 200px;
      height: 200px;
      border: 4px solid rgba(102, 126, 234, 0.6);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 20px 0;
      transition: all 1s ease;
      background: rgba(102, 126, 234, 0.1);
      position: relative;
    }
    
    .breathing-box.inhale {
      transform: scale(1.2);
      border-color: #4facfe;
      background: rgba(79, 172, 254, 0.2);
      box-shadow: 0 0 30px rgba(79, 172, 254, 0.4);
    }
    
    .breathing-box.hold {
      transform: scale(1.2);
      border-color: #43e97b;
      background: rgba(67, 233, 123, 0.2);
      box-shadow: 0 0 30px rgba(67, 233, 123, 0.4);
    }
    
    .breathing-box.exhale {
      transform: scale(0.8);
      border-color: #fa709a;
      background: rgba(250, 112, 154, 0.2);
      box-shadow: 0 0 30px rgba(250, 112, 154, 0.4);
    }
    
    .phase-text {
      font-size: 2rem;
      font-weight: 600;
      color: white;
      margin: 20px 0;
      min-height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .timer-display {
      font-size: 3rem;
      font-weight: 700;
      color: white;
      font-family: 'Courier New', monospace;
      position: absolute;
    }
    
    .cycle-counter {
      font-size: 1.5rem;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.8);
      margin: 20px 0;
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
    
    .restart-btn {
      background: linear-gradient(135deg, #feca57 0%, #ff9ff3 100%);
      color: white;
    }
    
    .restart-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(254, 202, 87, 0.4);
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
    
    .instruction-text {
      font-size: 1.2rem;
      color: rgba(255, 255, 255, 0.8);
      margin-bottom: 20px;
      line-height: 1.6;
    }
    
    /* Dark mode styles */
    [data-theme="dark"] .exercise-card {
      background: rgba(15, 23, 42, 0.6);
      border: 1px solid rgba(71, 85, 105, 0.3);
    }
    
    [data-theme="dark"] .exercise-title,
    [data-theme="dark"] .phase-text,
    [data-theme="dark"] .timer-display,
    [data-theme="dark"] .cycle-counter,
    [data-theme="dark"] .instruction-text {
      color: white;
    }
    
    /* Light mode styles */
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-title,
    [data-theme="light"] .phase-text,
    [data-theme="light"] .timer-display,
    [data-theme="light"] .cycle-counter {
      color: #1a1a1a;
      text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
    }
    
    [data-theme="light"] .instruction-text {
      color: #2d2d2d;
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
      <h1 class="exercise-title">Box Breathing</h1>
      
      <p class="instruction-text">4 seconds in, 4 seconds hold, 4 seconds out, 4 seconds hold</p>
      
      <div class="box-container">
        <div class="breathing-box" id="breathingBox">
          <div class="timer-display" id="timer">4</div>
        </div>
        
        <div class="phase-text" id="phaseText">Ready to begin</div>
        <div class="cycle-counter" id="cycleCounter">Cycle 1 of 4</div>
      </div>
      
      <div class="control-buttons">
        <button class="control-btn start-btn" id="start">Start</button>
        <button class="control-btn stop-btn" id="stop">Stop</button>
        <button class="control-btn restart-btn" id="restart">Restart</button>
      </div>
    </div>
  </main>
  
  <script>
    let running = false;
    let currentCycle = 0;
    let totalCycles = 4;
    let timerInterval = null;
    
    const breathingBox = document.getElementById('breathingBox');
    const phaseText = document.getElementById('phaseText');
    const timerDisplay = document.getElementById('timer');
    const cycleCounter = document.getElementById('cycleCounter');
    const startBtn = document.getElementById('start');
    const stopBtn = document.getElementById('stop');
    const restartBtn = document.getElementById('restart');
    
    function updateTimer(seconds) {
      timerDisplay.textContent = Math.ceil(seconds);
    }
    
    function updateCycleCounter() {
      cycleCounter.textContent = `Cycle ${currentCycle + 1} of ${totalCycles}`;
    }
    
    function startTimer(duration, callback) {
      let timeLeft = duration;
      updateTimer(timeLeft);
      
      timerInterval = setInterval(() => {
        timeLeft -= 0.1;
        updateTimer(timeLeft);
        
        if (timeLeft <= 0) {
          clearInterval(timerInterval);
          callback();
        }
      }, 100);
    }
    
    async function runBoxBreathingCycle() {
      const phases = [
        { name: 'Inhale deeply...', class: 'inhale', duration: 4 },
        { name: 'Hold your breath...', class: 'hold', duration: 4 },
        { name: 'Exhale slowly...', class: 'exhale', duration: 4 },
        { name: 'Hold empty...', class: 'hold', duration: 4 }
      ];
      
      for (const phase of phases) {
        if (!running) break;
        
        phaseText.textContent = phase.name;
        breathingBox.className = `breathing-box ${phase.class}`;
        
        await new Promise(resolve => {
          startTimer(phase.duration, resolve);
        });
      }
    }
    
    startBtn.onclick = async () => {
      if (running) return;
      running = true;
      currentCycle = 0;
      
      startBtn.style.display = 'none';
      stopBtn.style.display = 'inline-block';
      restartBtn.style.display = 'inline-block';
      
      while (running && currentCycle < totalCycles) {
        updateCycleCounter();
        await runBoxBreathingCycle();
        
        if (running) {
          currentCycle++;
          if (currentCycle < totalCycles) {
            phaseText.textContent = 'Preparing for next cycle...';
            await new Promise(resolve => setTimeout(resolve, 1000));
          }
        }
      }
      
      if (running) {
        phaseText.textContent = 'Box breathing complete! Well done.';
        timerDisplay.textContent = '✓';
        breathingBox.className = 'breathing-box';
        cycleCounter.textContent = 'Complete!';
      }
      
      running = false;
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    stopBtn.onclick = () => {
      running = false;
      if (timerInterval) clearInterval(timerInterval);
      
      phaseText.textContent = 'Exercise paused';
      breathingBox.className = 'breathing-box';
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    restartBtn.onclick = () => {
      running = false;
      if (timerInterval) clearInterval(timerInterval);
      
      currentCycle = 0;
      phaseText.textContent = 'Ready to begin';
      timerDisplay.textContent = '4';
      breathingBox.className = 'breathing-box';
      updateCycleCounter();
      
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    // Initialize display
    stopBtn.style.display = 'none';
    updateCycleCounter();
  </script>
</body>
</html>


