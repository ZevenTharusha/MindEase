<?php require_once __DIR__.'/php/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Grounding 5-4-3-2-1 — Mind Ease</title>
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
    
    .grounding-container {
      min-height: 300px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      margin: 30px 0;
    }
    
    .timer-display {
      font-size: 4rem;
      font-weight: 700;
      color: white;
      margin: 20px 0;
      font-family: 'Courier New', monospace;
    }
    
    .current-step {
      font-size: 2rem;
      font-weight: 600;
      color: white;
      margin: 20px 0;
      min-height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      padding: 20px;
      border: 2px solid rgba(102, 126, 234, 0.3);
      animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.4); }
      70% { box-shadow: 0 0 0 20px rgba(102, 126, 234, 0); }
      100% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0); }
    }
    
    .progress-bar {
      width: 100%;
      height: 8px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 4px;
      margin: 20px 0;
      overflow: hidden;
    }
    
    .progress-fill {
      height: 100%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      width: 0%;
      transition: width 0.3s ease;
      border-radius: 4px;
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
    [data-theme="dark"] .current-step,
    [data-theme="dark"] .timer-display,
    [data-theme="dark"] .instruction-text {
      color: white;
    }
    
    /* Light mode styles */
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-title,
    [data-theme="light"] .current-step,
    [data-theme="light"] .timer-display {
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
      <h1 class="exercise-title">Grounding 5-4-3-2-1</h1>
      
      <p class="instruction-text">Use your senses to return to the present moment</p>
      
      <div class="grounding-container">
        <div class="timer-display" id="timer">5:00</div>
        <div class="current-step" id="currentStep">Ready to begin your grounding exercise</div>
        <div class="progress-bar">
          <div class="progress-fill" id="progressFill"></div>
        </div>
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
    let currentStepIndex = 0;
    let stepTimer = null;
    let countdownTimer = null;
    
    const steps = [
      { text: "Find 5 things you can SEE around you", duration: 60 },
      { text: "Notice 4 things you can FEEL or TOUCH", duration: 60 },
      { text: "Listen for 3 things you can HEAR", duration: 60 },
      { text: "Identify 2 things you can SMELL", duration: 60 },
      { text: "Think of 1 thing you can TASTE", duration: 60 }
    ];
    
    const timerDisplay = document.getElementById('timer');
    const currentStepElement = document.getElementById('currentStep');
    const progressFill = document.getElementById('progressFill');
    const startBtn = document.getElementById('start');
    const stopBtn = document.getElementById('stop');
    const restartBtn = document.getElementById('restart');
    
    function updateTimer(seconds) {
      const mins = Math.floor(seconds / 60);
      const secs = seconds % 60;
      timerDisplay.textContent = `${mins}:${secs.toString().padStart(2, '0')}`;
    }
    
    function updateProgress() {
      const totalSteps = steps.length;
      const progress = ((currentStepIndex) / totalSteps) * 100;
      progressFill.style.width = `${progress}%`;
    }
    
    async function runStep(stepIndex) {
      if (!running || stepIndex >= steps.length) return;
      
      const step = steps[stepIndex];
      currentStepElement.textContent = step.text;
      updateProgress();
      
      let timeLeft = step.duration;
      updateTimer(timeLeft);
      
      return new Promise((resolve) => {
        countdownTimer = setInterval(() => {
          if (!running) {
            clearInterval(countdownTimer);
            resolve();
            return;
          }
          
          timeLeft--;
          updateTimer(timeLeft);
          
          if (timeLeft <= 0) {
            clearInterval(countdownTimer);
            resolve();
          }
        }, 1000);
      });
    }
    
    startBtn.onclick = async () => {
      if (running) return;
      running = true;
      currentStepIndex = 0;
      
      startBtn.style.display = 'none';
      stopBtn.style.display = 'inline-block';
      restartBtn.style.display = 'inline-block';
      
      for (let i = 0; i < steps.length && running; i++) {
        currentStepIndex = i;
        await runStep(i);
        
        if (running && i < steps.length - 1) {
          // Brief pause between steps
          currentStepElement.textContent = "Moving to next step...";
          await new Promise(resolve => setTimeout(resolve, 2000));
        }
      }
      
      if (running) {
        currentStepElement.textContent = "Grounding exercise complete! Well done.";
        timerDisplay.textContent = "0:00";
        progressFill.style.width = "100%";
      }
      
      running = false;
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    stopBtn.onclick = () => {
      running = false;
      if (countdownTimer) clearInterval(countdownTimer);
      
      currentStepElement.textContent = "Exercise paused";
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    restartBtn.onclick = () => {
      running = false;
      if (countdownTimer) clearInterval(countdownTimer);
      
      currentStepIndex = 0;
      currentStepElement.textContent = "Ready to begin your grounding exercise";
      timerDisplay.textContent = "5:00";
      progressFill.style.width = "0%";
      
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    // Initialize display
    stopBtn.style.display = 'none';
  </script>
</body>
</html>


