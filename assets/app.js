const play=document.getElementById('play');let active=true;
if(play){play.addEventListener('click',()=>{active=!active;document.body.classList.toggle('visualizer-paused',!active);play.setAttribute('aria-pressed',String(active));play.textContent=active?'Ⅱ PAUSE VISUALIZER':'▶ PLAY VISUALIZER';});}
const navToggle=document.getElementById('navToggle'),mainNav=document.getElementById('mainNav');
if(navToggle&&mainNav){navToggle.addEventListener('click',()=>{const open=mainNav.classList.toggle('is-open');navToggle.setAttribute('aria-expanded',String(open));navToggle.textContent=open?'×':'☰';});mainNav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{mainNav.classList.remove('is-open');navToggle.setAttribute('aria-expanded','false');navToggle.textContent='☰';}));}
if('IntersectionObserver' in window){const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}}),{threshold:.12});document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));}else{document.querySelectorAll('.reveal').forEach(el=>el.classList.add('is-visible'));}

const pageMain=document.querySelector('main[data-section-order]');
if(pageMain){try{const order=JSON.parse(pageMain.dataset.sectionOrder||'[]');order.forEach(key=>{const section=pageMain.querySelector('[data-home-section="'+key+'"]');if(section)pageMain.appendChild(section);});}catch(error){/* Preserve server-rendered order. */}}

/* Kartu Pemain: dialog menu */
document.querySelectorAll('[data-open]').forEach(b=>b.addEventListener('click',e=>{e.preventDefault();const d=document.getElementById(b.dataset.open);if(!d)return;if(typeof d.showModal==='function')d.showModal();else d.setAttribute('open','');}));
document.querySelectorAll('dialog.dlg').forEach(d=>{d.querySelector('.dlg-close')?.addEventListener('click',()=>d.close?.());d.addEventListener('click',e=>{if(e.target===d)d.close();});});
