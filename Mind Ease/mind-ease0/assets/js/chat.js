// Chat logic (uses global window.me)
(function(){
  const contactsEl = document.getElementById('contacts');
  const msgsEl = document.getElementById('messages');
  const inputEl = document.getElementById('input');
  const sendBtn = document.getElementById('sendBtn');
  const recBtn = document.getElementById('recBtn');
  const callBtn = document.getElementById('callBtn');
  const peerNameEl = document.getElementById('peerName');

  let currentPeer = -1;
  let oldestId = Number.MAX_SAFE_INTEGER;
  let sendingAI = false;
  window.lastCounselor = window.lastCounselor || 0;

  function escapeHtml(s){ if(!s) return ''; return s.replace(/[&<>]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;'}[c])); }

  async function loadContacts(){
    const cacheKey = 'me-counselors';
    const cached = localStorage.getItem(cacheKey);
    if (cached) renderContacts(JSON.parse(cached));
    const r = await fetch('/php/api/list_counselors.php');
    const j = await r.json();
    if (!j.ok) return;
    localStorage.setItem(cacheKey, JSON.stringify(j));
    renderContacts(j);
  }
  function renderContacts(data){
    contactsEl.innerHTML = '';
    const ai = {id:-1, name: data.ai.name, specialization: data.ai.specialization, is_online:1};
    [ai, ...data.items].forEach(c=>{
      const li = el('li'); li.dataset.id = c.id;
      li.innerHTML = `<div><strong>${c.name}</strong><div class="muted">${c.specialization}</div></div>`;
      li.onclick = ()=>{ currentPeer = c.id; oldestId = Number.MAX_SAFE_INTEGER; peerNameEl.textContent = c.name; msgsEl.innerHTML=''; loadMore(); };
      contactsEl.appendChild(li);
    });
  }

  async function loadMore(){
    const withId = currentPeer;
    const before = oldestId;
    const r = await fetch(`/php/api/fetch_messages.php?with=${withId}&before=${before}`);
    const j = await r.json();
    if (!j.ok) return;
    addMessages(j.items);
    if (j.items.length) oldestId = j.items[0].id;
  }

  function addMessages(items){
    const atBottom = msgsEl.scrollTop <= 10;
    items.forEach(m=>{
      const cls = m.sender_id === window.me ? 'me' : (m.msg_type==='system' ? 'sys': 'them');
      const b = el('div','bubble '+cls);
      if (m.msg_type === 'audio' && m.file_path) {
        b.innerHTML = `<audio controls preload="metadata" src="/uploads/voices/${m.file_path}"></audio><small>${new Date(m.created_at).toLocaleString()}</small>`;
      } else {
        b.innerHTML = `<div>${escapeHtml(m.text)}</div><small>${new Date(m.created_at).toLocaleString()}</small>`;
      }
      msgsEl.prepend(b);
    });
    if (atBottom) msgsEl.scrollTop = 0;
  }

  msgsEl.addEventListener('scroll', ()=> { if (msgsEl.scrollTop > -20) loadMore(); });

  sendBtn.addEventListener('click', async ()=>{
    const t = inputEl.value.trim(); if (!t) return;
    inputEl.value = '';
    if (currentPeer === -1) {
      if (sendingAI) return;
      sendingAI = true; sendBtn.disabled = true;
      const fd = new FormData(); fd.append('text', t); fd.append('counselor_id', window.lastCounselor || 0);
      await fetch('/php/api/ai_chat.php', {method:'POST', body: fd});
      sendingAI = false; sendBtn.disabled = false; loadMore(); beep(); notify('AI replied','Check the chat');
    } else {
      const fd = new FormData(); fd.append('to', currentPeer); fd.append('type', 'text'); fd.append('text', t);
      await fetch('/php/api/send_message.php', {method:'POST', body: fd});
      loadMore(); beep(); window.lastCounselor = currentPeer;
    }
  });

  // voice record handlers
  recBtn.addEventListener('mousedown', ()=> window.startRec && window.startRec());
  recBtn.addEventListener('mouseup', ()=> window.stopRec && window.stopRec());

  callBtn.addEventListener('click', async ()=>{
    if (!currentPeer || currentPeer<=0) { alert('Select a counselor first'); return; }
    const note = prompt('Optional note')||'';
    const fd = new FormData(); fd.append('counselor_id', currentPeer); fd.append('note', note);
    await fetch('/php/api/call_request.php', {method:'POST', body: fd});
    notify('Call request sent','We have notified your counselor.');
  });

  // poll and keep online
  setInterval(()=>{ fetch('/php/api/ping.php'); if (currentPeer !== null) loadMore(); }, 500);

  // boot
  loadContacts();
  currentPeer = -1;
  loadMore();
})();
