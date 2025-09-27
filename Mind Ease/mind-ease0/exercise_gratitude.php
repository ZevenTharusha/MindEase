<?php require_once __DIR__.'/php/config.php'; 
  header('Location: exercises.php', true, 302);
  exit;
?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Gratitude Note — Mind Ease</title>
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
    
    .gratitude-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin: 30px 0;
    }
    
    .instruction-text {
      font-size: 1.2rem;
      color: rgba(255, 255, 255, 0.8);
      margin-bottom: 30px;
      line-height: 1.6;
      text-align: center;
    }
    
    .gratitude-inputs {
      width: 100%;
      max-width: 700px;
      margin: 20px 0;
    }
    
    .gratitude-item {
      margin-bottom: 25px;
      text-align: left;
    }
    
    .gratitude-label {
      font-size: 1.1rem;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 8px;
      display: block;
    }
    
    .gratitude-input {
      width: 100%;
      min-height: 80px;
      padding: 15px;
      border: 2px solid rgba(102, 126, 234, 0.3);
      border-radius: 15px;
      background: rgba(255, 255, 255, 0.05);
      color: white;
      font-size: 1rem;
      font-family: inherit;
      resize: vertical;
      transition: all 0.3s ease;
    }
    
    .gratitude-input:focus {
      outline: none;
      border-color: rgba(102, 126, 234, 0.6);
      background: rgba(255, 255, 255, 0.1);
      box-shadow: 0 0 20px rgba(102, 126, 234, 0.2);
    }
    
    .gratitude-input::placeholder {
      color: rgba(255, 255, 255, 0.5);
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
    
    .save-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }
    
    .save-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
    
    .clear-btn {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
      color: white;
    }
    
    .clear-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
    }
    
    .load-btn {
      background: linear-gradient(135deg, #feca57 0%, #ff9ff3 100%);
      color: white;
    }
    
    .load-btn:hover {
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
    
    .status-message {
      margin-top: 20px;
      padding: 15px 25px;
      border-radius: 15px;
      font-weight: 600;
      text-align: center;
      opacity: 0;
      transition: all 0.3s ease;
    }
    
    .status-message.show {
      opacity: 1;
    }
    
    .status-message.success {
      background: rgba(34, 197, 94, 0.2);
      color: #22c55e;
      border: 1px solid rgba(34, 197, 94, 0.3);
    }
    
    .status-message.info {
      background: rgba(59, 130, 246, 0.2);
      color: #3b82f6;
      border: 1px solid rgba(59, 130, 246, 0.3);
    }
    
    .gratitude-quote {
      font-size: 1.1rem;
      font-style: italic;
      color: rgba(255, 255, 255, 0.7);
      margin: 20px 0;
      padding: 20px;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 15px;
      border-left: 4px solid rgba(102, 126, 234, 0.5);
    }
    
    /* Dark mode styles */
    [data-theme="dark"] .exercise-card {
      background: rgba(15, 23, 42, 0.6);
      border: 1px solid rgba(71, 85, 105, 0.3);
    }
    
    [data-theme="dark"] .exercise-title,
    [data-theme="dark"] .gratitude-label,
    [data-theme="dark"] .instruction-text {
      color: white;
    }
    
    [data-theme="dark"] .gratitude-input {
      background: rgba(15, 23, 42, 0.4);
      color: white;
      border-color: rgba(71, 85, 105, 0.4);
    }
    
    [data-theme="dark"] .gratitude-input:focus {
      background: rgba(15, 23, 42, 0.6);
      border-color: rgba(102, 126, 234, 0.6);
    }
    
    /* Light mode styles */
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-title,
    [data-theme="light"] .gratitude-label {
      color: #1a1a1a;
      text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
    }
    
    [data-theme="light"] .instruction-text {
      color: #2d2d2d;
    }
    
    [data-theme="light"] .gratitude-input {
      background: rgba(255, 255, 255, 0.3);
      color: #1a1a1a;
      border-color: rgba(102, 126, 234, 0.4);
    }
    
    [data-theme="light"] .gratitude-input:focus {
      background: rgba(255, 255, 255, 0.5);
    }
    
    [data-theme="light"] .gratitude-input::placeholder {
      color: rgba(0, 0, 0, 0.5);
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
      <h1 class="exercise-title">Gratitude Note</h1>
      
      <p class="instruction-text">Take a moment to reflect on the positive aspects of your life</p>
      
      <div class="gratitude-quote">
        "Gratitude turns what we have into enough, and more. It turns denial into acceptance, chaos into order, confusion into clarity... it makes sense of our past, brings peace for today, and creates a vision for tomorrow." — Melody Beattie
      </div>
      
      <div class="gratitude-container">
        <div class="gratitude-inputs">
          <div class="gratitude-item">
            <label class="gratitude-label" for="gratitude1">1. Something that made you smile today:</label>
            <textarea class="gratitude-input" id="gratitude1" placeholder="Maybe a kind gesture, a beautiful moment, or a small victory..."></textarea>
          </div>
          
          <div class="gratitude-item">
            <label class="gratitude-label" for="gratitude2">2. A person you're thankful for:</label>
            <textarea class="gratitude-input" id="gratitude2" placeholder="Someone who has supported, inspired, or helped you..."></textarea>
          </div>
          
          <div class="gratitude-item">
            <label class="gratitude-label" for="gratitude3">3. An opportunity or experience you appreciate:</label>
            <textarea class="gratitude-input" id="gratitude3" placeholder="A chance you've been given, a lesson learned, or a memory cherished..."></textarea>
          </div>
        </div>
        
        <div class="control-buttons">
          <button class="control-btn save-btn" id="save">Save Notes</button>
          <button class="control-btn load-btn" id="load">Load Previous</button>
          <button class="control-btn clear-btn" id="clear">Clear All</button>
        </div>
        
        <div class="status-message" id="statusMessage"></div>
      </div>
    </div>
  </main>
  
  <script>
    const gratitude1 = document.getElementById('gratitude1');
    const gratitude2 = document.getElementById('gratitude2');
    const gratitude3 = document.getElementById('gratitude3');
    const saveBtn = document.getElementById('save');
    const loadBtn = document.getElementById('load');
    const clearBtn = document.getElementById('clear');
    const statusMessage = document.getElementById('statusMessage');
    
    function showMessage(text, type = 'info') {
      statusMessage.textContent = text;
      statusMessage.className = `status-message show ${type}`;
      
      setTimeout(() => {
        statusMessage.classList.remove('show');
      }, 3000);
    }
    
    function saveGratitude() {
      const notes = {
        item1: gratitude1.value.trim(),
        item2: gratitude2.value.trim(),
        item3: gratitude3.value.trim(),
        date: new Date().toLocaleDateString()
      };
      
      if (!notes.item1 && !notes.item2 && !notes.item3) {
        showMessage('Please write at least one gratitude note before saving.', 'info');
        return;
      }
      
      localStorage.setItem('me-gratitude-notes', JSON.stringify(notes));
      showMessage('Your gratitude notes have been saved! 💝', 'success');
    }
    
    function loadGratitude() {
      const saved = localStorage.getItem('me-gratitude-notes');
      if (!saved) {
        showMessage('No previous gratitude notes found.', 'info');
        return;
      }
      
      try {
        const notes = JSON.parse(saved);
        gratitude1.value = notes.item1 || '';
        gratitude2.value = notes.item2 || '';
        gratitude3.value = notes.item3 || '';
        
        showMessage(`Loaded notes from ${notes.date || 'previous session'}`, 'success');
      } catch (e) {
        showMessage('Error loading previous notes.', 'info');
      }
    }
    
    function clearGratitude() {
      if (gratitude1.value.trim() || gratitude2.value.trim() || gratitude3.value.trim()) {
        if (confirm('Are you sure you want to clear all your gratitude notes?')) {
          gratitude1.value = '';
          gratitude2.value = '';
          gratitude3.value = '';
          showMessage('All notes cleared.', 'info');
        }
      } else {
        showMessage('Notes are already empty.', 'info');
      }
    }
    
    saveBtn.addEventListener('click', saveGratitude);
    loadBtn.addEventListener('click', loadGratitude);
    clearBtn.addEventListener('click', clearGratitude);
    
    // Auto-load previous notes on page load
    window.addEventListener('load', () => {
      const saved = localStorage.getItem('me-gratitude-notes');
      if (saved) {
        try {
          const notes = JSON.parse(saved);
          if (notes.item1 || notes.item2 || notes.item3) {
            // Only show the load message if there are actual notes
            setTimeout(() => {
              showMessage('Previous notes available - click "Load Previous" to restore them', 'info');
            }, 1000);
          }
        } catch (e) {
          // Ignore parsing errors
        }
      }
    });
  </script>
</body>
</html>


