document.getElementById('breathBtn').addEventListener('click', async ()=>{
  const circle = document.getElementById('circle');
  const phase = document.getElementById('phase');
  const steps = [['Inhale',4000], ['Hold',7000], ['Exhale',8000]];
  for (let i=0;i<4;i++){
    for (const [p,ms] of steps){
      phase.textContent = p; circle.className = 'circle '+p.toLowerCase();
      await new Promise(r=>setTimeout(r, ms));
    }
  }
  phase.textContent='Done'; circle.className='circle';
});

document.getElementById('groundBtn').addEventListener('click', async ()=>{
  const items = ['5 things you can see','4 things you can feel','3 things you can hear','2 things you can smell','1 thing you can taste'];
  const g = document.getElementById('grounding'); g.innerHTML='';
  for (const it of items){
    const d = document.createElement('div'); d.className='chip'; d.textContent = it; g.appendChild(d);
    await new Promise(r=>setTimeout(r,1600));
  }
});

const prompts = ['Write one thing you did well today.','Name someone who supports you.','What is one tiny step you can take right now?','What would you tell a friend in your shoes?','List 3 things you are grateful for.'];
function newPrompt(){ document.getElementById('prompts').innerHTML = '<li>'+prompts[Math.floor(Math.random()*prompts.length)]+'</li>'; }
document.getElementById('promptBtn').addEventListener('click', newPrompt);
newPrompt();

// Box breathing 4x4x4x4
document.getElementById('boxBtn').addEventListener('click', async ()=>{
  const el = document.getElementById('boxPhase');
  const seq = ['Inhale 4','Hold 4','Exhale 4','Hold 4'];
  for (let i=0;i<4;i++){
    for (const s of seq){ el.textContent = s; await new Promise(r=>setTimeout(r,1000)); }
  }
  el.textContent = 'Done';
});

// Body scan simple guide
document.getElementById('bodyBtn').addEventListener('click', async ()=>{
  const parts = ['Head','Face','Neck','Shoulders','Arms','Hands','Chest','Abdomen','Legs','Feet'];
  const c = document.getElementById('bodyScan'); c.innerHTML='';
  for (const p of parts){ const d=document.createElement('div'); d.textContent='Relax your '+p; c.appendChild(d); await new Promise(r=>setTimeout(r,1200)); }
});

// Progressive muscle relaxation
document.getElementById('pmrBtn').addEventListener('click', async ()=>{
  const groups = ['Hands','Forearms','Biceps','Shoulders','Face','Chest','Stomach','Thighs','Calves','Feet'];
  const c = document.getElementById('pmr'); c.innerHTML='';
  for (const g of groups){ const d=document.createElement('div'); d.textContent='Tense '+g+' for 5s... relax'; c.appendChild(d); await new Promise(r=>setTimeout(r,1500)); }
});

// Visualization
document.getElementById('visualBtn').addEventListener('click', ()=>{
  document.getElementById('visual').textContent = 'Close your eyes and picture a calm place: ocean waves, a quiet forest, or a warm sunrise. Breathe slowly and let your shoulders drop.';
});

// Gratitude
document.getElementById('gratitudeSave').addEventListener('click', ()=>{
  const txt = document.getElementById('gratitudeTxt').value.trim();
  if (!txt) return;
  localStorage.setItem('me-gratitude', txt);
  document.getElementById('gratitudeSaved').textContent = 'Saved locally. Revisit anytime.';
});

// Affirmations
const affirmations = ['I am enough.','I can handle what comes.','I deserve kindness.','This feeling will pass.','I am learning and growing.'];
document.getElementById('affirmBtn').addEventListener('click', ()=>{
  document.getElementById('affirmation').textContent = affirmations[Math.floor(Math.random()*affirmations.length)];
});

// Stretch
document.getElementById('stretchBtn').addEventListener('click', async ()=>{
  const steps = ['Neck: tilt left/right','Shoulders: roll 5x','Arms: reach up','Back: gentle twist','Legs: extend and flex'];
  const c = document.getElementById('stretch'); c.innerHTML='';
  for (const s of steps){ const d=document.createElement('div'); d.textContent=s; c.appendChild(d); await new Promise(r=>setTimeout(r,1100)); }
});