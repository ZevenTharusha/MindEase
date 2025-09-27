<?php require_once __DIR__.'/php/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Affirmations — Mind Ease</title>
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
    
    .affirmation-container {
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
    
    .affirmation-display {
      min-height: 200px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 25px;
      padding: 40px;
      margin: 30px 0;
      border: 2px solid rgba(102, 126, 234, 0.2);
      position: relative;
      overflow: hidden;
      max-width: 800px;
      width: 100%;
    }
    
    .affirmation-text {
      font-size: 2.2rem;
      font-weight: 600;
      color: white;
      text-align: center;
      line-height: 1.4;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.6s ease;
      position: relative;
      z-index: 2;
    }
    
    .affirmation-text.show {
      opacity: 1;
      transform: translateY(0);
    }
    
    .affirmation-text::before,
    .affirmation-text::after {
      content: '"';
      font-size: 3rem;
      color: rgba(102, 126, 234, 0.6);
      position: absolute;
      font-family: serif;
    }
    
    .affirmation-text::before {
      top: -10px;
      left: -30px;
    }
    
    .affirmation-text::after {
      bottom: -20px;
      right: -30px;
    }
    
    .affirmation-counter {
      font-size: 1.1rem;
      color: rgba(255, 255, 255, 0.6);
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
      min-width: 140px;
    }
    
    .next-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }
    
    .next-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
    
    .auto-btn {
      background: linear-gradient(135deg, #feca57 0%, #ff9ff3 100%);
      color: white;
    }
    
    .auto-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(254, 202, 87, 0.4);
    }
    
    .stop-btn {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
      color: white;
    }
    
    .stop-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
    }
    
    .favorite-btn {
      background: linear-gradient(135deg, #e056fd 0%, #f093fb 100%);
      color: white;
    }
    
    .favorite-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(224, 86, 253, 0.4);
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
    
    .favorites-section {
      margin-top: 30px;
      padding: 20px;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      border: 1px solid rgba(102, 126, 234, 0.2);
    }
    
    .favorites-title {
      font-size: 1.3rem;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 15px;
    }
    
    .favorites-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
      max-height: 200px;
      overflow-y: auto;
    }
    
    .favorite-item {
      background: rgba(255, 255, 255, 0.05);
      padding: 10px 15px;
      border-radius: 10px;
      font-size: 1rem;
      color: rgba(255, 255, 255, 0.8);
      border-left: 3px solid rgba(102, 126, 234, 0.5);
    }
    
    /* Dark mode styles */
    [data-theme="dark"] .exercise-card {
      background: rgba(15, 23, 42, 0.6);
      border: 1px solid rgba(71, 85, 105, 0.3);
    }
    
    [data-theme="dark"] .exercise-title,
    [data-theme="dark"] .affirmation-text,
    [data-theme="dark"] .instruction-text,
    [data-theme="dark"] .affirmation-counter,
    [data-theme="dark"] .favorites-title {
      color: white;
    }
    
    /* Light mode styles */
    [data-theme="light"] .exercise-card {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    [data-theme="light"] .exercise-title,
    [data-theme="light"] .affirmation-text,
    [data-theme="light"] .favorites-title {
      color: #1a1a1a;
      text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
    }
    
    [data-theme="light"] .instruction-text,
    [data-theme="light"] .affirmation-counter {
      color: #2d2d2d;
    }
    
    [data-theme="light"] .favorite-item {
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
      <h1 class="exercise-title">Daily Affirmations</h1>
      
      <p class="instruction-text">Positive affirmations to strengthen your mindset and boost confidence</p>
      
      <div class="affirmation-container">
        <div class="affirmation-display">
          <div class="affirmation-text" id="affirmationText">Ready to start your affirmation journey</div>
        </div>
        
        <div class="affirmation-counter" id="counter">Affirmation 1 of 50</div>
        
        <div class="control-buttons">
          <button class="control-btn next-btn" id="next">New Affirmation</button>
          <button class="control-btn auto-btn" id="auto">Auto Play</button>
          <button class="control-btn stop-btn" id="stop">Stop</button>
          <button class="control-btn favorite-btn" id="favorite">♥ Favorite</button>
        </div>
        
        <div class="favorites-section" id="favoritesSection" style="display: none;">
          <div class="favorites-title">Your Favorite Affirmations</div>
          <div class="favorites-list" id="favoritesList"></div>
        </div>
      </div>
    </div>
  </main>
  
  <script>
    const affirmations = [
      "I am enough, exactly as I am.",
      "I can handle whatever comes my way.",
      "I deserve kindness and compassion.",
      "This feeling will pass, and I will be okay.",
      "I am learning and growing every day.",
      "I am safe in this moment.",
      "I choose to breathe deeply and soften.",
      "I trust in my ability to overcome challenges.",
      "I am worthy of love and respect.",
      "I choose peace over worry.",
      "I am stronger than I think.",
      "I embrace my unique journey.",
      "I am capable of creating positive change.",
      "I forgive myself for past mistakes.",
      "I am grateful for this moment.",
      "I choose to focus on what I can control.",
      "I am resilient and adaptable.",
      "I trust the process of life.",
      "I am surrounded by love and support.",
      "I choose hope over fear.",
      "I am proud of my progress.",
      "I deserve to take up space.",
      "I am becoming the person I want to be.",
      "I choose self-compassion over self-criticism.",
      "I am worthy of my dreams and goals.",
      "I trust my inner wisdom.",
      "I am allowed to make mistakes and learn.",
      "I choose to see the good in myself.",
      "I am enough, just as I am right now.",
      "I have the power to change my thoughts.",
      "I am deserving of happiness and joy.",
      "I choose to be gentle with myself.",
      "I am capable of healing and growth.",
      "I trust that everything happens for a reason.",
      "I am worthy of success and abundance.",
      "I choose to let go of what doesn't serve me.",
      "I am brave enough to be vulnerable.",
      "I trust in my ability to make good decisions.",
      "I am deserving of rest and relaxation.",
      "I choose to celebrate my small victories.",
      "I am worthy of healthy relationships.",
      "I trust that I am exactly where I need to be.",
      "I am capable of creating the life I want.",
      "I choose to be patient with my progress.",
      "I am deserving of love, especially from myself.",
      "I trust in my ability to navigate uncertainty.",
      "I am worthy of taking care of my needs.",
      "I choose to believe in my potential.",
      "I am enough, and I always have been.",
      "I trust that my best is always enough."
    ];
    
    let currentIndex = 0;
    let autoPlayInterval = null;
    let favorites = JSON.parse(localStorage.getItem('me-affirmation-favorites') || '[]');
    
    const affirmationText = document.getElementById('affirmationText');
    const counter = document.getElementById('counter');
    const nextBtn = document.getElementById('next');
    const autoBtn = document.getElementById('auto');
    const stopBtn = document.getElementById('stop');
    const favoriteBtn = document.getElementById('favorite');
    const favoritesSection = document.getElementById('favoritesSection');
    const favoritesList = document.getElementById('favoritesList');
    
    function updateCounter() {
      counter.textContent = `Affirmation ${currentIndex + 1} of ${affirmations.length}`;
    }
    
    function showAffirmation(index = null) {
      if (index !== null) {
        currentIndex = index;
      }
      
      // Fade out
      affirmationText.classList.remove('show');
      
      setTimeout(() => {
        affirmationText.textContent = affirmations[currentIndex];
        updateCounter();
        
        // Fade in
        affirmationText.classList.add('show');
      }, 300);
    }
    
    function nextAffirmation() {
      currentIndex = (currentIndex + 1) % affirmations.length;
      showAffirmation();
    }
    
    function startAutoPlay() {
      if (autoPlayInterval) return;
      
      autoBtn.textContent = 'Auto Playing...';
      autoBtn.style.background = 'linear-gradient(135deg, #22c55e 0%, #16a34a 100%)';
      stopBtn.style.display = 'inline-block';
      
      autoPlayInterval = setInterval(() => {
        nextAffirmation();
      }, 4000);
    }
    
    function stopAutoPlay() {
      if (autoPlayInterval) {
        clearInterval(autoPlayInterval);
        autoPlayInterval = null;
      }
      
      autoBtn.textContent = 'Auto Play';
      autoBtn.style.background = 'linear-gradient(135deg, #feca57 0%, #ff9ff3 100%)';
      stopBtn.style.display = 'none';
    }
    
    function toggleFavorite() {
      const currentAffirmation = affirmations[currentIndex];
      const favoriteIndex = favorites.indexOf(currentAffirmation);
      
      if (favoriteIndex === -1) {
        favorites.push(currentAffirmation);
        favoriteBtn.textContent = '♥ Favorited!';
        favoriteBtn.style.background = 'linear-gradient(135deg, #22c55e 0%, #16a34a 100%)';
        
        setTimeout(() => {
          favoriteBtn.textContent = '♥ Favorite';
          favoriteBtn.style.background = 'linear-gradient(135deg, #e056fd 0%, #f093fb 100%)';
        }, 1500);
      } else {
        favorites.splice(favoriteIndex, 1);
        favoriteBtn.textContent = 'Removed';
        favoriteBtn.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%)';
        
        setTimeout(() => {
          favoriteBtn.textContent = '♥ Favorite';
          favoriteBtn.style.background = 'linear-gradient(135deg, #e056fd 0%, #f093fb 100%)';
        }, 1500);
      }
      
      localStorage.setItem('me-affirmation-favorites', JSON.stringify(favorites));
      updateFavoritesList();
    }
    
    function updateFavoritesList() {
      if (favorites.length === 0) {
        favoritesSection.style.display = 'none';
        return;
      }
      
      favoritesSection.style.display = 'block';
      favoritesList.innerHTML = favorites.map(fav => 
        `<div class="favorite-item">${fav}</div>`
      ).join('');
    }
    
    // Event listeners
    nextBtn.addEventListener('click', nextAffirmation);
    autoBtn.addEventListener('click', startAutoPlay);
    stopBtn.addEventListener('click', stopAutoPlay);
    favoriteBtn.addEventListener('click', toggleFavorite);
    
    // Initialize
    showAffirmation(0);
    updateFavoritesList();
    stopBtn.style.display = 'none';
    
    // Show first affirmation with animation after a short delay
    setTimeout(() => {
      affirmationText.classList.add('show');
    }, 500);
  </script>
</body>
</html>


