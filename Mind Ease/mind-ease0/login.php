<?php require_once __DIR__.'/php/config.php'; if (session_status()===PHP_SESSION_NONE) session_start(); if (isset($_SESSION['uid'])) { $r = $_SESSION['role'] ?? 'student'; if ($r==='counselor') { header('Location: counselor.php'); } else { header('Location: chat.php'); } exit; } ?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login — School Support Chat</title>
  <link rel="stylesheet" href="<?= $cssHref ?>">
  <script src="assets/js/theme.js"></script>
  <script>
    // Inherit theme from localStorage instead of forcing light
    (function(){
      try {
        const savedTheme = localStorage.getItem('mind-ease-theme') || localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
      } catch(e) {
        document.documentElement.setAttribute('data-theme', 'light');
      }
    })();
  </script>
  <style>
    :root {
      --bg-gradient-light: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --bg-gradient-dark: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
      --container-bg-light: rgba(255,255,255,0.1);
      --container-bg-dark: rgba(0,0,0,0.3);
      --text-light: #333;
      --text-dark: #fff;
      --input-bg-light: rgba(255,255,255,0.9);
      --input-bg-dark: rgba(255,255,255,0.1);
      --border-light: rgba(0,0,0,0.2);
      --border-dark: rgba(255,255,255,0.3);
    }

    [data-theme="dark"] {
      --bg-gradient: var(--bg-gradient-dark);
      --container-bg: var(--container-bg-dark);
      --text-color: var(--text-dark);
      --input-bg: var(--input-bg-dark);
      --border-color: var(--border-dark);
    }

    [data-theme="light"] {
      --bg-gradient: var(--bg-gradient-light);
      --container-bg: var(--container-bg-light);
      --text-color: var(--text-light);
      --input-bg: var(--input-bg-light);
      --border-color: var(--border-light);
    }

    body {
      background: var(--bg-gradient);
      color: var(--text-color);
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }
    
    .theme-toggle {
      position: fixed;
      top: 20px;
      right: 20px;
      background: var(--container-bg);
      border: 1px solid var(--border-color);
      color: var(--text-color);
      border-radius: 50%;
      width: 50px;
      height: 50px;
      font-size: 20px;
      cursor: pointer;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .theme-toggle:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    
    .auth-container {
      max-width: 400px;
      margin: 20px;
      background: var(--container-bg);
      backdrop-filter: blur(10px);
      border: 1px solid var(--border-color);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.3);
      position: relative;
      transition: all 0.3s ease;
    }
    
    .tab-container {
      display: flex;
      margin-bottom: 30px;
      background: var(--container-bg);
      border-radius: 10px;
      padding: 5px;
      border: 1px solid var(--border-color);
    }
    
    .tab {
      flex: 1;
      padding: 12px;
      text-align: center;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-weight: 500;
      color: var(--text-color);
    }
    
    .tab.active {
      background: var(--bg-gradient);
      color: white;
    }
    
    .tab:not(.active):hover {
      background: var(--container-bg);
      color: var(--text-color);
    }
    
    .form-container {
      display: none;
    }
    
    .form-container.active {
      display: block;
      animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: var(--text-color);
      font-size: 14px;
      text-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
    
    .form-group input {
      width: 100%;
      padding: 12px;
      border: 2px solid var(--border-color);
      border-radius: 8px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: var(--input-bg);
      color: var(--text-color);
      box-sizing: border-box;
    }
    
    .form-group select {
      width: 100%;
      padding: 12px;
      border: 2px solid var(--border-color);
      border-radius: 8px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: var(--input-bg);
      color: var(--text-color);
      box-sizing: border-box;
      cursor: pointer;
    }
    
    .form-group input::placeholder {
      color: rgba(0,0,0,0.5);
    }

    [data-theme="dark"] .form-group input::placeholder {
      color: rgba(255,255,255,0.5);
    }
    
    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
      transform: translateY(-1px);
    }
    
    .submit-btn {
      width: 100%;
      padding: 12px;
      background: var(--bg-gradient);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .submit-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
      transform: none;
    }
    
    .error-message {
      background: rgba(255, 0, 0, 0.1);
      color: #ff3333;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      display: none;
      border: 1px solid rgba(255, 0, 0, 0.3);
      font-weight: 500;
    }
    
    .success-message {
      background: rgba(0, 255, 0, 0.1);
      color: #00cc00;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      display: none;
      border: 1px solid rgba(0, 255, 0, 0.3);
      font-weight: 500;
    }
    .auth-container{
      width: 500px;
    }

    /* Privacy Modal */
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.45); display: none; align-items: center; justify-content: center; z-index: 1100; }
    .modal { background: #fff; color: #111; width: 90%; max-width: 520px; border-radius: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.25); overflow: hidden; }
    [data-theme="dark"] .modal { background: #1f2937; color: #f9fafb; }
    .modal-header { padding: 16px 20px; background: var(--bg-gradient); color: #fff; font-weight: 700; }
    .modal-body { padding: 18px 20px; font-size: 15px; line-height: 1.6; }
    .modal-actions { display: flex; gap: 10px; justify-content: flex-end; padding: 12px 20px 20px; }
    .btn { padding: 10px 14px; border-radius: 8px; border: 0; cursor: pointer; font-weight: 600; }
    .btn-primary { background: #6366f1; color: #fff; }
    .btn-outline { background: transparent; color: inherit; border: 1px solid var(--border-color); }

    /* Dark mode specific adjustments */
    [data-theme="dark"] .auth-container {
      box-shadow: 0 8px 32px rgba(0,0,0,0.5);
    }

    [data-theme="dark"] .form-group label {
      text-shadow: 0 1px 2px rgba(0,0,0,0.3);
    }

    [data-theme="light"] .form-group label {
      text-shadow: 0 1px 2px rgba(255,255,255,0.5);
    }
    
    /* Fix select dropdown visibility in dark mode */
    [data-theme="dark"] .form-group select option {
      background-color: #1a202c !important;
      color: #e2e8f0 !important;
      padding: 8px;
    }
    
    [data-theme="light"] .form-group select option {
      background-color: #ffffff !important;
      color: #1a202c !important;
      padding: 8px;
    }
    
    /* Additional styling for select dropdown */
    .form-group select option:hover {
      background-color: #667eea !important;
      color: white !important;
    }
    
    /* Ensure select dropdown background is properly set */
    .form-group select {
      background-color: var(--input-bg);
    }
    
    /* Ensure select dropdown is visible but remove native arrow (we draw our own) */
    .form-group select {
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
    }
    
    /* Custom select styling for better visibility */
    .form-group select:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
      transform: translateY(-1px);
    }
    
    /* Additional select styling for cross-browser compatibility */
    .form-group select {
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 12px center;
      background-size: 16px;
      padding-right: 40px;
    }
    /* Hide native arrow in old IE/Edge */
    select::-ms-expand { display: none; }
    
    /* Ensure dropdown arrow is visible in both themes */
    [data-theme="dark"] .form-group select {
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23e2e8f0' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
    }
    
    [data-theme="light"] .form-group select {
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231a202c' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
    }

    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
      body.auth {
        padding: 2vh 1rem;
        align-items: flex-start;
        justify-content: center;
      }
      
      .auth-container {
        width: 100%;
        max-width: 100%;
        margin: 10px;
        padding: 20px;
      }
      
      .tab-container {
        margin-bottom: 20px;
      }
      
      .tab {
        padding: 15px;
        font-size: 16px;
      }
      
      .form-group {
        margin-bottom: 18px;
      }
      
      .form-group label {
        font-size: 16px;
        margin-bottom: 10px;
      }
      
      .form-group input,
      .form-group select {
        padding: 15px;
        font-size: 16px;
        border-radius: 10px;
      }
      
      .submit-btn {
        padding: 15px;
        font-size: 16px;
        border-radius: 10px;
      }
      
      .theme-toggle {
        width: 45px;
        height: 45px;
        font-size: 18px;
        top: 15px;
        right: 15px;
      }
      
      .helper {
        font-size: 16px;
        margin-top: 15px;
      }
      
      .modal {
        width: 95%;
        max-width: 95%;
        margin: 0 10px;
      }
      
      .modal-body {
        font-size: 16px;
        padding: 20px;
      }
    }
    
    /* Small mobile devices */
    @media (max-width: 480px) {
      .auth-container {
        margin: 5px;
        padding: 15px;
      }
      
      .tab {
        padding: 12px;
        font-size: 14px;
      }
      
      .form-group input,
      .form-group select {
        padding: 12px;
        font-size: 16px;
      }
    }
  </style>
</head>
<body class="auth">
  <button class="theme-toggle" id="themeToggle" title="Toggle Dark/Light Mode">🌓</button>
  
  <div class="auth-container">
    <div class="tab-container">
      <div class="tab active" data-tab="login">Login</div>
      <div class="tab" data-tab="signup">Sign Up</div>
    </div>
    
    <!-- Login Form -->
    <div class="form-container active" id="loginForm">
      <div class="error-message" id="loginError"></div>
      <form id="loginFormElement">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" required placeholder="Enter your username">
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="password-input-container" style="position: relative;">
            <input type="password" name="password" id="loginPassword" required placeholder="Enter your password">
            <button type="button" class="password-toggle" onclick="togglePassword('loginPassword', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-color);" aria-label="Show password"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
          </div>
        </div>
        <button type="submit" class="submit-btn" id="loginBtn">Log in</button>
      </form>
    </div>
    
    <!-- Signup Form -->
    <div class="form-container" id="signupForm">
      <div class="error-message" id="signupError"></div>
      <div class="success-message" id="signupSuccess"></div>
      <form id="signupFormElement">
        <input type="hidden" name="role" value="student">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" required pattern="[a-zA-Z0-9_]{3,20}" title="3-20 characters, letters, numbers, and underscores only" placeholder="Choose a username">
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="password-input-container" style="position: relative;">
            <input type="password" name="password" id="signupPassword" required minlength="6" placeholder="Choose a password (min 6 characters)">
            <button type="button" class="password-toggle" onclick="togglePassword('signupPassword', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-color);" aria-label="Show password"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
          </div>
        </div>
        <div class="form-group">
          <label>Age</label>
          <input type="number" name="age" max="18" required placeholder="Enter your age">
        </div>
        <div class="form-group">
          <label>Gender</label>
          <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
          </select>
        </div>
        <button type="submit" class="submit-btn" id="signupBtn">Sign Up</button>
      </form>
      <div class="helper" style="text-align:center; margin-top:10px; font-size:14px;">
        <span>Are you a counselor?</span> <a href="counselor_signup.php" style="text-decoration: underline;">Register here</a>
      </div>
    </div>
    <!-- Student Privacy Modal -->
    <div class="modal-overlay" id="privacyModal" aria-hidden="true">
      <div class="modal" role="dialog" aria-modal="true" aria-labelledby="privacyModalTitle">
        <div class="modal-header" id="privacyModalTitle">Privacy Reminder</div>
        <div class="modal-body">
          If you are concerned about your privacy, we recommend that you do not include your name here.
        </div>
        <div class="modal-actions">
          <button type="button" class="btn btn-outline" id="privacyLaterBtn">Got it</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Password toggle functionality
    function togglePassword(inputId, button) {
      const input = document.getElementById(inputId);
      const eye = "<svg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z'/><circle cx='12' cy='12' r='3'/></svg>";
      const eyeOff = "<svg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z'/><circle cx='12' cy='12' r='3'/><line x1='1' y1='1' x2='23' y2='23'/></svg>";
      if (input.type === 'password') {
        input.type = 'text';
        if (button) { button.innerHTML = eyeOff; button.setAttribute('aria-label','Hide password'); }
      } else {
        input.type = 'password';
        if (button) { button.innerHTML = eye; button.setAttribute('aria-label','Show password'); }
      }
    }

    // Tab switching functionality
    const tabs = document.querySelectorAll('.tab');
    const forms = document.querySelectorAll('.form-container');
    
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        const targetTab = tab.dataset.tab;
        
        // Update active tab
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        
        // Update active form
        forms.forEach(form => {
          form.classList.remove('active');
          if (form.id === targetTab + 'Form') {
            form.classList.add('active');
          }
        });

        // When switching to Sign Up, maybe show privacy modal for students
        if (targetTab === 'signup') maybeShowPrivacyModal();
      });
    });

    // No role selection on this page; default role=student (hidden input)

    // Counselor signup is on a separate page; no role dropdown here.

    // Student privacy modal (one-time per page view)
    const privacyModal = document.getElementById('privacyModal');
    const privacyOkBtn = document.getElementById('privacyOkBtn');
    const privacyLaterBtn = document.getElementById('privacyLaterBtn');
    let privacyModalShown = false;

    function openPrivacyModal() {
      if (!privacyModal) return;
      privacyModal.style.display = 'flex';
      privacyModal.setAttribute('aria-hidden', 'false');
    }
    function closePrivacyModal() {
      if (!privacyModal) return;
      privacyModal.style.display = 'none';
      privacyModal.setAttribute('aria-hidden', 'true');
    }
    function maybeShowPrivacyModal() {
      if (privacyModalShown) return;
      // Show when Sign Up form is active (this page is student signup)
      const signupActive = document.getElementById('signupForm').classList.contains('active');
      if (signupActive) {
        openPrivacyModal();
        privacyModalShown = true;
      }
    }
    // Close handlers
    if (privacyOkBtn) privacyOkBtn.addEventListener('click', closePrivacyModal);
    if (privacyLaterBtn) privacyLaterBtn.addEventListener('click', closePrivacyModal);
    if (privacyModal) privacyModal.addEventListener('click', (e) => { if (e.target === privacyModal) closePrivacyModal(); });

    // No role change listener needed

    // Show modal when clicking/focusing the signup username field (students only)
    const signupUsernameInput = document.querySelector('#signupFormElement input[name="username"]');
    if (signupUsernameInput) {
      const onUsernameFocus = () => {
        if (!privacyModalShown) {
          const signupActive = document.getElementById('signupForm').classList.contains('active');
          if (signupActive) {
            openPrivacyModal();
            privacyModalShown = true;
          }
        }
      };
      signupUsernameInput.addEventListener('focus', onUsernameFocus);
      signupUsernameInput.addEventListener('click', onUsernameFocus);
    }

    // Form submission handling
    document.getElementById('loginFormElement').addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(e.target);
      const loginBtn = document.getElementById('loginBtn');
      const errorDiv = document.getElementById('loginError');
      
      loginBtn.disabled = true;
      loginBtn.textContent = 'Logging in...';
      errorDiv.style.display = 'none';
      
      try {
        const response = await fetch('php/api/auth_login.php', {
          method: 'POST',
          body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
          window.location.href = result.redirect || 'chat.php';
        } else {
          errorDiv.textContent = result.message || 'Login failed';
          errorDiv.style.display = 'block';
        }
      } catch (error) {
        errorDiv.textContent = 'Network error. Please try again.';
        errorDiv.style.display = 'block';
      } finally {
        loginBtn.disabled = false;
        loginBtn.textContent = 'Log in';
      }
    });

    document.getElementById('signupFormElement').addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(e.target);
      const signupBtn = document.getElementById('signupBtn');
      const errorDiv = document.getElementById('signupError');
      const successDiv = document.getElementById('signupSuccess');
      
      signupBtn.disabled = true;
      signupBtn.textContent = 'Creating Account...';
      errorDiv.style.display = 'none';
      successDiv.style.display = 'none';
      
      try {
        const response = await fetch('php/api/auth_signup.php', {
          method: 'POST',
          body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
          window.location.href = result.redirect || 'login.php';
        } else {
          errorDiv.textContent = result.message || 'Signup failed';
          errorDiv.style.display = 'block';
        }
      } catch (error) {
        errorDiv.textContent = 'Network error. Please try again.';
        errorDiv.style.display = 'block';
      } finally {
        signupBtn.disabled = false;
        signupBtn.textContent = 'Sign Up';
      }
    });
  </script>
</body>
</html>
