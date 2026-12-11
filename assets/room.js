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
const lamp=new T.PointLight(0xffb45c,.8,9);lamp.position.set(-3.8,3,-.5);scene.add(lamp);
const ambientGlow=new T.PointLight(0x8fc9ff,.22,12);ambientGlow.position.set(3,4,1);scene.add(ambientGlow);

const mat=c=>new T.MeshStandardMaterial({color:c,roughness:.8});
function add(geo,c,x,y,z,g=room){const m=new T.Mesh(geo,mat(c));m.position.set(x,y,z);m.castShadow=m.receiveShadow=true;g.add(m);return m}
const box=(w,h,d,c,x,y,z,g)=>add(new T.BoxGeometry(w,h,d),c,x,y,z,g);
const cyl=(a,b,h,c,x,y,z,g)=>add(new T.CylinderGeometry(a,b,h,32),c,x,y,z,g);
const items={};
function item(id,name,text){const g=new T.Group();g.userData.id=id;room.add(g);items[id]={g,name,text};return g}

// lantai, dinding, jendela
box(10,.4,10,0xc8956a,0,-.2,0);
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

g=item('portal','Portal','Semua tautan media sosial.');
cyl(2.2,2.2,.05,0x6f5bd3,.2,.03,.2,g);cyl(1.7,1.7,.06,0x8e7cf0,.2,.04,.2,g);

g=item('perjalanan','Perjalanan','Cerita gowes dan pengalaman.');
const b=new T.Group();b.position.set(2.4,.8,2.8);b.rotation.y=-.25;g.add(b);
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
poster(-3.1,'#ff6f61','#2b2150','SKY RIDER');poster(3.1,'#3aa7a0','#f2b33d','MATH HERO');

// avatar
const me=new T.Group();me.position.set(.2,0,.2);room.add(me);
const grp=(x,y,p)=>{const g=new T.Group();g.position.set(x,y,0);p.add(g);return g};
const body=grp(0,1.15,me);box(.7,.9,.4,0x2f9e8f,0,.45,0,body);
add(new T.SphereGeometry(.34,24,18),0xd9a071,0,1.25,0,body);add(new T.SphereGeometry(.36,24,18,0,7,0,1.25),0x1c1410,0,1.28,-.02,body).rotation.x=-.3;
const eyes=[-.12,.12].map(x=>add(new T.SphereGeometry(.045,8,8),0x1c1410,x,1.26,.32,body));
const legs=[-.2,.2].map(x=>{const g=grp(x,1.15,me);box(.26,.55,.3,0x2b3356,0,-.25,0,g);const s=grp(0,-.52,g);box(.24,.6,.26,0x2b3356,0,-.28,0,s);box(.26,.14,.42,0xffffff,0,-.57,.08,s);g.shin=s;return g});
const arms=[-.47,.47].map(x=>{const g=grp(x,.8,body);box(.2,.75,.22,0x2f9e8f,0,-.33,0,g);add(new T.SphereGeometry(.12,12,10),0xd9a071,0,-.76,0,g);return g});
const book=box(.5,.35,.08,0xffc857,0,.35,.62,body);
const acts=[['type',-2.4,0,-1.57],['write',-2.4,-3.9,3.14],['read',3.1,-3.3,0],['dance',.2,-2.7,0],['fix',2.4,1.8,0],['wave',.2,.8,.75]];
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

// interaksi
let sel=null;
const nav=document.getElementById('nav'),card=document.getElementById('card');
const CFG=JSON.parse(document.getElementById('roomData').textContent);
function pick(id){const c=CFG[id];if(!c)return;sel=id;card.hidden=false;card.textContent='';
const make=(t,v)=>{const n=document.createElement(t);n.textContent=v;card.append(n);return n};
make('b',items[id].name);make('p',c.text);make('a','Buka →').href=c.url;
[...nav.children].forEach(n=>n.classList.toggle('on',n.dataset.id===id))}
for(const id in items){if(!CFG[id])continue;const n=document.createElement('button');n.textContent=items[id].name;n.dataset.id=id;n.onclick=()=>pick(id);nav.append(n)}
const el=R.domElement,ray=new T.Raycaster();
el.onpointerup=e=>{
ray.setFromCamera({x:e.clientX/innerWidth*2-1,y:1-e.clientY/innerHeight*2},cam);
let o=ray.intersectObjects(room.children,true)[0]?.object;while(o&&!o.userData.id)o=o.parent;if(o)pick(o.userData.id)};
function size(){
 const aspect=Math.max(.35,innerWidth/Math.max(1,innerHeight));
 // Pada layar tegak framing diperlebar secara proporsional agar kamar tetap terlihat utuh.
 const viewHeight=aspect<1?25.5:13.8;
 cam.left=-viewHeight*aspect/2;cam.right=viewHeight*aspect/2;cam.top=viewHeight/2;cam.bottom=-viewHeight/2;
 cam.position.copy(CAMERA_POSITION);cam.lookAt(CAMERA_TARGET);cam.updateProjectionMatrix();R.setSize(innerWidth,innerHeight);
}
addEventListener('resize',size);size();
(function loop(now=0){requestAnimationFrame(loop);live(now);disc.rotation.y=now/400;leaves.forEach((l,i)=>l.position.x=l.userData.x+Math.sin(now/900+i)*.06);
for(const id in items){const s=items[id].g;s.position.y+=((id===sel?.25:0)-s.position.y)*.15}
R.render(scene,cam)})();