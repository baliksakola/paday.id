(()=>{'use strict';
const canvas=document.getElementById('pw-world');if(!canvas)return;
const ctx=canvas.getContext('2d');const W=canvas.width,H=canvas.height,T=40,C=24,R=15;
const rooms=[
{id:'room',name:'PIXEL ROOM',floor:'#d7c58f',wall:'#675344',accent:'#c77b43',items:[{x:5,y:4,w:5,h:2,c:'#6b4d3a',label:'DESK',title:'Ruang Personal',copy:'Selamat datang di ruang utama PADAY. Jelajahi objek untuk mengenal profil dan aktivitas saya.',href:'#profile'},{x:16,y:3,w:3,h:4,c:'#54704a',label:'BOOKS',title:'Rak Buku',copy:'Koleksi bacaan dan catatan ada di Pixel Library.',href:'blog.php'},{x:17,y:9,w:4,h:2,c:'#465d79',label:'COMPUTER',title:'Komputer',copy:'Temukan eksperimen dan proyek digital di Pixel Laboratory.',href:'portfolio.php'}]},
{id:'library',name:'PIXEL LIBRARY',floor:'#c8b88f',wall:'#69513f',accent:'#9c7048',items:[{x:4,y:3,w:5,h:2,c:'#805b3f',label:'SHELF',title:'Rak Bacaan',copy:'Ruang untuk tulisan, catatan, dan hal-hal yang sedang dipelajari.',href:'blog.php'},{x:15,y:5,w:4,h:3,c:'#b77d46',label:'READ',title:'Meja Baca',copy:'Buka kumpulan artikel dan tulisan PADAY.',href:'blog.php'}]},
{id:'classroom',name:'PIXEL CLASSROOM',floor:'#b9c38b',wall:'#566e50',accent:'#e0ad61',items:[{x:7,y:3,w:7,h:2,c:'#365a4a',label:'BOARD',title:'Papan Matematika',copy:'Ruang untuk matematika, pembelajaran, dan aktivitas pendidikan.',href:'#pw-room-nav'},{x:16,y:9,w:4,h:2,c:'#b37b4c',label:'DESK',title:'Meja Guru',copy:'Catatan dan media pembelajaran.',href:'#pw-room-nav'}]},
{id:'lab',name:'PIXEL LAB',floor:'#aab6c2',wall:'#4c536e',accent:'#d78b55',items:[{x:5,y:4,w:5,h:3,c:'#475a78',label:'CODE',title:'Workstation',copy:'Eksperimen teknologi, coding, dan pengembangan aplikasi.',href:'portfolio.php'},{x:15,y:8,w:5,h:2,c:'#557d80',label:'IDEAS',title:'Project Board',copy:'Lihat proyek digital yang sedang dikembangkan.',href:'portfolio.php'}]},
{id:'garage',name:'PIXEL GARAGE',floor:'#c9b18c',wall:'#74583f',accent:'#d28a4b',items:[{x:6,y:5,w:5,h:2,c:'#526d6d',label:'BIKE',title:'Sepeda',copy:'Ruang untuk hobi bersepeda, perjalanan, dan eksplorasi komponen.',href:'#pw-room-nav'},{x:16,y:8,w:4,h:2,c:'#a16b43',label:'TOOLS',title:'Peralatan',copy:'Catatan kecil seputar perawatan dan upgrade sepeda.',href:'#pw-room-nav'}]}
];
let room=0,player={x:12*T,y:11*T,dir:'down'},keys={},last=0,near=null;
const $=id=>document.getElementById(id);
function rect(x,y,w,h,c){ctx.fillStyle=c;ctx.fillRect(x,y,w,h)}
function text(s,x,y,c='#fff',size=9){ctx.fillStyle=c;ctx.font='bold '+size+'px monospace';ctx.fillText(s,x,y)}
function draw(){
 const r=rooms[room];rect(0,0,W,H,'#26334e');rect(60,45,840,510,r.floor);
 for(let y=45;y<555;y+=T)for(let x=60;x<900;x+=T){ctx.strokeStyle='#ffffff18';ctx.strokeRect(x,y,T,T)}
 // walls and trim
 rect(60,45,840,22,r.wall);rect(60,533,840,22,r.wall);rect(60,45,22,510,r.wall);rect(878,45,22,510,r.wall);rect(60,67,840,5,r.accent);
 // window
 rect(410,45,130,10,'#f4d18a');rect(418,51,114,8,'#83a9b4');
 // furniture
 r.items.forEach((o,i)=>{let x=82+o.x*T,y=67+o.y*T;rect(x+4,y+o.h*T-2,o.w*T,o.h*T/4,'#00000030');rect(x,y,o.w*T,o.h*T,o.c);rect(x+4,y+4,o.w*T-8,6,'#ffffff45');rect(x+4,y+o.h*T-9,o.w*T-8,5,'#202b45');text(o.label,x+8,y+o.h*T/2+3,'#fff',9);});
 // room exit marker
 rect(444,518,72,36,'#6b4c3c');rect(452,518,56,28,'#e6ad65');rect(475,526,10,10,'#283451');text('EXIT',462,512,'#fff',8);
 // character
 let px=player.x,py=player.y;rect(px-10,py+7,20,5,'#00000040');rect(px-9,py-11,18,20,'#344c70');rect(px-7,py-19,14,12,'#f0c28f');rect(px-8,py-23,16,6,'#302b35');rect(px-8,py-7,16,4,'#f1d18a');rect(px-8,py+9,6,5,'#302b35');rect(px+2,py+9,6,5,'#302b35');rect(px-5,py-15,3,3,'#202b45');rect(px+3,py-15,3,3,'#202b45');
 if(near){ctx.strokeStyle='#fff4b0';ctx.lineWidth=2;ctx.strokeRect(82+near.x*T-3,67+near.y*T-3,near.w*T+6,near.h*T+6);text('E',82+near.x*T+near.w*T/2,67+near.y*T-9,'#fff4b0',14)}
 $('pw-current-room').textContent=r.name;$('pw-coordinate').textContent='X: '+Math.round(player.x/T)+' / Y: '+Math.round(player.y/T);
}
function nearest(){const r=rooms[room];let best=null,d=1e9;r.items.forEach(o=>{let cx=82+(o.x+o.w/2)*T,cy=67+(o.y+o.h/2)*T,dd=Math.hypot(player.x-cx,player.y-cy);if(dd<Math.max(o.w,o.h)*T/2+45&&dd<d){best=o;d=dd}});return best}
function show(o){if(!o)return;$('pw-modal-kicker').textContent=rooms[room].name;$('pw-modal-title').textContent=o.title;$('pw-modal-copy').textContent=o.copy;$('pw-modal-link').href=o.href;$('pw-modal').hidden=false}
function setRoom(id){let i=rooms.findIndex(r=>r.id===id);if(i<0)return;room=i;player={x:480,y:450,dir:'down'};document.querySelectorAll('[data-room]').forEach(b=>b.classList.toggle('active',b.dataset.room===id));$('pw-toast').textContent='Memasuki '+rooms[i].name;draw()}
function interact(){near=nearest();if(near)show(near);else if(player.y<125){show({title:'Pintu Ruangan',copy:'Pilih ruangan yang ingin dijelajahi melalui direktori ruangan.',href:'#pw-room-nav'})}else $('pw-toast').textContent='Tidak ada objek di dekat karakter.'}
function frame(ts){let dt=Math.min((ts-last)/16.67||1,2);last=ts;let dx=0,dy=0;if(keys.ArrowLeft||keys.a||keys.A)dx--;if(keys.ArrowRight||keys.d||keys.D)dx++;if(keys.ArrowUp||keys.w||keys.W)dy--;if(keys.ArrowDown||keys.s||keys.S)dy++;if(dx||dy){let len=Math.hypot(dx,dy);player.x=Math.max(105,Math.min(855,player.x+dx/len*2.5*dt));player.y=Math.max(120,Math.min(490,player.y+dy/len*2.5*dt));player.dir=dx?'side':dy<0?'up':'down'}near=nearest();draw();requestAnimationFrame(frame)}
window.addEventListener('keydown',e=>{if(['ArrowUp','ArrowDown','ArrowLeft','ArrowRight',' '].includes(e.key))e.preventDefault();keys[e.key]=true;if(e.key.toLowerCase()==='e')interact();if(e.key==='Escape')$('pw-modal').hidden=true});
window.addEventListener('keyup',e=>keys[e.key]=false);
document.querySelectorAll('[data-dir]').forEach(b=>{let d=b.dataset.dir,k={up:'ArrowUp',down:'ArrowDown',left:'ArrowLeft',right:'ArrowRight'}[d];b.addEventListener('pointerdown',e=>{e.preventDefault();keys[k]=true});['pointerup','pointerleave','pointercancel'].forEach(ev=>b.addEventListener(ev,()=>keys[k]=false))});
$('pw-interact').addEventListener('click',interact);
document.querySelectorAll('[data-room]').forEach(b=>b.addEventListener('click',()=>setRoom(b.dataset.room)));
document.querySelectorAll('[data-room-link]').forEach(a=>a.addEventListener('click',e=>{let id=a.dataset.roomLink;if(id!=='room'&&id!=='library'&&id!=='classroom'&&id!=='lab'&&id!=='garage')return;e.preventDefault();setRoom(id)}));
document.querySelectorAll('[data-close]').forEach(b=>b.addEventListener('click',()=>$('pw-modal').hidden=true));
canvas.addEventListener('click',e=>{const box=canvas.getBoundingClientRect(),x=(e.clientX-box.left)*W/box.width,y=(e.clientY-box.top)*H/box.height;let r=rooms[room],o=r.items.find(o=>x>82+o.x*T&&x<82+(o.x+o.w)*T&&y>67+o.y*T&&y<67+(o.y+o.h)*T);if(o)show(o)});
document.addEventListener('visibilitychange',()=>{if(document.hidden)keys={}});
draw();requestAnimationFrame(frame);
})();