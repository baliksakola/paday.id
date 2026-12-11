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
