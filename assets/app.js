const play=document.getElementById('play');let active=true;
if(play){play.addEventListener('click',()=>{active=!active;document.body.classList.toggle('visualizer-paused',!active);play.setAttribute('aria-pressed',String(active));play.textContent=play.classList.contains('pc-sound')?(active?'♪ MUSIK ON':'▶ MUSIK OFF'):(active?'Ⅱ PAUSE VISUALIZER':'▶ PLAY VISUALIZER');});}
const navToggle=document.getElementById('navToggle'),mainNav=document.getElementById('mainNav');
if(navToggle&&mainNav){navToggle.addEventListener('click',()=>{const open=mainNav.classList.toggle('is-open');navToggle.setAttribute('aria-expanded',String(open));navToggle.textContent=open?'×':'☰';});mainNav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{mainNav.classList.remove('is-open');navToggle.setAttribute('aria-expanded','false');navToggle.textContent='☰';}));}
if('IntersectionObserver' in window){const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}}),{threshold:.12});document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));}else{document.querySelectorAll('.reveal').forEach(el=>el.classList.add('is-visible'));}

const pageMain=document.querySelector('main[data-section-order]');
if(pageMain){try{const order=JSON.parse(pageMain.dataset.sectionOrder||'[]');order.forEach(key=>{const section=pageMain.querySelector('[data-home-section="'+key+'"]');if(section)pageMain.appendChild(section);});}catch(error){/* Preserve server-rendered order. */}}

/* Kartu Pemain: dialog menu */
document.querySelectorAll('[data-open]').forEach(b=>b.addEventListener('click',e=>{e.preventDefault();const d=document.getElementById(b.dataset.open);if(!d)return;if(typeof d.showModal==='function')d.showModal();else d.setAttribute('open','');}));
document.querySelectorAll('dialog.dlg').forEach(d=>{d.querySelector('.dlg-close')?.addEventListener('click',()=>d.close?.());d.addEventListener('click',e=>{if(e.target===d)d.close();});});

/* Tema terang/gelap + suara klik 8-bit */
(function(){
const root=document.documentElement;
function lsGet(k){try{return localStorage.getItem(k)}catch(e){return null}}function lsSet(k,v){try{localStorage.setItem(k,v)}catch(e){}}
const tb=document.getElementById('themeToggle');
function curTheme(){return root.getAttribute('data-theme')||'light'}
if(tb){tb.textContent=curTheme()==='light'?'☾':'☀';tb.addEventListener('click',()=>{const n=curTheme()==='light'?'dark':'light';root.setAttribute('data-theme',n);lsSet('theme',n);tb.textContent=n==='light'?'☾':'☀';blip(n==='light'?660:330);});}
let sfx=lsGet('sfx')!=='off',ctx=null;const sb=document.getElementById('sfxToggle');
if(sb){sb.textContent=sfx?'🔊':'🔇';sb.addEventListener('click',()=>{sfx=!sfx;lsSet('sfx',sfx?'on':'off');sb.textContent=sfx?'🔊':'🔇';blip(520);});}
function blip(f){if(!sfx)return;try{ctx=ctx||new (window.AudioContext||window.webkitAudioContext)();const o=ctx.createOscillator(),g=ctx.createGain();o.type='square';o.frequency.setValueAtTime(f||440,ctx.currentTime);o.frequency.setValueAtTime((f||440)*1.5,ctx.currentTime+.05);g.gain.setValueAtTime(.04,ctx.currentTime);g.gain.exponentialRampToValueAtTime(.001,ctx.currentTime+.12);o.connect(g);g.connect(ctx.destination);o.start();o.stop(ctx.currentTime+.13);}catch(e){}}
document.addEventListener('click',e=>{if(e.target.closest('.pc-btn,.btn,.dlg-close,.read,#play'))blip(e.target.closest('.dlg-close')?300:440);});
})();

/* Parallax pada ilustrasi mengikuti pointer */
(function(){const sc=document.querySelector('.player-scene');if(!sc||matchMedia('(prefers-reduced-motion:reduce)').matches)return;
const layers=sc.querySelectorAll('[data-depth]');
function mv(x,y){const r=sc.getBoundingClientRect(),dx=(x-r.left)/r.width-.5,dy=(y-r.top)/r.height-.5;layers.forEach(l=>{const d=+l.dataset.depth;l.style.translate=(-dx*d)+'px '+(-dy*d*.6)+'px';});}
window.addEventListener('pointermove',e=>mv(e.clientX,e.clientY),{passive:true});})();

document.querySelectorAll('.hot[role=button]').forEach(g=>g.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();g.dispatchEvent(new MouseEvent('click',{bubbles:true}));}}));
