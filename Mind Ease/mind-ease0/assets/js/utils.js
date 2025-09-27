// Simple utilities (no module)
function notify(title, body){
  try{
    if (Notification.permission==='granted') new Notification(title,{body});
    else if (Notification.permission!=='denied') {
      Notification.requestPermission().then(p=>{ if(p==='granted') new Notification(title,{body}); });
    }
  }catch(e){}
}
function beep(){
  try{
    const ctx = new (window.AudioContext||window.webkitAudioContext)();
    const o = ctx.createOscillator(); const g = ctx.createGain();
    o.connect(g); g.connect(ctx.destination); o.frequency.value=660; g.gain.value=0.03;
    o.start(); setTimeout(()=>{ o.stop(); ctx.close(); }, 160);
  }catch(e){}
}
function $$(sel){ return document.querySelector(sel); }
function el(tag,cls){ const e=document.createElement(tag); if(cls) e.className=cls; return e; }
