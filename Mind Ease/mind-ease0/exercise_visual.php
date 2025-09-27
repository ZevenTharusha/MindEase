<?php require_once __DIR__.'/php/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Calm Visualization — Mind Ease</title>
  <link rel="stylesheet" href="<?= $cssHref ?>">
  <script src="assets/js/theme.js"></script>
  <script src="assets/js/notification-system.js"></script>
  <style>
    .exercise-container {
      max-width: 900px;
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
    
    .visualization-container {
      min-height: 400px;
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
    
    .visualization-text {
      font-size: 1.8rem;
      font-weight: 500;
      color: white;
      margin: 20px 0;
      min-height: 150px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      padding: 30px;
      border: 2px solid rgba(102, 126, 234, 0.2);
      text-align: center;
      line-height: 1.6;
      max-width: 800px;
    }
    
    .progress-bar {
      width: 100%;
      height: 8px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 4px;
      margin: 25px 0;
      overflow: hidden;
    }
    
    .progress-fill {
      height: 100%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      width: 0%;
      transition: width 0.5s ease;
      border-radius: 4px;
    }
    
    .step-counter {
      font-size: 1.4rem;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.8);
      margin: 15px 0;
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
    [data-theme="dark"] .visualization-text,
    [data-theme="dark"] .timer-display,
    [data-theme="dark"] .step-counter,
    [data-theme="dark"] .instruction-text {
      color: white;
    }
    
    /* Light mode styles */
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-title,
    [data-theme="light"] .visualization-text,
    [data-theme="light"] .timer-display,
    [data-theme="light"] .step-counter {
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
      <h1 class="exercise-title">Calm Visualization</h1>
      
      <p class="instruction-text">Let your mind journey to peaceful places</p>
      
      <div class="visualization-container">
        <div class="timer-display" id="timer">10:00</div>
        <div class="visualization-text" id="visualizationText">Ready to begin your peaceful visualization journey</div>
        <div class="step-counter" id="stepCounter">Step 1 of 8</div>
        <div class="progress-bar">
          <div class="progress-fill" id="progressFill"></div>
        </div>
      </div>
      
      <div class="control-buttons">
        <button class="control-btn start-btn" id="start">Start Journey</button>
        <button class="control-btn stop-btn" id="stop">Stop</button>
        <button class="control-btn restart-btn" id="restart">Restart</button>
      </div>
    </div>
  </main>
  
  <script>
    let running = false;
    let currentStepIndex = 0;
    let countdownTimer = null;
    
    const visualizationSteps = [
      { 
        text: "Close your eyes and take three deep, slow breaths. Feel your body settling into a comfortable position.", 
        duration: 60 
      },
      { 
        text: "Imagine yourself walking along a peaceful beach. Feel the warm sand beneath your feet and hear the gentle waves.", 
        duration: 90 
      },
      { 
        text: "The ocean breeze touches your skin softly. Notice the rhythmic sound of waves washing onto the shore.", 
        duration: 90 
      },
      { 
        text: "Look up at the clear blue sky. Watch as fluffy white clouds drift slowly overhead, casting gentle shadows.", 
        duration: 75 
      },
      { 
        text: "Find a comfortable spot to sit. Feel the warmth of the sun on your face and shoulders, completely relaxing you.", 
        duration: 75 
      },
      { 
        text: "Listen to the sounds around you: seabirds calling, waves lapping, and the whisper of wind through palm trees.", 
        duration: 75 
      },
      { 
        text: "Take in the fresh, clean ocean air. With each breath, feel more peaceful and centered than before.", 
        duration: 75 
      },
      { 
        text: "When you're ready, slowly bring your awareness back to the present moment. Wiggle your fingers and toes.", 
        duration: 60 
      }
    ];
    
    const timerDisplay = document.getElementById('timer');
    const visualizationTextElement = document.getElementById('visualizationText');
    const stepCounterElement = document.getElementById('stepCounter');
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
      const totalSteps = visualizationSteps.length;
      const progress = ((currentStepIndex) / totalSteps) * 100;
      progressFill.style.width = `${progress}%`;
    }
    
    function updateStepCounter() {
      stepCounterElement.textContent = `Step ${currentStepIndex + 1} of ${visualizationSteps.length}`;
    }
    
    async function runVisualizationStep(stepIndex) {
      if (!running || stepIndex >= visualizationSteps.length) return;
      
      const step = visualizationSteps[stepIndex];
      visualizationTextElement.textContent = step.text;
      updateProgress();
      updateStepCounter();
      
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
      
      for (let i = 0; i < visualizationSteps.length && running; i++) {
        currentStepIndex = i;
        await runVisualizationStep(i);
        
        if (running && i < visualizationSteps.length - 1) {
          visualizationTextElement.textContent = "Moving to the next part of your journey...";
          await new Promise(resolve => setTimeout(resolve, 3000));
        }
      }
      
      if (running) {
        visualizationTextElement.textContent = "Your peaceful visualization journey is complete. Take a moment to appreciate this sense of calm.";
        timerDisplay.textContent = "0:00";
        progressFill.style.width = "100%";
        stepCounterElement.textContent = "Journey Complete!";
      }
      
      running = false;
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    stopBtn.onclick = () => {
      running = false;
      if (countdownTimer) clearInterval(countdownTimer);
      
      visualizationTextElement.textContent = "Visualization paused. Take a moment to return to the present.";
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    restartBtn.onclick = () => {
      running = false;
      if (countdownTimer) clearInterval(countdownTimer);
      
      currentStepIndex = 0;
      visualizationTextElement.textContent = "Ready to begin your peaceful visualization journey";
      timerDisplay.textContent = "10:00";
      progressFill.style.width = "0%";
      updateStepCounter();
      
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    // Initialize display
    stopBtn.style.display = 'none';
    updateStepCounter();
  </script>
</body>
</html>


