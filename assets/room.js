if(!window.THREE||!document.createElement('canvas').getContext('webgl')){const f=document.getElementById('roomFallback');f.hidden=false;f.textContent='Tampilan 3D tidak didukung. ';
for(const d of Object.values(JSON.parse(document.getElementById('roomData').textContent))){const a=document.createElement('a');a.href=d.url;a.textContent=d.name;a.style.margin='8px';f.append(a)}throw new Error('Tanpa WebGL')}
const T=THREE,R=new T.WebGLRenderer({antialias:true,alpha:true});
R.setPixelRatio(Math.min(devicePixelRatio,2));R.shadowMap.enabled=true;R.shadowMap.type=T.PCFSoftShadowMap;
document.body.prepend(R.domElement);
const scene=new T.Scene(),cam=new T.OrthographicCamera(-12,12,7,-7,.1,200),room=new T.Group();scene.add(room);
// Sudut kamera dikunci: ukuran viewport hanya mengubah framing, bukan posisi atau arah kamera.
const CAMERA_POSITION=new T.Vector3(13,10,16), CAMERA_TARGET=new T.Vector3(0,1.8,0);
cam.position.copy(CAMERA_POSITION);cam.lookAt(CAMERA_TARGET);
scene.add(new T.HemisphereLight(0xdfe4ff,0x4a3528,.75));
const sun=new T.DirectionalLight(0xffd9a8,.7);sun.position.set(8,12,9);sun.castShadow=true;
sun.shadow.mapSize.set(1024,1024);Object.assign(sun.shadow.camera,{left:-10,right:10,top:10,bottom:-10});scene.add(sun);
const lamp=new T.PointLight(0xffb45c,.8,9);lamp.position.set(-3.9,2.3,3.7);scene.add(lamp);
const ambientGlow=new T.PointLight(0x8fc9ff,.22,12);ambientGlow.position.set(3,4,1);scene.add(ambientGlow);

const mat=c=>new T.MeshStandardMaterial({color:c,roughness:.8});
function add(geo,c,x,y,z,g=room){const m=new T.Mesh(geo,mat(c));m.position.set(x,y,z);m.castShadow=m.receiveShadow=true;g.add(m);return m}
const box=(w,h,d,c,x,y,z,g)=>add(new T.BoxGeometry(w,h,d),c,x,y,z,g);
const cyl=(a,b,h,c,x,y,z,g)=>add(new T.CylinderGeometry(a,b,h,32),c,x,y,z,g);
const items={};
function item(id,name,text){const g=new T.Group();g.userData.id=id;room.add(g);items[id]={g,name,text};return g}

// lantai, dinding, jendela
const fl=document.createElement('canvas');fl.width=fl.height=512;{const x=fl.getContext('2d');x.fillStyle='#d9a577';x.fillRect(0,0,512,512);for(let i=0;i<8;i++){x.fillStyle=i%2?'#d29d6e':'#dcaa7d';x.fillRect(0,i*64,512,62);x.fillStyle='#00000022';x.fillRect(0,i*64+62,512,2);for(let j=0;j<3;j++){x.fillRect(((i*173+j*211)%480)+8,i*64,2,62)}}}
const floorTex=new T.CanvasTexture(fl);floorTex.anisotropy=4;
const floorM=box(10,.4,10,0xffffff,0,-.2,0);floorM.material.map=floorTex;
box(10.3,.28,.12,0xf1ece2,-.15,.14,-4.94);box(.12,.28,10,0xf1ece2,-4.94,.14,0);
const sh=document.createElement('canvas');sh.width=sh.height=256;{const x=sh.getContext('2d'),g=x.createRadialGradient(128,128,20,128,128,128);g.addColorStop(0,'rgba(0,0,0,.55)');g.addColorStop(1,'rgba(0,0,0,0)');x.fillStyle=g;x.fillRect(0,0,256,256)}
const shadow=new T.Mesh(new T.PlaneGeometry(17,17),new T.MeshBasicMaterial({map:new T.CanvasTexture(sh),transparent:true,depthWrite:false}));shadow.rotation.x=-Math.PI/2;shadow.position.set(.3,-.42,.3);scene.add(shadow);
// lampu berdiri (di sudut dekat meja kontak)
cyl(.4,.45,.1,0x2a2f45,-4.3,.05,4.1);cyl(.05,.05,1.9,0x2a2f45,-4.3,1,4.1);
const shade=cyl(.28,.42,.6,0xffc857,-4.3,2.2,4.1);shade.material.emissive.set(0x8a5a10);
box(.3,6,10,0x46528a,-5.15,2.8,0);box(10.3,6,.3,0x394374,-.15,2.8,-5.15);
box(.1,2.6,3.4,0xeef0fa,-4.97,3.4,0);box(.12,2.3,3.1,0xf7a072,-4.95,3.4,0);box(.14,2.3,.1,0xeef0fa,-4.94,3.4,0);

let g=item('tentang','Tentang','Guru matematika, pesepeda, penikmat hiphop.');
box(3.2,2,.1,0xe9edf5,-2.4,3.4,-4.95,g);
const cv=document.createElement('canvas');cv.width=512;cv.height=300;const k=cv.getContext('2d');
k.fillStyle='#235c4b';k.fillRect(0,0,512,300);k.fillStyle='#fff';k.font='bold 56px system-ui';k.textAlign='center';k.fillText('a² + b² = c²',256,170);
const bd=new T.Mesh(new T.PlaneGeometry(2.95,1.75),new T.MeshBasicMaterial({map:new T.CanvasTexture(cv)}));bd.position.set(-2.4,3.4,-4.88);g.add(bd);

g=item('tulisan','Tulisan','Catatan, ide, dan pemikiran.');
box(2.8,4.6,.2,0x5a3a28,3.2,2.3,-4.9,g);[1.75,4.65].forEach(x=>box(.15,4.6,.9,0x8a5a3c,x,2.3,-4.5,g));
const col=[0xff7a66,0xffc857,0x6fd3c1,0xa99cff,0xf4f1ea,0xff9ec4,0x6fb1ff];
[.2,1.7,3.2,4.6].forEach((y,r)=>{box(2.8,.12,.9,0x8a5a3c,3.2,y,-4.5,g);if(r<3)for(let i=0;i<8;i++){const h=1.2-(i+r)%3*.18;box(.24,h,.6,col[(i+r)%7],2.05+i*.32,y+h/2,-4.45,g)}});

g=item('karya','Karya','Proyek yang pernah dibangun.');
box(1.8,.18,4,0xe0b184,-4,1.7,0,g);[[-4.75,-1.8],[-3.25,-1.8],[-4.75,1.8],[-3.25,1.8]].forEach(p=>box(.14,1.6,.14,0x5b4636,p[0],.8,p[1],g));
box(.5,.06,.7,0x2a2f45,-4.4,1.82,0,g);box(.12,.5,.15,0x2a2f45,-4.45,2.05,0,g);box(.14,1.3,2.2,0x2a2f45,-4.4,2.8,0,g);
box(.02,1.1,2,0x6fd3c1,-4.31,2.8,0,g).material.emissive.set(0x1f6f63);box(.6,.06,1.5,0xf4f1ea,-3.6,1.82,0,g);
box(1.1,.2,1.1,0xffc857,-2.4,1,0);box(.2,1.2,1.1,0xffc857,-1.9,1.6,0);cyl(.08,.4,.9,0x2a2f45,-2.4,.45,0);

g=item('musik','Musik','Soundtrack hari ini.');
box(1.9,1.2,1.1,0xe86f7a,.2,.6,-4.4,g);box(1.3,.15,.9,0x2a2f45,.2,1.28,-4.4,g);cyl(.38,.38,.06,0x10131f,.05,1.39,-4.4,g);cyl(.1,.1,.08,0xffc857,.05,1.4,-4.4,g);
const disc=new T.Group();disc.position.set(.05,1.43,-4.4);g.add(disc);box(.25,.02,.05,0xffffff,.22,0,0,disc);

// karpet di tengah ruangan (hiasan, bukan item klik)
cyl(1.6,1.6,.05,0x6f5bd3,0,.03,0);cyl(1.15,1.15,.06,0x8e7cf0,0,.04,0);
// portal = poster ilustrasi di dinding (menggantikan salah satu poster anime)
g=item('portal','Portal','Semua tautan media sosial.');
{const c=document.createElement('canvas');c.width=300;c.height=420;const x=c.getContext('2d');
let gr=x.createLinearGradient(0,0,0,420);gr.addColorStop(0,'#1b2a5c');gr.addColorStop(1,'#0e1630');x.fillStyle=gr;x.fillRect(0,0,300,420);
for(let i=0;i<40;i++){x.fillStyle='rgba(255,255,255,'+(.2+Math.random()*.6)+')';x.fillRect((i*97)%300,(i*53)%240,2,2)}
gr=x.createRadialGradient(150,190,6,150,190,120);gr.addColorStop(0,'#fff');gr.addColorStop(.25,'#9ff3e4');gr.addColorStop(.6,'#6f5bd3');gr.addColorStop(1,'rgba(42,47,107,0)');x.fillStyle=gr;x.beginPath();x.arc(150,190,120,0,7);x.fill();
x.lineWidth=5;for(let i=0;i<4;i++){x.strokeStyle=i%2?'#ffffff99':'#6fd3c1aa';x.beginPath();for(let t=0;t<44;t++){const r=4+t*2.6+i*3,an=t*.3+i*1.6;x.lineTo(150+Math.cos(an)*r,190+Math.sin(an)*r)}x.stroke()}
x.strokeStyle='#ffc857';x.lineWidth=7;x.beginPath();x.ellipse(150,190,132,38,-.5,0,7);x.stroke();
[[48,86],[250,110],[62,300],[246,292]].forEach(q=>{x.fillStyle='#ff9b68';x.beginPath();x.arc(q[0],q[1],9,0,7);x.fill();x.strokeStyle='#ff9b6866';x.lineWidth=2;x.beginPath();x.moveTo(q[0],q[1]);x.lineTo(150,190);x.stroke()});
x.fillStyle='#fff';x.font='900 44px system-ui';x.textAlign='center';x.fillText('PORTAL',150,392);
box(.05,2.2,1.6,0xffffff,-4.98,3.7,-3.1,g);
const m=new T.Mesh(new T.PlaneGeometry(1.48,2.08),new T.MeshBasicMaterial({map:new T.CanvasTexture(c)}));m.position.set(-4.94,3.7,-3.1);m.rotation.y=Math.PI/2;g.add(m)}
g=item('perjalanan','Perjalanan','Cerita gowes dan pengalaman.');
const b=new T.Group();b.position.set(3.1,.8,4.7);b.rotation.y=-.25;g.add(b);
[-1.15,1.15].forEach(x=>add(new T.TorusGeometry(.7,.07,10,40),0x1d2133,x,0,0,b));
function tube(p,q,c){const a=new T.Vector3(...p,0),d=new T.Vector3(...q,0).sub(a),m=cyl(.055,.055,d.length(),c,0,0,0,b);m.position.copy(a).addScaledVector(d,.5);m.quaternion.setFromUnitVectors(new T.Vector3(0,1,0),d.normalize())}
const A=[-1.15,0],B=[-.15,0],C=[-.45,.9],D=[.75,.85];
[[A,B],[B,C],[A,C],[C,D],[D,B],[D,[1.15,0]],[D,[.65,1.18]],[C,[-.52,1.12]]].forEach(s=>tube(s[0],s[1],0xff5d73));
tube([-.75,1.14],[-.35,1.14],0x1d2133);tube([.55,1.18],[.95,1.22],0x1d2133);

g=item('kontak','Kontak','Kirim pesan atau sekadar menyapa.');
box(1.4,1,1.2,0xa06c48,-3,.5,3.4,g);box(.9,.08,.65,0xffffff,-3,1.05,3.4,g);box(.4,.03,.28,0xff7a66,-3,1.1,3.4,g);

cyl(.45,.35,.8,0xf4f1ea,-4.2,.4,-4.2);const leaves=[[0,1.5,.6],[.3,2,.42],[-.2,1.9,.4]].map(p=>add(new T.SphereGeometry(p[2],20,16),0x4fae7c,-4.2+p[0],p[1],-4.2));leaves.forEach(l=>l.userData.x=l.position.x);

// poster anime (gambar orisinal)
function poster(z,bg,hair,title){const c=document.createElement('canvas');c.width=300;c.height=420;const x=c.getContext('2d');
const f=(col,pts)=>{x.fillStyle=col;x.beginPath();pts.forEach((p,i)=>i?x.lineTo(...p):x.moveTo(...p));x.fill()};
const o=(col,a,b,rx,ry)=>{x.fillStyle=col;x.beginPath();x.ellipse(a,b,rx,ry,0,0,7);x.fill()};
f(bg,[[0,0],[300,0],[300,420],[0,420]]);for(let i=0;i<14;i++){const a=i*.449;f('#ffffff33',[[150,200],[150+400*Math.cos(a),200+400*Math.sin(a)],[150+400*Math.cos(a+.15),200+400*Math.sin(a+.15)]])}
f('#26304f',[[50,420],[90,290],[210,290],[250,420]]);o('#ffd9bd',150,205,76,90);
f(hair,[[55,235],[60,120],[110,70],[135,40],[160,75],[215,60],[205,95],[255,130],[235,240],[215,150],[180,190],[170,135],[130,185],[120,135],[80,200]]);
[118,182].forEach(a=>{o('#fff',a,215,18,22);o('#2a3b8f',a,218,12,18);o('#fff',a-4,209,5,6)});
x.strokeStyle='#8a3b3b';x.lineWidth=4;x.beginPath();x.arc(150,255,16,.3,2.8);x.stroke();
x.fillStyle='#fff';x.font='900 38px system-ui';x.textAlign='center';x.fillText(title,150,390);
box(.05,2.2,1.6,0xffffff,-4.98,3.7,z);const m=new T.Mesh(new T.PlaneGeometry(1.48,2.08),new T.MeshBasicMaterial({map:new T.CanvasTexture(c)}));m.position.set(-4.94,3.7,z);m.rotation.y=Math.PI/2;room.add(m)}
poster(3.1,'#3aa7a0','#f2b33d','MATH HERO');

// avatar
const me=new T.Group();me.position.set(.2,0,.2);room.add(me);
const grp=(x,y,p)=>{const g=new T.Group();g.position.set(x,y,0);p.add(g);return g};
const body=grp(0,1.15,me);box(.7,.9,.4,0x2f9e8f,0,.45,0,body);
add(new T.SphereGeometry(.34,24,18),0xd9a071,0,1.25,0,body);add(new T.SphereGeometry(.36,24,18,0,7,0,1.25),0x1c1410,0,1.28,-.02,body).rotation.x=-.3;
const eyes=[-.12,.12].map(x=>add(new T.SphereGeometry(.045,8,8),0x1c1410,x,1.26,.32,body));
const legs=[-.2,.2].map(x=>{const g=grp(x,1.15,me);box(.26,.55,.3,0x2b3356,0,-.25,0,g);const s=grp(0,-.52,g);box(.24,.6,.26,0x2b3356,0,-.28,0,s);box(.26,.14,.42,0xffffff,0,-.57,.08,s);g.shin=s;return g});
const arms=[-.47,.47].map(x=>{const g=grp(x,.8,body);box(.2,.75,.22,0x2f9e8f,0,-.33,0,g);add(new T.SphereGeometry(.12,12,10),0xd9a071,0,-.76,0,g);return g});
const book=box(.5,.35,.08,0xffc857,0,.35,.62,body);
const acts=[['type',-2.4,0,-1.57],['write',-2.4,-3.9,3.14],['read',3.1,-3.3,0],['dance',.2,-2.7,0],["fix",3.1,3.5,0],['wave',.2,.8,.75]];
let act=acts[5],path=[],until=3,prev=0;
function live(now){const t=now/1000,dt=Math.min(.05,t-prev);prev=t;
let arm=[0,0],leg=0,knee=0,y=1.15,lean=0,face=act[3],walk=false;
if(path.length){const p=path[0],dx=p[0]-me.position.x,dz=p[1]-me.position.z,d=Math.hypot(dx,dz);
if(d<.08){path.shift();if(!path.length)until=t+6+Math.random()*5}else{walk=true;face=Math.atan2(dx,dz);const s=Math.min(d,1.8*dt)/d;me.position.x+=dx*s;me.position.z+=dz*s}}
else if(t>until){const o=acts.filter(a=>a!==act);act=o[Math.random()*o.length|0];path=[[0,-.8],[act[1],act[2]]]}
const a=path.length?'walk':act[0],w=Math.sin(t*7);
if(walk){leg=w*.5;arm=[-w*.5,w*.5]}
else if(a==='type'){y=1.22;leg=-1.57;knee=1.57;arm=[-1.25+Math.sin(t*14)*.08,-1.25-Math.sin(t*14)*.08]}
else if(a==='write')arm=[0,-2.3+Math.sin(t*6)*.2];
else if(a==='read')arm=[-1.1,-1.1];
else if(a==='dance'){arm=[-2.5+w*.6,-2.5-w*.6];y=1.15+Math.abs(w)*.15;face+=Math.sin(t*3)*.5}
else if(a==='fix'){lean=.55;arm=[-1.3+w*.2,-1.3-w*.2]}
else if(a==='wave')arm=[0,-2.8+Math.sin(t*8)*.3];
me.rotation.y=face;body.position.y=y+Math.sin(t*2.1)*.018;body.rotation.x=lean;book.visible=a==='read';
// Kedipan singkat agar karakter terasa hidup.
const blink=(t%4.7)<.13?0.12:1;eyes.forEach(e=>e.scale.y=blink);
legs.forEach((g,i)=>{g.position.y=y;g.rotation.x=walk?(i?-leg:leg):leg;g.shin.rotation.x=knee});
arms.forEach((g,i)=>g.rotation.x=arm[i])}

// partikel debu cahaya
const PN=60,pg=new T.BufferGeometry(),pp=new Float32Array(PN*3),pv=[];
for(let i=0;i<PN;i++){pp.set([Math.random()*9-4.5,Math.random()*5,Math.random()*9-4.5],i*3);pv.push(.15+Math.random()*.3)}
pg.setAttribute('position',new T.BufferAttribute(pp,3));
const dust=new T.Points(pg,new T.PointsMaterial({color:0xfff0c8,size:.09,transparent:true,opacity:.55,depthWrite:false}));room.add(dust);
// pin penunjuk
const PINS={tentang:[-2.4,4.7,-4.8],tulisan:[3.2,5.4,-4.5],karya:[-4,3.7,0],musik:[.2,2.2,-4.4],portal:[-4.9,5.1,-3.1],perjalanan:[3.1,2.4,4.7],kontak:[-3,1.9,3.4]};
const pinBox=document.getElementById('pins'),pinEl={};
function hint(){const t=document.getElementById('roomTip');if(t)t.classList.add('gone')}
// interaksi
let sel=null;
const nav=document.getElementById('nav'),card=document.getElementById('card');
const CFG=JSON.parse(document.getElementById('roomData').textContent);
function pick(id){const c=CFG[id];if(!c)return;sel=id;card.hidden=false;card.textContent='';
const make=(t,v)=>{const n=document.createElement(t);n.textContent=v;card.append(n);return n};
const x=make('button','×');x.className='x';x.setAttribute('aria-label','Tutup');x.onclick=()=>{sel=null;card.hidden=true;[...nav.children].forEach(n=>n.classList.remove('on'));for(const k in pinEl)pinEl[k].classList.remove('on')};make('b',items[id].name);make('p',c.text);make('a','Buka →').href=c.url;hint();for(const k in pinEl)pinEl[k].classList.toggle('on',k===id);
[...nav.children].forEach(n=>n.classList.toggle('on',n.dataset.id===id))}
for(const id in items){if(!CFG[id])continue;const n=document.createElement('button');n.textContent=items[id].name;n.dataset.id=id;n.onclick=()=>{pick(id);menu(false)};nav.append(n);
if(PINS[id]){const b=document.createElement('button');b.className='pin';b.innerHTML='<i></i><span></span>';b.lastChild.textContent=items[id].name;b.onclick=()=>pick(id);b.onmouseenter=()=>hov(id);b.onmouseleave=()=>hov(null);pinBox.append(b);pinEl[id]=b}}
const mb=document.getElementById('menuBtn');
function menu(o){nav.classList.toggle('open',o);mb.setAttribute('aria-expanded',o?'true':'false');mb.classList.toggle('open',o)}
mb.onclick=()=>menu(!nav.classList.contains('open'));
addEventListener('keydown',e=>{if(e.key==='Escape')menu(false)});
let hovId=null;
function glow(id,on){const g=items[id]?.g;if(!g)return;g.traverse(o=>{const m=o.material;if(m&&m.emissive){if(m.userData.e0===undefined)m.userData.e0=m.emissive.getHex();m.emissive.setHex(on?0x3a2a12:m.userData.e0)}})}
function hov(id){if(id===hovId)return;if(hovId)glow(hovId,false);hovId=id;if(id)glow(id,true);for(const k in pinEl)pinEl[k].classList.toggle('hov',k===id);R.domElement.style.cursor=id?'pointer':''}
const AREA={tentang:[-2.4,3.4,-4.9,2.4],tulisan:[3.2,2.5,-4.5,2.8],karya:[-4,2.2,0,2.6],musik:[.2,1,-4.4,1.9],portal:[-4.9,3.7,-3.1,1.7],perjalanan:[3.1,.9,4.7,1.8],kontak:[-3,.8,3.4,1.7]};
const HV=new T.Vector3();
function hit(e){ray.setFromCamera({x:e.clientX/innerWidth*2-1,y:1-e.clientY/innerHeight*2},cam);let o=ray.intersectObjects(room.children,true).map(h=>h.object).find(m=>m.visible!==false&&m.material&&!m.isPoints);while(o&&!o.userData.id)o=o.parent;if(o&&CFG[o.userData.id])return o.userData.id;
// area sentuh diperluas: pilih benda terdekat di layar dalam radius
const ppu=innerHeight/(cam.top-cam.bottom);let best=null,bd=1;
for(const id in AREA){if(!CFG[id])continue;const q=AREA[id];HV.set(q[0],q[1],q[2]).applyMatrix4(room.matrixWorld).project(cam);const dx=(HV.x*.5+.5)*innerWidth-e.clientX,dy=(1-(HV.y*.5+.5))*innerHeight-e.clientY,d=Math.hypot(dx,dy)/(q[3]*ppu);if(d<bd){bd=d;best=id}}
return best}
const el=R.domElement,ray=new T.Raycaster();
el.onpointermove=e=>{if(e.pointerType==='touch')return;hov(hit(e))};
el.onpointerup=e=>{const id=hit(e);if(id)pick(id)};
function size(){
 const aspect=Math.max(.35,innerWidth/Math.max(1,innerHeight));
 // Pada layar tegak framing diperlebar secara proporsional agar kamar tetap terlihat utuh.
 const need=aspect<1?16.6:19.5,vh=aspect<1?Math.max(13.8,need/aspect):Math.max(13.2,Math.min(15.5,need/aspect));
 const viewHeight=vh,shift=aspect<1?vh*.04:vh*.03;
 cam.left=-viewHeight*aspect/2;cam.right=viewHeight*aspect/2;cam.top=viewHeight/2+shift;cam.bottom=-viewHeight/2+shift;
 cam.position.copy(CAMERA_POSITION);cam.lookAt(CAMERA_TARGET);cam.updateProjectionMatrix();R.setSize(innerWidth,innerHeight);
}
addEventListener('resize',size);size();
const t0Start=performance.now();
(function loop(now=0){requestAnimationFrame(loop);live(now);disc.rotation.y=now/400;leaves.forEach((l,i)=>l.position.x=l.userData.x+Math.sin(now/900+i)*.06);
for(const id in items){const s=items[id].g;s.position.y+=((id===sel?.25:0)-s.position.y)*.15}
const V=new T.Vector3();
 const e3=1-Math.pow(1-Math.min(1,(performance.now()-t0Start)/900),3);
 room.scale.setScalar(.92+.08*e3);
 const pa=dust.geometry.attributes.position;for(let i=0;i<PN;i++){let y=pa.getY(i)+pv[i]*.004;if(y>5)y=0;pa.setY(i,y);pa.setX(i,pa.getX(i)+Math.sin(now/1500+i)*.0015)}pa.needsUpdate=true;
 shade.material.emissiveIntensity=.8+Math.sin(now/700)*.1;
 for(const id in pinEl){const q=PINS[id];V.set(q[0],q[1]+(id===sel?.25:0),q[2]);V.applyMatrix4(room.matrixWorld).project(cam);const b=pinEl[id];b.style.transform=`translate(${(V.x*.5+.5)*innerWidth}px,${(1-(V.y*.5+.5))*innerHeight}px)`;b.style.opacity=e3}
 R.render(scene,cam)})();