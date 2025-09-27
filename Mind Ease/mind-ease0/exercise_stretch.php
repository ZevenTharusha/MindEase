<?php require_once __DIR__.'/php/config.php'; 
  header('Location: exercises.php', true, 302);
  exit;
?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Quick Stretch — Mind Ease</title>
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
    
    .stretch-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin: 30px 0;
      min-height: 400px;
      justify-content: center;
    }
    
    .instruction-text {
      font-size: 1.2rem;
      color: rgba(255, 255, 255, 0.8);
      margin-bottom: 30px;
      line-height: 1.6;
      text-align: center;
    }
    
    .timer-display {
      font-size: 4rem;
      font-weight: 700;
      color: white;
      margin: 20px 0;
      font-family: 'Courier New', monospace;
    }
    
    .stretch-display {
      min-height: 200px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 25px;
      padding: 40px;
      margin: 30px 0;
      border: 2px solid rgba(102, 126, 234, 0.2);
      max-width: 800px;
      width: 100%;
    }
    
    .stretch-instruction {
      font-size: 1.8rem;
      font-weight: 600;
      color: white;
      text-align: center;
      line-height: 1.4;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.6s ease;
    }
    
    .stretch-instruction.show {
      opacity: 1;
      transform: translateY(0);
    }
    
    .progress-bar {
      width: 100%;
      height: 8px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 4px;
      margin: 25px 0;
      overflow: hidden;
      max-width: 600px;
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
      flex-wrap: wrap;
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
    
    .stretch-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 15px;
      margin: 20px 0;
      max-width: 800px;
      width: 100%;
    }
    
    .stretch-item {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(102, 126, 234, 0.2);
      border-radius: 15px;
      padding: 15px;
      text-align: center;
      transition: all 0.3s ease;
    }
    
    .stretch-item.active {
      background: rgba(102, 126, 234, 0.2);
      border-color: rgba(102, 126, 234, 0.5);
      transform: scale(1.05);
    }
    
    .stretch-item.completed {
      background: rgba(34, 197, 94, 0.2);
      border-color: rgba(34, 197, 94, 0.5);
      opacity: 0.7;
    }
    
    .stretch-name {
      font-size: 1.1rem;
      font-weight: 600;
      color: white;
      margin-bottom: 5px;
    }
    
    .stretch-description {
      font-size: 0.9rem;
      color: rgba(255, 255, 255, 0.7);
    }
    
    /* Dark mode styles */
    [data-theme="dark"] .exercise-card {
      background: rgba(15, 23, 42, 0.6);
      border: 1px solid rgba(71, 85, 105, 0.3);
    }
    
    [data-theme="dark"] .exercise-title,
    [data-theme="dark"] .stretch-instruction,
    [data-theme="dark"] .timer-display,
    [data-theme="dark"] .step-counter,
    [data-theme="dark"] .instruction-text,
    [data-theme="dark"] .stretch-name {
      color: white;
    }
    
    /* Light mode styles */
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-title,
    [data-theme="light"] .stretch-instruction,
    [data-theme="light"] .timer-display,
    [data-theme="light"] .step-counter,
    [data-theme="light"] .stretch-name {
      color: #1a1a1a;
      text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
    }
    
    [data-theme="light"] .instruction-text,
    [data-theme="light"] .stretch-description {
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
      <h1 class="exercise-title">Quick Stretch</h1>
      
      <p class="instruction-text">A gentle 5-minute stretching routine to release tension</p>
      
      <div class="stretch-container">
        <div class="timer-display" id="timer">5:00</div>
        
        <div class="stretch-display">
          <div class="stretch-instruction" id="stretchInstruction">Ready to start your stretching routine</div>
        </div>
        
        <div class="step-counter" id="stepCounter">Step 1 of 8</div>
        <div class="progress-bar">
          <div class="progress-fill" id="progressFill"></div>
        </div>
        
        <div class="stretch-list" id="stretchList"></div>
        
        <div class="control-buttons">
          <button class="control-btn start-btn" id="start">Start Stretching</button>
          <button class="control-btn stop-btn" id="stop">Stop</button>
          <button class="control-btn restart-btn" id="restart">Restart</button>
        </div>
      </div>
    </div>
  </main>
  
  <script>
    let running = false;
    let currentStepIndex = 0;
    let countdownTimer = null;
    
    const stretchSteps = [
      { 
        name: "Neck Stretch", 
        instruction: "Gently tilt your head to the left, hold for 15 seconds, then to the right. Feel the stretch along your neck.", 
        duration: 30 
      },
      { 
        name: "Shoulder Rolls", 
        instruction: "Roll your shoulders backward 5 times, then forward 5 times. Let tension melt away.", 
        duration: 30 
      },
      { 
        name: "Arm Reach", 
        instruction: "Reach both arms up toward the ceiling, then gently lean to each side. Stretch through your torso.", 
        duration: 45 
      },
      { 
        name: "Spinal Twist", 
        instruction: "Sitting tall, gently twist your torso to the left, then to the right. Keep your hips facing forward.", 
        duration: 45 
      },
      { 
        name: "Forward Fold", 
        instruction: "Gently fold forward, letting your arms hang loose. Feel the stretch in your back and hamstrings.", 
        duration: 45 
      },
      { 
        name: "Hip Circles", 
        instruction: "Place hands on hips and make slow, gentle circles. 5 times in each direction.", 
        duration: 30 
      },
      { 
        name: "Calf Stretch", 
        instruction: "Step one foot back, press heel down, and lean forward gently. Switch legs halfway through.", 
        duration: 45 
      },
      { 
        name: "Deep Breathing", 
        instruction: "Take 5 deep breaths, feeling your body relax and settle. Notice how you feel now.", 
        duration: 30 
      }
    ];
    
    const timerDisplay = document.getElementById('timer');
    const stretchInstructionElement = document.getElementById('stretchInstruction');
    const stepCounterElement = document.getElementById('stepCounter');
    const progressFill = document.getElementById('progressFill');
    const stretchList = document.getElementById('stretchList');
    const startBtn = document.getElementById('start');
    const stopBtn = document.getElementById('stop');
    const restartBtn = document.getElementById('restart');
    
    function updateTimer(seconds) {
      const mins = Math.floor(seconds / 60);
      const secs = seconds % 60;
      timerDisplay.textContent = `${mins}:${secs.toString().padStart(2, '0')}`;
    }
    
    function updateProgress() {
      const totalSteps = stretchSteps.length;
      const progress = ((currentStepIndex) / totalSteps) * 100;
      progressFill.style.width = `${progress}%`;
    }
    
    function updateStepCounter() {
      stepCounterElement.textContent = `Step ${currentStepIndex + 1} of ${stretchSteps.length}`;
    }
    
    function createStretchList() {
      stretchList.innerHTML = stretchSteps.map((step, index) => `
        <div class="stretch-item" id="stretch-${index}">
          <div class="stretch-name">${step.name}</div>
          <div class="stretch-description">${step.duration}s</div>
        </div>
      `).join('');
    }
    
    function updateStretchList() {
      stretchSteps.forEach((_, index) => {
        const item = document.getElementById(`stretch-${index}`);
        if (index < currentStepIndex) {
          item.className = 'stretch-item completed';
        } else if (index === currentStepIndex) {
          item.className = 'stretch-item active';
        } else {
          item.className = 'stretch-item';
        }
      });
    }
    
    async function runStretchStep(stepIndex) {
      if (!running || stepIndex >= stretchSteps.length) return;
      
      const step = stretchSteps[stepIndex];
      
      // Fade out current instruction
      stretchInstructionElement.classList.remove('show');
      
      setTimeout(() => {
        stretchInstructionElement.textContent = step.instruction;
        stretchInstructionElement.classList.add('show');
      }, 300);
      
      updateProgress();
      updateStepCounter();
      updateStretchList();
      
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
      
      for (let i = 0; i < stretchSteps.length && running; i++) {
        currentStepIndex = i;
        await runStretchStep(i);
        
        if (running && i < stretchSteps.length - 1) {
          stretchInstructionElement.classList.remove('show');
          setTimeout(() => {
            stretchInstructionElement.textContent = "Get ready for the next stretch...";
            stretchInstructionElement.classList.add('show');
          }, 300);
          await new Promise(resolve => setTimeout(resolve, 3000));
        }
      }
      
      if (running) {
        stretchInstructionElement.classList.remove('show');
        setTimeout(() => {
          stretchInstructionElement.textContent = "Great job! Your stretching routine is complete. Notice how your body feels now.";
          stretchInstructionElement.classList.add('show');
        }, 300);
        timerDisplay.textContent = "0:00";
        progressFill.style.width = "100%";
        stepCounterElement.textContent = "Routine Complete!";
        updateStretchList();
      }
      
      running = false;
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    stopBtn.onclick = () => {
      running = false;
      if (countdownTimer) clearInterval(countdownTimer);
      
      stretchInstructionElement.classList.remove('show');
      setTimeout(() => {
        stretchInstructionElement.textContent = "Stretching paused. Take a moment to notice how your body feels.";
        stretchInstructionElement.classList.add('show');
      }, 300);
      
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    restartBtn.onclick = () => {
      running = false;
      if (countdownTimer) clearInterval(countdownTimer);
      
      currentStepIndex = 0;
      stretchInstructionElement.classList.remove('show');
      setTimeout(() => {
        stretchInstructionElement.textContent = "Ready to start your stretching routine";
        stretchInstructionElement.classList.add('show');
      }, 300);
      
      timerDisplay.textContent = "5:00";
      progressFill.style.width = "0%";
      updateStepCounter();
      updateStretchList();
      
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    };
    
    // Initialize
    createStretchList();
    updateStretchList();
    stopBtn.style.display = 'none';
    updateStepCounter();
    
    // Show initial instruction with animation
    setTimeout(() => {
      stretchInstructionElement.classList.add('show');
    }, 500);
  </script>
</body>
</html>


