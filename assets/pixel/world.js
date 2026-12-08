(()=>{'use strict';
const canvas=document.getElementById('pw-world');if(!canvas)return;
const ctx=canvas.getContext('2d');if(!ctx)return;
const W=canvas.width,H=canvas.height,T=40;
const rooms=[
{id:'room',name:'PIXEL ROOM',floor:'#d7c58f',wall:'#675344',accent:'#c77b43',items:[{x:5,y:4,w:5,h:2,c:'#6b4d3a',label:'DESK',title:'Ruang Personal',copy:'Selamat datang di ruang utama PADAY. Jelajahi objek untuk mengenal profil dan aktivitas saya.',href:'#profile'},{x:16,y:3,w:3,h:4,c:'#54704a',label:'BOOKS',title:'Rak Buku',copy:'Koleksi bacaan dan catatan ada di Pixel Library.',href:'blog.php'},{x:17,y:9,w:4,h:2,c:'#465d79',label:'COMPUTER',title:'Komputer',copy:'Temukan eksperimen dan proyek digital di Pixel Laboratory.',href:'portfolio.php'}]},
{id:'library',name:'PIXEL LIBRARY',floor:'#c8b88f',wall:'#69513f',accent:'#9c7048',items:[{x:4,y:3,w:5,h:2,c:'#805b3f',label:'SHELF',title:'Rak Bacaan',copy:'Ruang untuk tulisan, catatan, dan hal-hal yang sedang dipelajari.',href:'blog.php'},{x:15,y:5,w:4,h:3,c:'#b77d46',label:'READ',title:'Meja Baca',copy:'Buka kumpulan artikel dan tulisan PADAY.',href:'blog.php'}]},
{id:'classroom',name:'PIXEL CLASSROOM',floor:'#b9c38b',wall:'#566e50',accent:'#e0ad61',items:[{x:7,y:3,w:7,h:2,c:'#365a4a',label:'BOARD',title:'Papan Matematika',copy:'Ruang untuk matematika, pembelajaran, dan aktivitas pendidikan.',href:'classroom.php'},{x:16,y:9,w:4,h:2,c:'#b37b4c',label:'DESK',title:'Meja Guru',copy:'Catatan dan media pembelajaran.',href:'garage.php'}]},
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
function drawRoomDetails(r){
 // Room-specific pixel props, drawn behind the interactive furniture.
 // Windows, wall frames and floor rugs give each room a distinct silhouette.
 if(r.id==='room'){
  rect(330,88,112,60,'#3e526c');rect(336,94,100,48,'#a7c6c0');rect(383,94,5,48,'#3e526c');rect(336,116,100,5,'#3e526c');
  rect(570,82,94,70,'#8a6747');rect(578,90,78,54,'#d5bd86');rect(585,97,64,40,'#6d927d');
  rect(300,475,360,24,'#b18a59');for(let i=0;i<8;i++)rect(308+i*42,480,24,14,'#d7b779');
 }else if(r.id==='library'){
  rect(360,88,170,62,'#493d36');rect(368,96,154,46,'#e7d8b9');rect(440,96,5,46,'#493d36');
  rect(330,475,300,24,'#a47a4f');for(let i=0;i<6;i++)rect(338+i*48,480,28,14,'#c7a16c');
 }else if(r.id==='classroom'){
  rect(110,90,120,60,'#365a4a');rect(116,96,108,48,'#d7e2c3');text('MATH',145,124,'#365a4a',13);
  rect(720,90,110,60,'#365a4a');rect(726,96,98,48,'#d7e2c3');text('IDEAS',744,124,'#365a4a',11);
  rect(300,480,360,20,'#8a6242');
 }else if(r.id==='lab'){
  rect(390,85,170,64,'#283b58');rect(398,93,154,48,'#8db7c0');rect(420,100,110,3,'#456b7b');rect(420,110,78,3,'#456b7b');rect(420,120,95,3,'#456b7b');
  rect(320,478,320,18,'#617d91');
 }else if(r.id==='garage'){
  rect(360,86,160,64,'#594c3c');rect(368,94,144,48,'#c9d6d1');rect(437,94,5,48,'#594c3c');rect(368,116,144,5,'#594c3c');
  rect(320,477,320,22,'#a87c4f');for(let i=0;i<8;i++)rect(328+i*38,482,20,12,'#d5a96e');
 }
 if(r.id==='library'){
  for(let i=0;i<3;i++){rect(112+i*34,91,25,72,'#76513a');for(let j=0;j<5;j++)rect(116+i*34,98+j*12,17,7,['#d78b55','#7c9a75','#6c83a6','#d5bd79'][((i+j)%4)]);}
  rect(700,115,92,8,'#f0d69b');rect(708,123,76,5,'#8e6d4d');
 }else if(r.id==='classroom'){
  rect(300,88,360,70,'#315946');rect(306,94,348,58,'#d7e2c3');text('LEARN  /  THINK  /  SOLVE',326,119,'#365c4c',12);text('1 + 1 = ?',326,140,'#365c4c',13);
  for(let i=0;i<3;i++){rect(170+i*210,400,112,14,'#8a6242');rect(181+i*210,414,9,48,'#624832');rect(263+i*210,414,9,48,'#624832');}
 }else if(r.id==='lab'){
  rect(180,100,170,82,'#293b58');rect(188,108,154,63,'#89b6bc');for(let i=0;i<5;i++)rect(197,118+i*9,70+(i%2)*35,3,'#345a68');rect(620,92,120,10,'#657d9a');rect(630,102,8,42,'#394f6d');rect(716,102,8,42,'#394f6d');
  for(let i=0;i<4;i++)rect(600+i*25,465,14,14,['#d78b55','#9ac1a5','#8aa6c8','#e0c779'][i]);
 }else if(r.id==='garage'){
  // A compact side-view bicycle silhouette.
  ctx.strokeStyle='#344c55';ctx.lineWidth=5;ctx.beginPath();ctx.arc(260,440,36,0,Math.PI*2);ctx.arc(410,440,36,0,Math.PI*2);ctx.stroke();
  ctx.strokeStyle='#b66e3e';ctx.lineWidth=6;ctx.beginPath();ctx.moveTo(260,440);ctx.lineTo(315,380);ctx.lineTo(350,440);ctx.lineTo(260,440);ctx.moveTo(315,380);ctx.lineTo(410,440);ctx.lineTo(350,440);ctx.stroke();
  rect(302,369,35,5,'#344c55');rect(400,397,24,5,'#344c55');rect(305,370,5,15,'#344c55');
  rect(650,100,100,12,'#8c694b');for(let i=0;i<4;i++)rect(662+i*20,112,8,44,'#c58b4e');
 }else{
  rect(120,100,130,70,'#8f7150');rect(128,108,114,54,'#c5a36b');rect(145,121,80,26,'#6d8b83');
  rect(690,105,110,70,'#a66d45');rect(700,115,90,50,'#e5c78e');rect(714,125,62,30,'#78917a');
 }
}
function drawMascot(x,y,frame,dir){
 const bob=frame?1:0,step=frame?2:0;
 // Compact 16-bit mascot sprite, built from crisp pixel blocks.
 rect(x-11,y+9,22,5,'#00000035');
 rect(x-8,y-18+bob,16,15,'#e9b98e');
 rect(x-9,y-21+bob,18,6,'#302b35');
 rect(x-7,y-24+bob,14,4,'#302b35');
 rect(x-11,y-12+bob,4,8,'#e9b98e');rect(x+7,y-12+bob,4,8,'#e9b98e');
 rect(x-9,y-5+bob,18,16,'#365579');
 rect(x-9,y-2+bob,18,4,'#e5b46d');
 rect(x-6,y+10-step,5,6+step,'#302b35');rect(x+2,y+10+step,5,6-step,'#302b35');
 rect(x-6,y+14-step,6,3,'#e9b98e');rect(x+1,y+14+step,6,3,'#e9b98e');
 if(dir==='up'){rect(x-5,y-17+bob,10,5,'#302b35')}
 else if(dir==='side'){rect(x+3,y-14+bob,3,3,'#24283a');rect(x+7,y-8+bob,3,3,'#e9b98e')}
 else{rect(x-5,y-14+bob,3,3,'#24283a');rect(x+3,y-14+bob,3,3,'#24283a');rect(x-2,y-8+bob,4,2,'#a85f4c')}
 rect(x-12,y-3+bob,3,8,'#e9b98e');rect(x+9,y-3+bob,3,8,'#e9b98e');
}
function draw(){
 const r=rooms[room];rect(0,0,W,H,'#26334e');rect(60,45,840,510,r.floor);
 for(let y=45;y<555;y+=T)for(let x=60;x<900;x+=T){ctx.strokeStyle='#ffffff18';ctx.strokeRect(x,y,T,T)}
 rect(60,45,840,22,r.wall);rect(60,533,840,22,r.wall);rect(60,45,22,510,r.wall);rect(878,45,22,510,r.wall);rect(60,67,840,5,r.accent);drawRoomDetails(r);
 rect(410,45,130,10,'#f4d18a');rect(418,51,114,8,'#83a9b4');
 r.items.forEach(o=>{const q=furnitureRect(o);rect(q.x+4,q.y+q.h-2,q.w,q.h/4,'#00000030');rect(q.x,q.y,q.w,q.h,o.c);rect(q.x+4,q.y+4,q.w-8,6,'#ffffff45');rect(q.x+4,q.y+q.h-9,q.w-8,5,'#202b45');text(o.label,q.x+8,q.y+q.h/2+3,'#fff',9)});
 rect(444,518,72,36,'#6b4c3c');rect(452,518,56,28,'#e6ad65');rect(475,526,10,10,'#283451');text('DOOR',458,512,'#fff',8);
 const px=player.x,py=player.y;
 drawMascot(px,py,Math.floor(player.step*2)%2,player.dir);
 if(near){const q=furnitureRect(near);ctx.strokeStyle='#fff4b0';ctx.lineWidth=2;ctx.strokeRect(q.x-3,q.y-3,q.w+6,q.h+6);text('E',q.x+q.w/2,q.y-9,'#fff4b0',14)}
 $('pw-current-room').textContent=r.name;$('pw-stage-name').textContent=r.name;$('pw-coordinate').textContent='X: '+Math.round(player.x/T)+' / Y: '+Math.round(player.y/T);
 document.querySelectorAll('[data-room]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.room===r.id)));
}
function nearest(){let best=null,d=1e9;rooms[room].items.forEach(o=>{const q=furnitureRect(o),cx=q.x+q.w/2,cy=q.y+q.h/2,dd=Math.hypot(player.x-cx,player.y-cy);if(dd<Math.max(q.w,q.h)/2+38&&dd<d){best=o;d=dd}});return best}
function show(o){if(!o)return;keys={};$('pw-modal-kicker').textContent=rooms[room].name;$('pw-modal-title').textContent=o.title;$('pw-modal-copy').textContent=o.copy;$('pw-modal-link').href=o.href;$('pw-modal').hidden=false;$('pw-modal-close')?.focus()}
function setRoom(id){const i=rooms.findIndex(r=>r.id===id);if(i<0)return;room=i;player={x:480,y:450,dir:'down',step:0};keys={};document.querySelectorAll('[data-room]').forEach(b=>b.classList.toggle('active',b.dataset.room===id));$('pw-toast').textContent='Memasuki '+rooms[i].name;near=null;draw()}
function interact(){
 near=nearest();
 if(near){show(near);return}
 // Door portal at the south side of each room.
 if(player.y>475&&player.x>435&&player.x<525){
  const next=(room+1)%rooms.length;
  $('pw-toast').textContent='Pintu terbuka: '+rooms[next].name;
  setRoom(rooms[next].id);return;
 }
 $('pw-toast').textContent='Dekati objek atau pintu untuk berinteraksi.';
}
function move(ts){raf=0;const dt=Math.min((ts-lastTime)/16.67||1,2);lastTime=ts;let dx=0,dy=0;if(keys.ArrowLeft||keys.a||keys.A)dx--;if(keys.ArrowRight||keys.d||keys.D)dx++;if(keys.ArrowUp||keys.w||keys.W)dy--;if(keys.ArrowDown||keys.s||keys.S)dy++;if(dx||dy){const len=Math.hypot(dx,dy),speed=2.6*dt,nx=Math.max(bounds.left,Math.min(bounds.right,player.x+dx/len*speed)),ny=Math.max(bounds.top,Math.min(bounds.bottom,player.y+dy/len*speed));if(!overlaps(nx,player.y))player.x=nx;if(!overlaps(player.x,ny))player.y=ny;player.dir=dx?(dx<0?'side':'side'):dy<0?'up':'down';player.step+=.22*dt;near=nearest();if(player.y>475&&player.x>435&&player.x<525)near=null;draw();raf=requestAnimationFrame(move)}}
function wake(){if(!raf){lastTime=0;raf=requestAnimationFrame(move)}}
window.addEventListener('keydown',e=>{if(!$('pw-modal').hidden){if(e.key==='Escape'){$('pw-modal').hidden=true;draw()}return}if(e.target.closest('input,textarea,select,[contenteditable="true"]'))return;if(['ArrowUp','ArrowDown','ArrowLeft','ArrowRight',' '].includes(e.key))e.preventDefault();if(e.key==='Escape'){$('pw-modal').hidden=true;draw();return}if(e.key.toLowerCase()==='e'){interact();return}keys[e.key]=true;wake()});
window.addEventListener('keyup',e=>{keys[e.key]=false});
window.addEventListener('blur',()=>{keys={};draw()});
document.querySelectorAll('[data-dir]').forEach(b=>{const k={up:'ArrowUp',down:'ArrowDown',left:'ArrowLeft',right:'ArrowRight'}[b.dataset.dir];b.addEventListener('pointerdown',e=>{e.preventDefault();b.setPointerCapture?.(e.pointerId);keys[k]=true;wake()});['pointerup','pointercancel','lostpointercapture'].forEach(ev=>b.addEventListener(ev,()=>keys[k]=false))});
$('pw-interact').addEventListener('click',interact);
document.querySelectorAll('[data-room]').forEach(b=>b.addEventListener('click',()=>setRoom(b.dataset.room)));
document.querySelectorAll('[data-room-link]').forEach(a=>a.addEventListener('click',e=>{const id=a.dataset.roomLink;if(!rooms.some(r=>r.id===id))return;const target=a.getAttribute('href');if(!target||!target.startsWith('#'))return;e.preventDefault();setRoom(id);const dest=document.querySelector(target);(dest||$('pw-stage')).scrollIntoView({behavior:'smooth',block:'center'})}));
document.querySelectorAll('[data-close]').forEach(b=>b.addEventListener('click',()=>{$('pw-modal').hidden=true;draw()}));
canvas.addEventListener('click',e=>{const box=canvas.getBoundingClientRect(),x=(e.clientX-box.left)*W/box.width,y=(e.clientY-box.top)*H/box.height,o=rooms[room].items.find(o=>{const q=furnitureRect(o);return x>=q.x&&x<=q.x+q.w&&y>=q.y&&y<=q.y+q.h});if(o)show(o)});
document.addEventListener('visibilitychange',()=>{if(document.hidden){keys={};if(raf)cancelAnimationFrame(raf);raf=0}else draw()});
draw();
})();