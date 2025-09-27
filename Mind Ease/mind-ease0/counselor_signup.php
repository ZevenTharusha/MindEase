<?php require_once __DIR__.'/php/config.php'; if (session_status()===PHP_SESSION_NONE) session_start(); if (isset($_SESSION['uid'])) { $r = $_SESSION['role'] ?? 'student'; if ($r==='counselor') { header('Location: counselor.php'); } else { header('Location: chat.php'); } exit; } ?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Counselor Registration — Mind Ease</title>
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
    
    .form-container { display: block; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-color); font-size: 14px; text-shadow: 0 1px 2px rgba(0,0,0,0.1); }
    .form-group input { width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: var(--input-bg); color: var(--text-color); box-sizing: border-box; }
    .form-group select { width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: var(--input-bg); color: var(--text-color); box-sizing: border-box; cursor: pointer; }
    .form-group input::placeholder { color: rgba(0,0,0,0.5); }
    [data-theme="dark"] .form-group input::placeholder { color: rgba(255,255,255,0.5); }
    .form-group input:focus, .form-group select:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2); transform: translateY(-1px); }
    .password-input-container { position: relative; }
    .password-toggle { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 18px; color: var(--text-color); }
    .submit-btn { width: 100%; padding: 12px; background: var(--bg-gradient); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 0.5px; }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4); }
    .submit-btn:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
    .error-message{ background: rgba(255, 0, 0, 0.1); color: #ff3333; padding: 12px; border-radius: 8px; margin-bottom: 20px; display: none; border: 1px solid rgba(255, 0, 0, 0.3); font-weight: 500; }
    .success-message{ background: rgba(0, 255, 0, 0.1); color: #00cc00; padding: 12px; border-radius: 8px; margin-bottom: 20px; display: none; border: 1px solid rgba(0, 255, 0, 0.3); font-weight: 500; }
    .auth-container{ width: 500px; }
    /* Fix select dropdown visibility in dark mode */
    [data-theme="dark"] .form-group select option { background-color: #1a202c !important; color: #e2e8f0 !important; padding: 8px; }
    [data-theme="light"] .form-group select option { background-color: #ffffff !important; color: #1a202c !important; padding: 8px; }
    .form-group select option:hover { background-color: #667eea !important; color: white !important; }
    .form-group select { background-color: var(--input-bg); }
    .form-group select { appearance: none; -webkit-appearance: none; -moz-appearance: none; }
    select::-ms-expand { display: none; }
    .form-group select:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2); transform: translateY(-1px); }
    .form-group select { background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 12px center; background-size: 16px; padding-right: 40px; }
    [data-theme="dark"] .form-group select { background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23e2e8f0' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e"); }
    [data-theme="light"] .form-group select { background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231a202c' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e"); }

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
      
      .subtitle {
        font-size: 16px;
        margin-bottom: 20px;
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
      <a class="tab" href="login.php">Login</a>
      <span class="tab active">Sign Up</span>
    </div>
    <div class="subtitle">Join our team of professional counselors to help students</div>
    <div class="error-message" id="signupError" style="display:none"></div>
    <div class="success-message" id="signupSuccess" style="display:none"></div>
    <form id="counselorSignupForm">
      <input type="hidden" name="role" value="counselor">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required pattern="[a-zA-Z0-9_]{3,20}" placeholder="Choose a username">
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" required placeholder="Enter your email">
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="password-input-container">
          <input type="password" name="password" id="cSignupPassword" required minlength="6" placeholder="Choose a password (min 6 characters)">
          <button type="button" class="password-toggle" onclick="togglePassword('cSignupPassword', this)" aria-label="Show password" style="color: var(--text-color);"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
        </div>
      </div>
      <div class="form-group">
        <label>Age</label>
        <input type="number" name="age" min="18" max="120" required placeholder="Enter your age">
      </div>
      <div class="form-group">
        <label>Gender</label>
        <select name="gender" required>
          <option value="">Select Gender</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>
      </div>
      <div class="form-group">
        <label>Access Code</label>
        <input type="text" name="access_code" required placeholder="Enter counselor access code">
      </div>
      <button type="submit" class="submit-btn" id="signupBtn">Register as Counselor</button>
    </form>
    <div class="helper">
      Counselor already? <a href="login.php">Back to Login</a>
    </div>
  </div>

  <script>
    function togglePassword(id, btn){
      const inp = document.getElementById(id);
      if (!inp) return;
      const eye = "<svg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z'/><circle cx='12' cy='12' r='3'/></svg>";
      const eyeOff = "<svg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z'/><circle cx='12' cy='12' r='3'/><line x1='1' y1='1' x2='23' y2='23'/></svg>";
      const showing = inp.type === 'text';
      inp.type = showing ? 'password' : 'text';
      if (btn) {
        btn.innerHTML = showing ? eye : eyeOff;
        btn.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
      }
    }
    // Submit
    const form = document.getElementById('counselorSignupForm');
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = document.getElementById('signupBtn');
      const err = document.getElementById('signupError');
      const ok = document.getElementById('signupSuccess');
      err.style.display='none'; ok.style.display='none';
      btn.disabled=true; btn.textContent='Creating Account...';
      try {
        const res = await fetch('php/api/auth_signup.php', { method: 'POST', body: new FormData(form) });
        const j = await res.json();
        if (j.success) {
          window.location.href = j.redirect || 'counselor.php';
        } else {
          err.textContent = j.message || 'Signup failed'; err.style.display='block';
        }
      } catch (ex) {
        err.textContent='Network error. Please try again.'; err.style.display='block';
      } finally {
        btn.disabled=false; btn.textContent='Register as Counselor';
      }
    });
  </script>
</body>
</html>
