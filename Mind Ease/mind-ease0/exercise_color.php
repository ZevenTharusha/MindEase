<?php require_once __DIR__.'/php/config.php'; 
  header('Location: exercises.php', true, 302);
  exit;
?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Color Breathing — Mind Ease</title>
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
    
    .color-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin: 30px 0;
      min-height: 500px;
      justify-content: center;
    }
    
    .instruction-text {
      font-size: 1.2rem;
      color: rgba(255, 255, 255, 0.8);
      margin-bottom: 30px;
      line-height: 1.6;
      text-align: center;
      max-width: 600px;
    }
    
    .color-box {
      width: 350px;
      height: 350px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      margin: 30px 0;
      transition: all 2s ease-in-out;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    }
    
    .color-box.breathing {
      animation: breathe 4s ease-in-out infinite;
    }
    
    @keyframes breathe {
      0%, 100% { 
        transform: scale(1);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
      }
      50% { 
        transform: scale(1.1);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
      }
    }
    
    .breathing-instruction {
      font-size: 1.8rem;
      font-weight: 600;
      color: white;
      text-align: center;
      margin: 20px 0;
      min-height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.6s ease;
    }
    
    .breathing-instruction.show {
      opacity: 1;
      transform: translateY(0);
    }
    
    .timer-display {
      font-size: 3rem;
      font-weight: 700;
      color: white;
      margin: 20px 0;
      font-family: 'Courier New', monospace;
    }
    
    .cycle-counter {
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
    
    .color-info {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 15px;
      padding: 20px;
      margin: 20px 0;
      border: 1px solid rgba(102, 126, 234, 0.2);
      max-width: 500px;
    }
    
    .color-name {
      font-size: 1.3rem;
      font-weight: 600;
      color: white;
      margin-bottom: 10px;
    }
    
    .color-meaning {
      font-size: 1rem;
      color: rgba(255, 255, 255, 0.8);
      line-height: 1.4;
    }
    
    /* Dark mode styles */
    [data-theme="dark"] .exercise-card {
      background: rgba(15, 23, 42, 0.6);
      border: 1px solid rgba(71, 85, 105, 0.3);
    }
    
    [data-theme="dark"] .exercise-title,
    [data-theme="dark"] .breathing-instruction,
    [data-theme="dark"] .timer-display,
    [data-theme="dark"] .cycle-counter,
    [data-theme="dark"] .instruction-text,
    [data-theme="dark"] .color-name {
      color: white;
    }
    
    /* Light mode styles */
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-title,
    [data-theme="light"] .breathing-instruction,
    [data-theme="light"] .timer-display,
    [data-theme="light"] .cycle-counter,
    [data-theme="light"] .color-name {
      color: #1a1a1a;
      text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
    }
    
    [data-theme="light"] .instruction-text,
    [data-theme="light"] .color-meaning {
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
      <h1 class="exercise-title">Color Breathing</h1>
      
      <p class="instruction-text">Breathe with colors to enhance relaxation and visualization</p>
      
      <div class="color-container">
        <div class="timer-display" id="timer">5:00</div>
        
        <div class="color-box" id="colorBox"></div>
        
        <div class="breathing-instruction" id="breathingInstruction">Ready to begin color breathing</div>
        
        <div class="cycle-counter" id="cycleCounter">Cycle 1 of 8</div>
        
        <div class="color-info" id="colorInfo">
          <div class="color-name" id="colorName">Calming Blue</div>
          <div class="color-meaning" id="colorMeaning">Breathe in peace and tranquility</div>
        </div>
        
        <div class="control-buttons">
          <button class="control-btn start-btn" id="start">Start Breathing</button>
          <button class="control-btn stop-btn" id="stop">Stop</button>
          <button class="control-btn restart-btn" id="restart">Restart</button>
        </div>
      </div>
    </div>
  </main>
  
  <script>
    let running = false;
    let currentCycle = 0;
    let breathingTimer = null;
    let countdownTimer = null;
    let totalTime = 300; // 5 minutes
    let timeLeft = totalTime;
    
    const colorCycles = [
      {
        gradient: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
        name: 'Calming Blue',
        meaning: 'Breathe in peace and tranquility',
        inhale: 'Inhale the calming blue energy',
        exhale: 'Exhale tension and worry'
      },
      {
        gradient: 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
        name: 'Gentle Mint',
        meaning: 'Breathe in freshness and clarity',
        inhale: 'Inhale refreshing mint energy',
        exhale: 'Exhale mental fog and confusion'
      },
      {
        gradient: 'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)',
        name: 'Warm Peach',
        meaning: 'Breathe in warmth and comfort',
        inhale: 'Inhale warm, comforting energy',
        exhale: 'Exhale coldness and isolation'
      },
      {
        gradient: 'linear-gradient(135deg, #a8caba 0%, #5d4e75 100%)',
        name: 'Forest Green',
        meaning: 'Breathe in growth and renewal',
        inhale: 'Inhale nature\'s healing energy',
        exhale: 'Exhale stagnation and negativity'
      },
      {
        gradient: 'linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%)',
        name: 'Soft Lavender',
        meaning: 'Breathe in serenity and balance',
        inhale: 'Inhale peaceful lavender energy',
        exhale: 'Exhale chaos and imbalance'
      },
      {
        gradient: 'linear-gradient(135deg, #fdbb2d 0%, #22c1c3 100%)',
        name: 'Sunrise Gold',
        meaning: 'Breathe in hope and new beginnings',
        inhale: 'Inhale golden light and hope',
        exhale: 'Exhale despair and old patterns'
      },
      {
        gradient: 'linear-gradient(135deg, #e0c3fc 0%, #9bb5ff 100%)',
        name: 'Dreamy Purple',
        meaning: 'Breathe in wisdom and intuition',
        inhale: 'Inhale intuitive purple energy',
        exhale: 'Exhale doubt and confusion'
      },
      {
        gradient: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
        name: 'Return to Blue',
        meaning: 'Complete the cycle with deep peace',
        inhale: 'Inhale complete tranquility',
        exhale: 'Exhale with gratitude and peace'
      }
    ];
    
    const colorBox = document.getElementById('colorBox');
    const breathingInstruction = document.getElementById('breathingInstruction');
    const timerDisplay = document.getElementById('timer');
    const cycleCounter = document.getElementById('cycleCounter');
    const colorName = document.getElementById('colorName');
    const colorMeaning = document.getElementById('colorMeaning');
    const startBtn = document.getElementById('start');
    const stopBtn = document.getElementById('stop');
    const restartBtn = document.getElementById('restart');
    
    function updateTimer() {
      const mins = Math.floor(timeLeft / 60);
      const secs = timeLeft % 60;
      timerDisplay.textContent = `${mins}:${secs.toString().padStart(2, '0')}`;
    }
    
    function updateCycleInfo() {
      const cycle = colorCycles[currentCycle];
      colorBox.style.background = cycle.gradient;
      colorName.textContent = cycle.name;
      colorMeaning.textContent = cycle.meaning;
      cycleCounter.textContent = `Cycle ${currentCycle + 1} of ${colorCycles.length}`;
    }
    
    async function breathingCycle() {
      if (!running) return;
      
      const cycle = colorCycles[currentCycle];
      
      // Inhale phase (4 seconds)
      breathingInstruction.classList.remove('show');
      setTimeout(() => {
        breathingInstruction.textContent = cycle.inhale;
        breathingInstruction.classList.add('show');
      }, 300);
      
      colorBox.classList.add('breathing');
      await new Promise(resolve => setTimeout(resolve, 4000));
      
      if (!running) return;
      
      // Hold phase (2 seconds)
      breathingInstruction.classList.remove('show');
      setTimeout(() => {
        breathingInstruction.textContent = 'Hold your breath gently';
        breathingInstruction.classList.add('show');
      }, 300);
      
      await new Promise(resolve => setTimeout(resolve, 2000));
      
      if (!running) return;
      
      // Exhale phase (6 seconds)
      breathingInstruction.classList.remove('show');
      setTimeout(() => {
        breathingInstruction.textContent = cycle.exhale;
        breathingInstruction.classList.add('show');
      }, 300);
      
      await new Promise(resolve => setTimeout(resolve, 6000));
      
      if (!running) return;
      
      // Brief pause before next cycle
      await new Promise(resolve => setTimeout(resolve, 2000));
    }
    
    async function startColorBreathing() {
      if (running) return;
      
      running = true;
      currentCycle = 0;
      timeLeft = totalTime;
      
      startBtn.style.display = 'none';
      stopBtn.style.display = 'inline-block';
      restartBtn.style.display = 'inline-block';
      
      // Start countdown timer
      countdownTimer = setInterval(() => {
        if (!running) {
          clearInterval(countdownTimer);
          return;
        }
        
        timeLeft--;
        updateTimer();
        
        if (timeLeft <= 0) {
          stopColorBreathing();
        }
      }, 1000);
      
      // Cycle through colors
      while (running && currentCycle < colorCycles.length) {
        updateCycleInfo();
        await breathingCycle();
        
        if (running) {
          currentCycle++;
          
          // Brief transition between cycles
          if (currentCycle < colorCycles.length) {
            breathingInstruction.classList.remove('show');
            setTimeout(() => {
              breathingInstruction.textContent = 'Transitioning to the next color...';
              breathingInstruction.classList.add('show');
            }, 300);
            await new Promise(resolve => setTimeout(resolve, 3000));
          }
        }
      }
      
      if (running) {
        // Completion
        colorBox.classList.remove('breathing');
        breathingInstruction.classList.remove('show');
        setTimeout(() => {
          breathingInstruction.textContent = 'Color breathing complete! Notice the sense of calm and balance.';
          breathingInstruction.classList.add('show');
        }, 300);
        
        cycleCounter.textContent = 'Session Complete!';
      }
      
      running = false;
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    }
    
    function stopColorBreathing() {
      running = false;
      if (countdownTimer) clearInterval(countdownTimer);
      
      colorBox.classList.remove('breathing');
      breathingInstruction.classList.remove('show');
      
      setTimeout(() => {
        breathingInstruction.textContent = 'Color breathing paused. Take a moment to notice how you feel.';
        breathingInstruction.classList.add('show');
      }, 300);
      
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    }
    
    function restartColorBreathing() {
      running = false;
      if (countdownTimer) clearInterval(countdownTimer);
      
      currentCycle = 0;
      timeLeft = totalTime;
      updateTimer();
      updateCycleInfo();
      
      colorBox.classList.remove('breathing');
      breathingInstruction.classList.remove('show');
      
      setTimeout(() => {
        breathingInstruction.textContent = 'Ready to begin color breathing';
        breathingInstruction.classList.add('show');
      }, 300);
      
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    }
    
    // Event listeners
    startBtn.addEventListener('click', startColorBreathing);
    stopBtn.addEventListener('click', stopColorBreathing);
    restartBtn.addEventListener('click', restartColorBreathing);
    
    // Initialize
    updateCycleInfo();
    updateTimer();
    stopBtn.style.display = 'none';
    
    // Show initial instruction with animation
    setTimeout(() => {
      breathingInstruction.classList.add('show');
    }, 500);
  </script>
</body>
</html>


