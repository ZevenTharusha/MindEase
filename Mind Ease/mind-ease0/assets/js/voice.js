// MediaRecorder voice messages (no module)
let mediaRec = null, chunks = [];
async function startRec(){
  const mime = MediaRecorder.isTypeSupported('audio/webm') ? 'audio/webm' : 'audio/mp4';
  const stream = await navigator.mediaDevices.getUserMedia({audio:true});
  mediaRec = new MediaRecorder(stream, {mimeType: mime, audioBitsPerSecond:128000});
  chunks = [];
  mediaRec.ondataavailable = e => { if (e.data.size) chunks.push(e.data); };
  mediaRec.onstop = () => {
    const blob = new Blob(chunks, {type: mime});
    window.dispatchEvent(new CustomEvent('voice-ready', {detail:{blob,mime}}));
  };
  mediaRec.start();
}
function stopRec(){
  if (mediaRec) {
    mediaRec.stop();
    try { mediaRec.stream.getTracks().forEach(t=>t.stop()); } catch(e){}
  }
}
window.startRec = startRec; window.stopRec = stopRec;
