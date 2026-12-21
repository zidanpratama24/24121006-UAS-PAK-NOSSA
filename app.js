(() => {
'use strict';
const $=s=>document.querySelector(s), form=$('#chatForm'), input=$('#messageInput'), messages=$('#chatMessages'), send=$('#sendButton'), welcome=$('#welcome');
const historyKey='cerdasai-history-v1', profileKey='cerdasai-profile-v1';
const modes={tanya:'Tanya AI',ringkas:'Ringkas materi',kuis:'Latihan soal',rencana:'Rencana belajar'};
let mode='tanya', history=[];
function esc(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function saveHistory(){try{localStorage.setItem(historyKey,JSON.stringify(history.slice(-50)));}catch(_){}}
function addMessage(role,content,demo=false,save=true){
 const el=document.createElement('article');el.className=`message ${role}`;
 el.innerHTML=`<div class="message-avatar">${role==='assistant'?'✳':'M'}</div><div class="message-content"><span class="message-label">${role==='assistant'?'CERDASAI':'KAMU'}</span><div class="message-text">${esc(content)}</div>${demo?'<span class="demo-label">MODE DEMO · BUKAN HASIL GENERASI AI</span>':''}</div>`;
 messages.appendChild(el);el.scrollIntoView({behavior:'smooth',block:'nearest'});
 if(save){history.push({role,content,demo});saveHistory();}
}
function chooseMode(next){mode=modes[next]?next:'tanya';$('#modeTitle').textContent=modes[mode];document.querySelectorAll('.nav-item').forEach(b=>b.classList.toggle('active',b.dataset.mode===mode));
 input.placeholder={tanya:'Tanyakan sesuatu atau tempel materi kuliahmu...',ringkas:'Tempel materi yang ingin diringkas...',kuis:'Tulis topik dan jumlah soal yang kamu inginkan...',rencana:'Tulis mata pelajaran, target, dan waktu belajarmu...'}[mode];}
function profile(){return {program:$('#programInput').value.trim(),semester:$('#semesterInput').value.trim(),goal:$('#goalInput').value.trim()};}
function loadProfile(){try{const p=JSON.parse(localStorage.getItem(profileKey)||'{}');$('#programInput').value=p.program||'';$('#semesterInput').value=p.semester||'';$('#goalInput').value=p.goal||'';}catch(_){localStorage.removeItem(profileKey);}}
$('#saveProfile').addEventListener('click',()=>{try{localStorage.setItem(profileKey,JSON.stringify(profile()));$('#profileNote').textContent='✓ Profil berhasil disimpan.';}catch(_){$('#profileNote').textContent='Browser tidak dapat menyimpan profil.';}});
async function health(){try{const r=await fetch('index.php?api=health');const d=await r.json();$('#connection').classList.add('connected');$('#connectionText').textContent=d.mode==='ai'?'AI terhubung':'Server aktif · Demo';}catch(_){$('#connectionText').textContent='Server tidak terhubung';}}
async function ask(text){
 addMessage('user',text);welcome.hidden=true;send.disabled=true;send.querySelector('span').textContent='Memproses';
 const typing=document.createElement('div');typing.className='typing-indicator';typing.textContent='✳ CerdasAI sedang menyusun jawaban...';messages.appendChild(typing);
 try{const r=await fetch('index.php?api=chat',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({message:text,mode,profile:profile()})});const d=await r.json();typing.remove();if(!r.ok)throw new Error(d.error||'Permintaan gagal.');addMessage('assistant',d.answer,!!d.demo);}
 catch(e){typing.remove();addMessage('assistant',`Maaf, terjadi kendala: ${e.message}\n\nPeriksa koneksi, konfigurasi API, dan pengaturan PHP cURL.`);}
 finally{send.disabled=false;send.querySelector('span').textContent='Kirim';input.focus();}
}
form.addEventListener('submit',e=>{e.preventDefault();const text=input.value.trim();if(!text||send.disabled)return;input.value='';input.style.height='auto';ask(text);});
input.addEventListener('input',()=>{input.style.height='auto';input.style.height=Math.min(input.scrollHeight,170)+'px';});
input.addEventListener('keydown',e=>{if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();form.requestSubmit();}});
document.querySelectorAll('.nav-item').forEach(b=>b.addEventListener('click',()=>{chooseMode(b.dataset.mode);$('#sidebar').classList.remove('open');}));
document.querySelectorAll('.feature-card').forEach(b=>b.addEventListener('click',()=>{if(b.dataset.mode)chooseMode(b.dataset.mode);input.value=b.dataset.prompt||'';input.focus();input.style.height='auto';input.style.height=Math.min(input.scrollHeight,170)+'px';}));
$('#newChat').addEventListener('click',()=>{messages.innerHTML='';history=[];localStorage.removeItem(historyKey);welcome.hidden=false;chooseMode('tanya');$('#sidebar').classList.remove('open');});
$('#clearHistory').addEventListener('click',()=>{if(history.length&&confirm('Hapus seluruh riwayat percakapan di browser ini?')){history=[];messages.innerHTML='';localStorage.removeItem(historyKey);welcome.hidden=false;}});
$('#mobileMenu').addEventListener('click',()=>$('#sidebar').classList.toggle('open'));
function restore(){try{const saved=JSON.parse(localStorage.getItem(historyKey)||'[]');if(!Array.isArray(saved))return;history=saved.filter(x=>x&&['user','assistant'].includes(x.role)&&typeof x.content==='string').slice(-50);history.forEach(x=>addMessage(x.role,x.content,!!x.demo,false));if(history.length)welcome.hidden=true;}catch(_){localStorage.removeItem(historyKey);}}
loadProfile();restore();health();
})();