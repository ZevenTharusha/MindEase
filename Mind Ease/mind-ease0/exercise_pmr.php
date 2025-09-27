<?php require_once __DIR__.'/php/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Muscle Relaxation — Mind Ease</title>
  <link rel="stylesheet" href="<?= $cssHref ?>">
  <script src="assets/js/theme.js"></script>
  <script src="assets/js/notification-system.js"></script>
  <style>
    .exercise-container {
      max-width: 800px;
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
    
    .pmr-container {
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
    
    .current-muscle-group {
      font-size: 2.2rem;
      font-weight: 600;
      color: white;
      margin: 20px 0;
      min-height: 100px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 25px;
      border: 2px solid rgba(102, 126, 234, 0.3);
      text-align: center;
      line-height: 1.4;
    }
    
    .phase-indicator {
      font-size: 1.8rem;
      font-weight: 600;
      margin: 15px 0;
      padding: 10px 20px;
      border-radius: 15px;
      min-width: 200px;
    }
    
    .phase-tense {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
      color: white;
      animation: pulse-tense 1s infinite;
    }
    
    .phase-relax {
      background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
      color: white;
      animation: pulse-relax 2s infinite;
    }
    
    @keyframes pulse-tense {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }
    
    @keyframes pulse-relax {
      0% { transform: scale(1); }
      50% { transform: scale(1.02); }
      100% { transform: scale(1); }
    }
    
    .progress-bar {
      width: 100%;
      height: 10px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 5px;
      margin: 25px 0;
      overflow: hidden;
    }
    
    .progress-fill {
      height: 100%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      width: 0%;
      transition: width 0.5s ease;
      border-radius: 5px;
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
    [data-theme="dark"] .current-muscle-group,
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
    [data-theme="light"] .current-muscle-group,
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
      <h1 class="exercise-title">Progressive Muscle Relaxation</h1>
      
      <p class="instruction-text">Tense and relax each muscle group for deep relaxation</p>
      
      <div class="pmr-container">
        <div class="timer-display" id="timer">20:00</div>
        <div class="current-muscle-group" id="currentMuscleGroup">Ready to begin muscle relaxation</div>
        <div class="phase-indicator" id="phaseIndicator" style="display: none;">TENSE</div>
        <div class="step-counter" id="stepCounter">Step 1 of 10</div>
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
    let countdownTimer = null;
    
    const muscleGroups = [
      { name: 'Hands and Fists', instruction: 'Make tight fists with both hands', duration: { tense: 5, relax: 10 } },
      { name: 'Forearms', instruction: 'Tense your forearms and wrists', duration: { tense: 5, relax: 10 } },
      { name: 'Upper Arms', instruction: 'Flex your biceps and upper arms', duration: { tense: 5, relax: 10 } },
      { name: 'Shoulders', instruction: 'Raise your shoulders toward your ears', duration: { tense: 5, relax: 10 } },
      { name: 'Face and Jaw', instruction: 'Scrunch your face and clench your jaw', duration: { tense: 5, relax: 10 } },
      { name: 'Chest', instruction: 'Tense your chest muscles', duration: { tense: 5, relax: 10 } },
      { name: 'Stomach', instruction: 'Tighten your abdominal muscles', duration: { tense: 5, relax: 10 } },
      { name: 'Upper Legs', instruction: 'Tense your thigh muscles', duration: { tense: 5, relax: 10 } },
      { name: 'Lower Legs', instruction: 'Flex your calf muscles', duration: { tense: 5, relax: 10 } },
      { name: 'Feet', instruction: 'Curl your toes and tense your feet', duration: { tense: 5, relax: 10 } }
    ];
    
    const timerDisplay = document.getElementById('timer');
    const currentMuscleGroupElement = document.getElementById('currentMuscleGroup');
    const phaseIndicatorElement = document.getElementById('phaseIndicator');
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
      const totalSteps = muscleGroups.length;
      const progress = ((currentStepIndex) / totalSteps) * 100;
      progressFill.style.width = `${progress}%`;
    }
    
    function updateStepCounter() {
      stepCounterElement.textContent = `Step ${currentStepIndex + 1} of ${muscleGroups.length}`;
    }
    
    function updateTimer(seconds) {
      const mins = Math.floor(seconds / 60);
      const secs = seconds % 60;
      timerDisplay.textContent = `${mins}:${secs.toString().padStart(2, '0')}`;
    }
    
    async function runPMRStep(stepIndex) {
      if (!running || stepIndex >= muscleGroups.length) return;
      
      const muscleGroup = muscleGroups[stepIndex];
      currentMuscleGroupElement.textContent = muscleGroup.instruction;
      updateProgress();
      updateStepCounter();
      
      // Tense phase
      phaseIndicatorElement.textContent = 'TENSE';
      phaseIndicatorElement.className = 'phase-indicator phase-tense';
      phaseIndicatorElement.style.display = 'block';
      
      let timeLeft = muscleGroup.duration.tense;
      updateTimer(timeLeft);
      
      await new Promise((resolve) => {
        const tenseTicker = setInterval(() => {
          if (!running) {
            clearInterval(tenseTicker);
            resolve();
            return;
          }
          
          timeLeft--;
          updateTimer(timeLeft);
          
          if (timeLeft <= 0) {
            clearInterval(tenseTicker);
            resolve();
          }
        }, 1000);
      });
      
      if (!running) return;
      
      // Relax phase
      phaseIndicatorElement.textContent = 'RELAX';
      phaseIndicatorElement.className = 'phase-indicator phase-relax';
      currentMuscleGroupElement.textContent = `Now relax your ${muscleGroup.name.toLowerCase()}. Feel the tension release.`;
      
      timeLeft = muscleGroup.duration.relax;
      updateTimer(timeLeft);
      
      await new Promise((resolve) => {
        const relaxTicker = setInterval(() => {
          if (!running) {
            clearInterval(relaxTicker);
            resolve();
            return;
          }
          
          timeLeft--;
          updateTimer(timeLeft);
          
          if (timeLeft <= 0) {
            clearInterval(relaxTicker);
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
      
      for (let i = 0; i < muscleGroups.length && running; i++) {
        currentStepIndex = i;
        await runPMRStep(i);
        
        if (running && i < muscleGroups.length - 1) {
          phaseIndicatorElement.style.display = 'none';
          currentMuscleGroupElement.textContent = "Moving to next muscle group...";
          await new Promise(resolve => setTimeout(resolve, 2000));
        }
      }
      
      if (running) {
        phaseIndicatorElement.style.display = 'none';
        currentMuscleGroupElement.textContent = "Progressive muscle relaxation complete! Your body is fully relaxed.";
        timerDisplay.textContent = "0:00";
        progressFill.style.width = "100%";
        stepCounterElement.textContent = "Complete!";
      }
      
      running = false;
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    stopBtn.onclick = () => {
      running = false;
      if (countdownTimer) clearInterval(countdownTimer);
      
      phaseIndicatorElement.style.display = 'none';
      currentMuscleGroupElement.textContent = "Muscle relaxation paused";
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    restartBtn.onclick = () => {
      running = false;
      if (countdownTimer) clearInterval(countdownTimer);
      
      currentStepIndex = 0;
      phaseIndicatorElement.style.display = 'none';
      currentMuscleGroupElement.textContent = "Ready to begin muscle relaxation";
      timerDisplay.textContent = "20:00";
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


