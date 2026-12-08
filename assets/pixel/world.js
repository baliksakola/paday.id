(()=>{'use strict';
const canvas=document.getElementById('pw-world');if(!canvas)return;
const ctx=canvas.getContext('2d');if(!ctx)return;
const W=canvas.width,H=canvas.height,T=40;
const rooms=[
{id:'room',name:'PIXEL ROOM',floor:'#d7c58f',wall:'#675344',accent:'#c77b43',items:[{x:5,y:4,w:5,h:2,c:'#6b4d3a',label:'DESK',title:'Ruang Personal',copy:'Selamat datang di ruang utama PADAY. Jelajahi objek untuk mengenal profil dan aktivitas saya.',href:'#profile'},{x:16,y:3,w:3,h:4,c:'#54704a',label:'BOOKS',title:'Rak Buku',copy:'Koleksi bacaan dan catatan ada di Pixel Library.',href:'blog.php'},{x:17,y:9,w:4,h:2,c:'#465d79',label:'COMPUTER',title:'Komputer',copy:'Temukan eksperimen dan proyek digital di Pixel Laboratory.',href:'portfolio.php'}]},
{id:'library',name:'PIXEL LIBRARY',floor:'#c8b88f',wall:'#69513f',accent:'#9c7048',items:[{x:4,y:3,w:5,h:2,c:'#805b3f',label:'SHELF',title:'Rak Bacaan',copy:'Ruang untuk tulisan, catatan, dan hal-hal yang sedang dipelajari.',href:'blog.php'},{x:15,y:5,w:4,h:3,c:'#b77d46',label:'READ',title:'Meja Baca',copy:'Buka kumpulan artikel dan tulisan PADAY.',href:'blog.php'}]},
{id:'classroom',name:'PIXEL CLASSROOM',floor:'#b9c38b',wall:'#566e50',accent:'#e0ad61',items:[{x:7,y:3,w:7,h:2,c:'#365a4a',label:'BOARD',title:'Papan Matematika',copy:'Ruang untuk matematika, pembelajaran, dan aktivitas pendidikan.',href:'#pw-room-nav'},{x:16,y:9,w:4,h:2,c:'#b37b4c',label:'DESK',title:'Meja Guru',copy:'Catatan dan media pembelajaran.',href:'#pw-room-nav'}]},
{id:'lab',name:'PIXEL LABORATORY',floor:'#aab6c2',wall:'#4c536e',accent:'#d78b55',items:[{x:5,y:4,w:5,h:3,c:'#475a78',label:'CODE',title:'Workstation',copy:'Eksperimen teknologi, coding, dan pengembangan aplikasi.',href:'portfolio.php'},{x:15,y:8,w:5,h:2,c:'#557d80',label:'IDEAS',title:'Project Board',copy:'Lihat proyek digital yang sedang dikembangkan.',href:'portfolio.php'}]},
{id:'garage',name:'PIXEL GARAGE',floor:'#c9b18c',wall:'#74583f',accent:'#d28a4b',items:[{x:6,y:5,w:5,h:2,c:'#526d6d',label:'BIKE',title:'Sepeda',copy:'Ruang untuk hobi bersepeda, perjalanan, dan eksplorasi komponen.',href:'#pw-room-nav'},{x:16,y:8,w:4,h:2,c:'#a16b43',label:'TOOLS',title:'Peralatan',copy:'Catatan kecil seputar perawatan dan upgrade sepeda.',href:'#pw-room-nav'}]}
];
let room=0,player={x:480,y:450,dir:'down',step:0},keys={},near=null,lastTime=0,raf=0;
const $=id=>document.getElementById(id);
const bounds={left:96,right:864,top:112,bottom:510};
function rect(x,y,w,h,c){ctx.fillStyle=c;ctx.fillRect(Math.round(x),Math.round(y),Math.round(w),Math.round(h))}
function text(s,x,y,c='#fff',size=9){ctx.fillStyle=c;ctx.font='bold '+size+'px monospace';ctx.textAlign='left';ctx.fillText(s,x,y)}
function furnitureRect(o){return{x:82+o.x*T,y:67+o.y*T,w:o.w*T,h:o.h*T}}
function overlaps(x,y){const pr={x:x-8,y:y-8,w:16,h:16};return rooms[room].items.some(o=>{const q=furnitureRect(o);return pr.x<q.x+q.w&&pr.x+pr.w>q.x&&pr.y<q.y+q.h&&pr.y+pr.h>q.y})}
function draw(){
 const r=rooms[room];rect(0,0,W,H,'#26334e');rect(60,45,840,510,r.floor);
 for(let y=45;y<555;y+=T)for(let x=60;x<900;x+=T){ctx.strokeStyle='#ffffff18';ctx.strokeRect(x,y,T,T)}
 rect(60,45,840,22,r.wall);rect(60,533,840,22,r.wall);rect(60,45,22,510,r.wall);rect(878,45,22,510,r.wall);rect(60,67,840,5,r.accent);
 rect(410,45,130,10,'#f4d18a');rect(418,51,114,8,'#83a9b4');
 r.items.forEach(o=>{const q=furnitureRect(o);rect(q.x+4,q.y+q.h-2,q.w,q.h/4,'#00000030');rect(q.x,q.y,q.w,q.h,o.c);rect(q.x+4,q.y+4,q.w-8,6,'#ffffff45');rect(q.x+4,q.y+q.h-9,q.w-8,5,'#202b45');text(o.label,q.x+8,q.y+q.h/2+3,'#fff',9)});
 rect(444,518,72,36,'#6b4c3c');rect(452,518,56,28,'#e6ad65');rect(475,526,10,10,'#283451');text('EXIT',462,512,'#fff',8);
 const px=player.x,py=player.y;rect(px-10,py+7,20,5,'#00000040');
 const bob=player.step?Math.sin(player.step)*2:0;
 rect(px-9,py-11+bob,18,20,'#344c70');rect(px-7,py-19+bob,14,12,'#f0c28f');rect(px-8,py-23+bob,16,6,'#302b35');rect(px-8,py-7+bob,16,4,'#f1d18a');
 if(player.step%2<1){rect(px-8,py+9,6,5,'#302b35');rect(px+2,py+9,6,5,'#302b35')}else{rect(px-8,py+7,6,5,'#302b35');rect(px+2,py+11,6,5,'#302b35')}
 rect(px-5,py-15+bob,3,3,'#202b45');rect(px+3,py-15+bob,3,3,'#202b45');
 if(near){const q=furnitureRect(near);ctx.strokeStyle='#fff4b0';ctx.lineWidth=2;ctx.strokeRect(q.x-3,q.y-3,q.w+6,q.h+6);text('E',q.x+q.w/2,q.y-9,'#fff4b0',14)}
 $('pw-current-room').textContent=r.name;$('pw-stage-name').textContent=r.name;$('pw-coordinate').textContent='X: '+Math.round(player.x/T)+' / Y: '+Math.round(player.y/T);
 document.querySelectorAll('[data-room]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.room===r.id)));
}
function nearest(){let best=null,d=1e9;rooms[room].items.forEach(o=>{const q=furnitureRect(o),cx=q.x+q.w/2,cy=q.y+q.h/2,dd=Math.hypot(player.x-cx,player.y-cy);if(dd<Math.max(q.w,q.h)/2+38&&dd<d){best=o;d=dd}});return best}
function show(o){if(!o)return;keys={};$('pw-modal-kicker').textContent=rooms[room].name;$('pw-modal-title').textContent=o.title;$('pw-modal-copy').textContent=o.copy;$('pw-modal-link').href=o.href;$('pw-modal').hidden=false;$('pw-modal-close')?.focus()}
function setRoom(id){const i=rooms.findIndex(r=>r.id===id);if(i<0)return;room=i;player={x:480,y:450,dir:'down',step:0};keys={};document.querySelectorAll('[data-room]').forEach(b=>b.classList.toggle('active',b.dataset.room===id));$('pw-toast').textContent='Memasuki '+rooms[i].name;near=null;draw()}
function interact(){near=nearest();if(near)show(near);else $('pw-toast').textContent='Dekati objek untuk melihat informasinya.'}
function move(ts){raf=0;const dt=Math.min((ts-lastTime)/16.67||1,2);lastTime=ts;let dx=0,dy=0;if(keys.ArrowLeft||keys.a||keys.A)dx--;if(keys.ArrowRight||keys.d||keys.D)dx++;if(keys.ArrowUp||keys.w||keys.W)dy--;if(keys.ArrowDown||keys.s||keys.S)dy++;if(dx||dy){const len=Math.hypot(dx,dy),speed=2.6*dt,nx=Math.max(bounds.left,Math.min(bounds.right,player.x+dx/len*speed)),ny=Math.max(bounds.top,Math.min(bounds.bottom,player.y+dy/len*speed));if(!overlaps(nx,player.y))player.x=nx;if(!overlaps(player.x,ny))player.y=ny;player.dir=dx?'side':dy<0?'up':'down';player.step+=.22*dt;near=nearest();draw();raf=requestAnimationFrame(move)}}
function wake(){if(!raf){lastTime=0;raf=requestAnimationFrame(move)}}
window.addEventListener('keydown',e=>{if(e.target.closest('input,textarea,select,[contenteditable="true"]'))return;if(['ArrowUp','ArrowDown','ArrowLeft','ArrowRight',' '].includes(e.key))e.preventDefault();if(e.key==='Escape'){$('pw-modal').hidden=true;draw();return}if(e.key.toLowerCase()==='e'){interact();return}keys[e.key]=true;wake()});
window.addEventListener('keyup',e=>{keys[e.key]=false});
window.addEventListener('blur',()=>{keys={};draw()});
document.querySelectorAll('[data-dir]').forEach(b=>{const k={up:'ArrowUp',down:'ArrowDown',left:'ArrowLeft',right:'ArrowRight'}[b.dataset.dir];b.addEventListener('pointerdown',e=>{e.preventDefault();b.setPointerCapture?.(e.pointerId);keys[k]=true;wake()});['pointerup','pointercancel','lostpointercapture'].forEach(ev=>b.addEventListener(ev,()=>keys[k]=false))});
$('pw-interact').addEventListener('click',interact);
document.querySelectorAll('[data-room]').forEach(b=>b.addEventListener('click',()=>setRoom(b.dataset.room)));
document.querySelectorAll('[data-room-link]').forEach(a=>a.addEventListener('click',e=>{const id=a.dataset.roomLink;if(!rooms.some(r=>r.id===id))return;e.preventDefault();setRoom(id);$('pw-stage').scrollIntoView({behavior:'smooth',block:'center'})}));
document.querySelectorAll('[data-close]').forEach(b=>b.addEventListener('click',()=>{$('pw-modal').hidden=true;draw()}));
canvas.addEventListener('click',e=>{const box=canvas.getBoundingClientRect(),x=(e.clientX-box.left)*W/box.width,y=(e.clientY-box.top)*H/box.height,o=rooms[room].items.find(o=>{const q=furnitureRect(o);return x>=q.x&&x<=q.x+q.w&&y>=q.y&&y<=q.y+q.h});if(o)show(o)});
document.addEventListener('visibilitychange',()=>{if(document.hidden){keys={};if(raf)cancelAnimationFrame(raf);raf=0}else draw()});
draw();
})();