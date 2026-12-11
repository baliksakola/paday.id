(function(){
const R=document.getElementById('ride');if(!R)return;
const $=id=>document.getElementById(id);
const stage=R.querySelector('.ride-stage'),world=$('world'),road=$('road'),sky=$('sky'),sun=$('sun'),moon=$('moon'),stars=$('rstars'),dusk=$('dusk');
const lFar=$('lFar'),lMid=$('lMid'),lTrees=$('lTrees'),lFg=$('lFg');
const wR=$('wRear'),wF=$('wFront'),gSpd=$('gSpd'),gKm=$('gKm'),gCad=$('gCad'),hint=$('hint'),rbar=$('rbar'),rdot=$('rdot'),bike=$('bike');
const boards=[...R.querySelectorAll('.board')],chips=[...R.querySelectorAll('[data-jump]')];
const STEP=+R.dataset.step,N=+R.dataset.count;
const track=()=>parseFloat(getComputedStyle(R).getPropertyValue('--track'));
const keys=[[0,[255,205,160],[255,240,222]],[.35,[150,214,205],[246,238,224]],[.7,[20,33,61],[255,122,48]],[1,[8,13,28],[20,33,61]]];
const mix=(a,b,t)=>a.map((v,i)=>Math.round(v+(b[i]-v)*t));
function skyAt(p){for(let i=0;i<keys.length-1;i++){const a=keys[i],b=keys[i+1];if(p<=b[0]){const t=(p-a[0])/(b[0]-a[0]);return[mix(a[1],b[1],t),mix(a[2],b[2],t)];}}const l=keys[keys.length-1];return[l[1],l[2]];}
const rgb=c=>'rgb('+c.join(',')+')';
// kaki: 2-bone IK
const C={x:96,y:106},HIP={x:82,y:60},L1=38,L2=40,CR=17;
function setLeg(upper,lower,th){const px=C.x+CR*Math.cos(th),py=C.y+CR*Math.sin(th);let dx=px-HIP.x,dy=py-HIP.y,d=Math.min(Math.hypot(dx,dy),L1+L2-.5);
 const a=(L1*L1-L2*L2+d*d)/(2*d),h=Math.sqrt(Math.max(0,L1*L1-a*a)),ux=dx/d,uy=dy/d;
 const kx=HIP.x+ux*a+uy*h,ky=HIP.y+uy*a-ux*h;
 upper.setAttribute('x1',HIP.x);upper.setAttribute('y1',HIP.y);upper.setAttribute('x2',kx);upper.setAttribute('y2',ky);
 lower.setAttribute('x1',kx);lower.setAttribute('y1',ky);lower.setAttribute('x2',px);lower.setAttribute('y2',py);return[px,py];}
const legF=[$('legF'),$('legF2')],legB=[$('legB'),$('legB2')],crankL=$('crankL');
let s=0,target=0,lastS=0,lastT=performance.now(),spd=0,cad=0,H=0;
function rot(g,deg,cx,cy){g.setAttribute('transform','rotate('+deg+' '+cx+' '+cy+')');}
function draw(){
 const T=track(),p=Math.max(0,Math.min(1,s/T));
 world.style.transform='translate3d('+(-s)+'px,0,0)';
 road.style.backgroundPosition=(-s)+'px 0,'+(-s)+'px 30px,0 0';
 lFar.style.backgroundPositionX=(-s*.08)+'px';lMid.style.backgroundPositionX=(-s*.2)+'px';lTrees.style.backgroundPositionX=(-s*.5)+'px';lFg.style.backgroundPositionX=(-s*1.35)+'px';
 const wa=(s/35)*57.2958;rot(wR,wa,40,112);rot(wF,wa,172,112);
 const th=(s/35)*.62;const pf=setLeg(legF[0],legF[1],th);setLeg(legB[0],legB[1],th+Math.PI);
 crankL.setAttribute('x2',pf[0]);crankL.setAttribute('y2',pf[1]);
 const[c1,c2]=skyAt(p);sky.style.background='linear-gradient('+rgb(c1)+','+rgb(c2)+')';stage.style.background=rgb(c2);
 const night=Math.max(0,(p-.62)/.38);dusk.style.opacity=(.62*night).toFixed(3);stars.style.opacity=Math.max(0,(p-.72)/.2).toFixed(2);
 stage.classList.toggle('night',p>.74);
 const W=stage.clientWidth,Hh=stage.clientHeight;
 const sp=Math.min(1,p/.82);sun.style.left=(W*((W<761?.62:.08)+(W<761?.3:.84)*sp)-48)+'px';sun.style.top=(Hh*(.62-.5*Math.sin(Math.PI*sp))-48)+'px';sun.style.opacity=p>.85?Math.max(0,1-(p-.85)/.1):1;
 const mp=Math.max(0,(p-.7)/.3);moon.style.opacity=Math.min(1,mp*2.5);moon.style.left=(W*(.7+.2*mp)-35)+'px';moon.style.top=(Hh*(.5-.3*Math.sin(Math.PI*Math.min(1,mp)*.9))-35)+'px';
 // papan aktif
 let act=-1;boards.forEach((b,i)=>{const near=Math.abs(s-(i*STEP+180))<230;b.classList.toggle('on',near);if(near)act=i;});
 chips.forEach((c,i)=>c.classList.toggle('on',i===act));
 rbar.style.width=(p*100)+'%';rdot.style.left=(p*100)+'%';
 gKm.textContent=(p*42).toFixed(1);
 hint.classList.toggle('gone',s>60);
}
function loop(now){
 const dt=Math.max(1,now-lastT);target=window.scrollY-R.offsetTop+0; // posisi dalam stage
 const T=track();target=Math.max(0,Math.min(T,window.scrollY-(R.getBoundingClientRect().top+window.scrollY)+76*0));
 s+=(target-s)*.18;if(Math.abs(target-s)<.05)s=target;
 const v=Math.abs(s-lastS)/dt*1000;spd+=(Math.min(38,v*.045)-spd)*.15;cad+=(Math.min(110,v*.11)-cad)*.15;
 gSpd.textContent=Math.round(spd);gCad.textContent=Math.round(cad);
 if(s!==lastS||H===0){draw();H=1}
 lastS=s;lastT=now;requestAnimationFrame(loop);}
requestAnimationFrame(loop);
function jump(i){const top=R.getBoundingClientRect().top+window.scrollY;window.scrollTo({top:top+i*STEP+180,behavior:'smooth'});}
chips.forEach(c=>c.addEventListener('click',()=>jump(+c.dataset.jump)));
document.addEventListener('keydown',e=>{if(e.target.closest('input,textarea,select,[contenteditable]'))return;const rr=R.getBoundingClientRect();if(rr.bottom<0||rr.top>innerHeight)return;
 if(e.key==='ArrowRight'||e.key==='ArrowDown'&&false){window.scrollBy({top:260,behavior:'smooth'});}if(e.key==='ArrowLeft'){window.scrollBy({top:-260,behavior:'smooth'});}});
addEventListener('resize',()=>{H=0});
})();

/* Musik chiptune gowes: dibuat langsung dengan Web Audio, tanpa file eksternal. */
(function(){
 const btn=document.getElementById('rideMusicToggle');if(!btn)return;
 let ctx=null,timer=null,nextTime=0,step=0,master=null;
 const bpm=112,beat=60/bpm,stepTime=beat/4;
 const bass=[50,50,57,50,53,53,57,53,45,45,52,45,48,48,52,48];
 const melody=[74,null,69,71,74,null,76,74,69,null,66,69,71,null,69,66];
 function tone(freq,start,duration,type,volume){
  const osc=ctx.createOscillator(),gain=ctx.createGain();
  osc.type=type;osc.frequency.setValueAtTime(freq,start);
  gain.gain.setValueAtTime(.0001,start);gain.gain.exponentialRampToValueAtTime(volume,start+.012);
  gain.gain.exponentialRampToValueAtTime(.0001,start+duration);
  osc.connect(gain);gain.connect(master);osc.start(start);osc.stop(start+duration+.02);
 }
 function kick(t){
  const o=ctx.createOscillator(),g=ctx.createGain();o.type='sine';
  o.frequency.setValueAtTime(125,t);o.frequency.exponentialRampToValueAtTime(42,t+.12);
  g.gain.setValueAtTime(.22,t);g.gain.exponentialRampToValueAtTime(.001,t+.14);
  o.connect(g);g.connect(master);o.start(t);o.stop(t+.15);
 }
 function hat(t){
  const n=ctx.createBufferSource(),b=ctx.createBuffer(1,Math.floor(ctx.sampleRate*.045),ctx.sampleRate),d=b.getChannelData(0);
  for(let i=0;i<d.length;i++)d[i]=Math.random()*2-1;
  n.buffer=b;const f=ctx.createBiquadFilter();f.type='highpass';f.frequency.value=6500;
  const g=ctx.createGain();g.gain.setValueAtTime(.045,t);g.gain.exponentialRampToValueAtTime(.001,t+.04);
  n.connect(f);f.connect(g);g.connect(master);n.start(t);n.stop(t+.05);
 }
 function tick(){
  while(nextTime<ctx.currentTime+.12){
   const i=step%16,t=nextTime;
   if(i%4===0)kick(t);
   if(i%2===0)hat(t);
   tone(440*Math.pow(2,(bass[i]-69)/12),t,stepTime*.88,'triangle',.12);
   if(melody[i]!==null)tone(440*Math.pow(2,(melody[i]-69)/12),t,stepTime*.72,'square',.045);
   if(i===4||i===12)tone(440*Math.pow(2,(bass[i]+12-69)/12),t,stepTime*1.5,'triangle',.055);
   step++;nextTime+=stepTime;
  }
 }
 async function start(){
  const AC=window.AudioContext||window.webkitAudioContext;if(!AC){btn.title='Browser tidak mendukung Web Audio';return;}
  ctx=ctx||new AC();await ctx.resume();
  master=ctx.createGain();master.gain.value=.42;master.connect(ctx.destination);
  step=0;nextTime=ctx.currentTime+.04;tick();timer=window.setInterval(tick,25);
  btn.classList.add('is-playing');btn.setAttribute('aria-pressed','true');btn.textContent='♫';btn.title='Matikan musik pixel gowes';
 }
 function stop(){
  if(timer!==null)window.clearInterval(timer);timer=null;
  if(master&&ctx){const g=master;g.gain.setTargetAtTime(.0001,ctx.currentTime,.04);window.setTimeout(()=>{try{g.disconnect()}catch(e){}},250);}
  master=null;btn.classList.remove('is-playing');btn.setAttribute('aria-pressed','false');btn.title='Putar musik pixel gowes';
 }
 btn.addEventListener('click',async()=>{if(timer!==null)stop();else await start();});
 document.addEventListener('visibilitychange',()=>{if(document.hidden&&timer!==null)stop();});
})();

