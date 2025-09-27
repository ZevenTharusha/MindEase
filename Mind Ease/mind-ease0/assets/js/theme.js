(function(){
  const THEME_KEY = 'mind-ease-theme';
  
  function initTheme(){
    // Prefer new key; fallback to legacy 'theme' key for backward-compatibility
    const pref = localStorage.getItem(THEME_KEY) || localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', pref);
    
    // Also update any existing toggle buttons to show correct state
    updateToggleButtons(pref);
  }
  
  function toggleTheme(){
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    const newTheme = current === 'dark' ? 'light' : 'dark';
    
    document.documentElement.setAttribute('data-theme', newTheme);
    // Persist to both new and legacy keys for compatibility across pages
    localStorage.setItem(THEME_KEY, newTheme);
    localStorage.setItem('theme', newTheme);
    
    // Update toggle button states
    updateToggleButtons(newTheme);
    
    // Trigger a custom event for any components that need to react to theme changes
    window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: newTheme } }));
  }
  
  function updateToggleButtons(theme) {
    // Update all theme toggle buttons on the page
    const toggleButtons = document.querySelectorAll('#modeToggle, .theme-toggle');
    
    toggleButtons.forEach(btn => {
      if (btn) {
        btn.title = theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
        // Update button icon: moon for light mode (to switch to dark), sun for dark mode (to switch to light)
        const newIcon = theme === 'dark' ? '☀️' : '🌙';
        btn.innerHTML = newIcon;
      }
    });
  }
  
  // Initialize theme immediately (before DOMContentLoaded to prevent flash)
  initTheme();
  
  // Set up event listeners when DOM is ready
  document.addEventListener('DOMContentLoaded', ()=>{
    // Find all possible toggle buttons and attach listeners
    const toggleButtons = document.querySelectorAll('#modeToggle, .theme-toggle');
    toggleButtons.forEach(btn => {
      if (btn && !btn.hasAttribute('data-theme-listener')) {
        btn.addEventListener('click', toggleTheme);
        btn.setAttribute('data-theme-listener', 'true');
      }
    });
    
    // Re-initialize theme to ensure proper state
    initTheme();
    
    // Force update buttons multiple times to ensure they update
    setTimeout(() => {
      const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
      updateToggleButtons(currentTheme);
    }, 50);
    
    setTimeout(() => {
      const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
      updateToggleButtons(currentTheme);
    }, 200);
    
    setTimeout(() => {
      const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
      updateToggleButtons(currentTheme);
    }, 500);
  });
  
  // Also listen for when new content is dynamically added
  const observer = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
      mutation.addedNodes.forEach((node) => {
        if (node.nodeType === 1) { // Element node
          const toggleButtons = node.querySelectorAll ? node.querySelectorAll('#modeToggle, .theme-toggle') : [];
          toggleButtons.forEach(btn => {
            if (btn && !btn.hasAttribute('data-theme-listener')) {
              btn.addEventListener('click', toggleTheme);
              btn.setAttribute('data-theme-listener', 'true');
            }
          });
        }
      });
    });
  });
  
  // Start observing
  if (document.body) {
    observer.observe(document.body, { childList: true, subtree: true });
  } else {
    document.addEventListener('DOMContentLoaded', () => {
      observer.observe(document.body, { childList: true, subtree: true });
    });
  }
  
  // Make functions globally available
  window.toggleTheme = toggleTheme;
  window.initTheme = initTheme;
  
  // Handle page visibility changes to ensure theme consistency
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) {
      initTheme();
    }
  });
  
})();
