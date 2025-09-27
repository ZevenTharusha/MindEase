<?php require_once __DIR__.'/php/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mindful Minute — Mind Ease</title>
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
    
    .mindful-container {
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
    
    .timer-circle {
      width: 300px;
      height: 300px;
      border-radius: 50%;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.2) 0%, rgba(118, 75, 162, 0.2) 100%);
      border: 4px solid rgba(102, 126, 234, 0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      margin: 30px 0;
      transition: all 0.3s ease;
    }
    
    .timer-circle.active {
      animation: pulse 2s ease-in-out infinite;
      border-color: rgba(102, 126, 234, 0.6);
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.3) 0%, rgba(118, 75, 162, 0.3) 100%);
    }
    
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }
    
    .timer-display {
      font-size: 5rem;
      font-weight: 700;
      color: white;
      font-family: 'Courier New', monospace;
      text-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
    }
    
    .progress-ring {
      position: absolute;
      top: -4px;
      left: -4px;
      width: 308px;
      height: 308px;
      transform: rotate(-90deg);
    }
    
    .progress-ring-circle {
      fill: none;
      stroke: rgba(102, 126, 234, 0.8);
      stroke-width: 4;
      stroke-linecap: round;
      stroke-dasharray: 942; /* 2 * π * 150 */
      stroke-dashoffset: 942;
      transition: stroke-dashoffset 1s linear;
    }
    
    .mindful-prompt {
      font-size: 1.4rem;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.9);
      margin: 20px 0;
      min-height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      max-width: 500px;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.6s ease;
    }
    
    .mindful-prompt.show {
      opacity: 1;
      transform: translateY(0);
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
    
    .completion-message {
      font-size: 1.6rem;
      font-weight: 600;
      color: #ff4444;
      text-align: center;
      margin: 20px auto;
      max-width: 100%;
      padding: 0 20px;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.6s ease;
      display: block;
    }
    
    .completion-message.show {
      opacity: 1;
      transform: translateY(0);
    }
    
    /* Dark mode styles */
    [data-theme="dark"] .exercise-card {
      background: rgba(15, 23, 42, 0.6);
      border: 1px solid rgba(71, 85, 105, 0.3);
    }
    
    [data-theme="dark"] .exercise-title,
    [data-theme="dark"] .timer-display,
    [data-theme="dark"] .instruction-text,
    [data-theme="dark"] .mindful-prompt {
      color: white;
    }
    
    /* Light mode styles */
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-title,
    [data-theme="light"] .timer-display {
      color: #1a1a1a;
      text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
    }
    
    [data-theme="light"] .instruction-text,
    [data-theme="light"] .mindful-prompt {
      color: #2d2d2d;
    }
  </style>
</head>
<body class="exercises">
  <header class="topbar">
    <div class="spacer"></div>
    <button id="modeToggle" class="btn ghost">🌓</button>
  </header>
  
  <main class="exercise-container">
    <div class="exercise-card">
      <h1 class="exercise-title">Mindful Minute</h1>
      
      <p class="instruction-text">Take a moment to pause, breathe, and be present</p>
      
      <div class="mindful-container">
        <div class="timer-circle" id="timerCircle">
          <svg class="progress-ring">
            <circle class="progress-ring-circle" cx="154" cy="154" r="150" id="progressCircle"></circle>
          </svg>
          <div class="timer-display" id="timer">60</div>
        </div>
        
        <div class="mindful-prompt" id="mindfulPrompt">Ready to begin your mindful minute</div>
        <div class="completion-message" id="completionMessage">Well done! You've completed your mindful minute. 🌟</div>
        
        <div class="control-buttons">
          <button class="control-btn start-btn" id="start">Start</button>
          <button class="control-btn stop-btn" id="stop">Stop</button>
          <button class="control-btn restart-btn" id="restart">Restart</button>
        </div>
      </div>
    </div>
  </main>
  
  <script>
    let running = false;
    let timeLeft = 60;
    let timerInterval = null;
    let promptInterval = null;
    
    const mindfulPrompts = [
      "Take a deep breath in... and slowly breathe out",
      "Notice the sensation of your breath flowing in and out",
      "Feel your body settling into this moment",
      "Let go of any tension you're holding",
      "Simply be present with whatever arises",
      "Notice sounds around you without judgment",
      "Feel your feet connected to the ground",
      "Allow your thoughts to come and go like clouds",
      "Return your attention gently to your breath",
      "Appreciate this moment of peace you've created"
    ];
    
    const timerDisplay = document.getElementById('timer');
    const timerCircle = document.getElementById('timerCircle');
    const progressCircle = document.getElementById('progressCircle');
    const mindfulPrompt = document.getElementById('mindfulPrompt');
    const completionMessage = document.getElementById('completionMessage');
    const startBtn = document.getElementById('start');
    const stopBtn = document.getElementById('stop');
    const restartBtn = document.getElementById('restart');
    
    function updateProgress() {
      const progress = ((60 - timeLeft) / 60) * 942; // 942 is the circumference
      progressCircle.style.strokeDashoffset = 942 - progress;
    }
    
    function showRandomPrompt() {
      if (!running) return;
      
      mindfulPrompt.classList.remove('show');
      
      setTimeout(() => {
        const randomPrompt = mindfulPrompts[Math.floor(Math.random() * mindfulPrompts.length)];
        mindfulPrompt.textContent = randomPrompt;
        mindfulPrompt.classList.add('show');
      }, 300);
    }
    
    function startTimer() {
      if (running) return;
      
      running = true;
      timeLeft = 60;
      
      timerCircle.classList.add('active');
      startBtn.style.display = 'none';
      stopBtn.style.display = 'inline-block';
      restartBtn.style.display = 'inline-block';
      completionMessage.classList.remove('show');
      
      // Show initial prompt
      setTimeout(() => {
        showRandomPrompt();
      }, 1000);
      
      // Change prompts every 10 seconds
      promptInterval = setInterval(showRandomPrompt, 10000);
      
      timerInterval = setInterval(() => {
        if (!running) {
          clearInterval(timerInterval);
          clearInterval(promptInterval);
          return;
        }
        
        timeLeft--;
        timerDisplay.textContent = timeLeft;
        updateProgress();
        
        if (timeLeft <= 0) {
          clearInterval(timerInterval);
          clearInterval(promptInterval);
          
          // Show completion
          mindfulPrompt.classList.remove('show');
          setTimeout(() => {
            completionMessage.classList.add('show');
            timerCircle.classList.remove('active');
          }, 500);
          
          running = false;
          startBtn.style.display = 'inline-block';
          stopBtn.style.display = 'none';
        }
      }, 1000);
    }
    
    function stopTimer() {
      running = false;
      if (timerInterval) clearInterval(timerInterval);
      if (promptInterval) clearInterval(promptInterval);
      
      timerCircle.classList.remove('active');
      mindfulPrompt.classList.remove('show');
      
      setTimeout(() => {
        mindfulPrompt.textContent = "Mindfulness paused. Take a moment to notice how you feel.";
        mindfulPrompt.classList.add('show');
      }, 300);
      
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    }
    
    function restartTimer() {
      running = false;
      if (timerInterval) clearInterval(timerInterval);
      if (promptInterval) clearInterval(promptInterval);
      
      timeLeft = 60;
      timerDisplay.textContent = timeLeft;
      timerCircle.classList.remove('active');
      progressCircle.style.strokeDashoffset = 942;
      
      mindfulPrompt.classList.remove('show');
      completionMessage.classList.remove('show');
      
      setTimeout(() => {
        mindfulPrompt.textContent = "Ready to begin your mindful minute";
        mindfulPrompt.classList.add('show');
      }, 300);
      
      startBtn.style.display = 'inline-block';
      stopBtn.style.display = 'none';
    }
    
    // Event listeners
    startBtn.addEventListener('click', startTimer);
    stopBtn.addEventListener('click', stopTimer);
    restartBtn.addEventListener('click', restartTimer);
    
    // Initialize
    stopBtn.style.display = 'none';
    completionMessage.style.display = 'block';
    progressCircle.style.strokeDashoffset = 942;
    
    // Show initial prompt with animation
    setTimeout(() => {
      mindfulPrompt.classList.add('show');
    }, 500);
  </script>
</body>
</html>


