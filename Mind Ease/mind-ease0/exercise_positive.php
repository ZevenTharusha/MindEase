<?php require_once __DIR__.'/php/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Positive Mind — Mind Ease</title>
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
    
    .statement-container {
      min-height: 200px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 40px 0;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      padding: 30px;
      border: 2px solid rgba(102, 126, 234, 0.2);
    }
    
    .statement-text {
      font-size: 2.2rem;
      font-weight: 600;
      color: white;
      line-height: 1.4;
      text-align: center;
      position: relative;
    }
    
    .statement-text::before {
      content: '"';
      font-size: 3rem;
      color: rgba(102, 126, 234, 0.6);
      position: absolute;
      left: -30px;
      top: -10px;
    }
    
    .statement-text::after {
      content: '"';
      font-size: 3rem;
      color: rgba(102, 126, 234, 0.6);
      position: absolute;
      right: -30px;
      bottom: -20px;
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
      min-width: 150px;
    }
    
    .new-prompt-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }
    
    .new-prompt-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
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
    
    /* Animation for new statements */
    .statement-text.fade-in {
      animation: fadeIn 0.6s ease-in;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    /* Dark mode styles */
    [data-theme="dark"] .exercise-card {
      background: rgba(15, 23, 42, 0.6);
      border: 1px solid rgba(71, 85, 105, 0.3);
    }
    
    [data-theme="dark"] .exercise-title,
    [data-theme="dark"] .statement-text,
    [data-theme="dark"] .instruction-text {
      color: white;
    }
    
    [data-theme="dark"] .statement-container {
      background: rgba(15, 23, 42, 0.4);
      border: 2px solid rgba(71, 85, 105, 0.3);
    }
    
    /* Light mode styles */
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-title,
    [data-theme="light"] .statement-text {
      color: #1a1a1a;
      text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
    }
    
    [data-theme="light"] .instruction-text {
      color: #2d2d2d;
    }
    
    [data-theme="light"] .statement-container {
      background: rgba(255, 255, 255, 0.15);
      border: 2px solid rgba(102, 126, 234, 0.2);
    }
    
    [data-theme="light"] .statement-text::before,
    [data-theme="light"] .statement-text::after {
      color: rgba(79, 70, 229, 0.6);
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
      <h1 class="exercise-title">Positive Mind</h1>
      
      <p class="instruction-text">Reflect on positive thoughts and affirmations</p>
      
      <div class="statement-container">
        <div class="statement-text" id="statementText">Ready to explore positive thinking</div>
      </div>
      
      <div class="control-buttons">
        <button class="control-btn new-prompt-btn" id="next">New Prompt</button>
      </div>
    </div>
  </main>
  <script>
    const prompts = [
      'List three things that went right today.',
      'Who made your day easier recently?',
      'What personal strength helped you this week?',
      'Name a challenge you overcame.',
      'What are you proud of today?',
      'Write a kind note to yourself.',
      'Recall a time you helped someone.',
      'What is one thing you can control right now?',
      'What small joy can you plan for tomorrow?',
      'Name a place where you feel safe.',
      'What is your favorite calming sound?',
      'Describe a comforting smell.',
      'What energizes you?',
      'Which person always supports you?',
      'What is one thing you are learning?',
      'What habit are you building?',
      'Name a success from this month.',
      'Which quality do friends value in you?',
      'What are you grateful for right now?',
      'Write one positive truth about yourself.',
      'What would your best friend say to you now?',
      'What is a peaceful memory you can revisit?',
      'What is one small win you can aim for today?',
      'Name a boundary that protects your peace.',
      'What helps you reset after stress?',
      'What is a calming activity you enjoy?',
      'Who can you message for support?',
      'What made you smile recently?',
      'What is a strength others notice about you?',
      'What are three kind words you deserve?',
      'Describe your ideal restful evening.',
      'What makes you feel grounded?',
      'What is one thing you handled better than before?',
      'What are you looking forward to?',
      'How can you be kinder to yourself today?',
      'What worry can you let go of right now?',
      'What is your favorite way to relax?',
      'What opportunity are you grateful for?',
      'What tiny step moves you toward a goal?',
      'What do you appreciate about your body?',
      'What is a comforting routine you can do?',
      'What song lifts your mood?',
      'Who inspires you and why?',
      'What supportive words do you need today?',
      'How have you grown this year?',
      'What is your calmest time of day?',
      'What new skill would you like to try?',
      'What was the highlight of your week?',
      'Name a value you live by.',
      'What brings you peace in five minutes?',
      'How can you celebrate a small win today?'
    ];
    
    const statementText = document.getElementById('statementText');
    const nextBtn = document.getElementById('next');
    
    function showNewPrompt() {
      const randomPrompt = prompts[Math.floor(Math.random() * prompts.length)];
      
      // Add fade-in animation
      statementText.classList.remove('fade-in');
      statementText.textContent = randomPrompt;
      
      // Trigger animation
      setTimeout(() => {
        statementText.classList.add('fade-in');
      }, 50);
    }
    
    nextBtn.addEventListener('click', showNewPrompt);
    
    // Show initial prompt
    showNewPrompt();
  </script>
</body>
</html>


