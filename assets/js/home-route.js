/* Gambar jalan melewati tiap pemberhentian, lalu gerakkan sepeda ke pilihan pengunjung. */
(function(){
  var road=document.querySelector('[data-road]'); if(!road)return;
  var svg=road.querySelector('[data-path]'),rider=road.querySelector('[data-rider]');
  var dots=[].slice.call(road.querySelectorAll('[data-dot]')),lines=[].slice.call(svg.querySelectorAll('path'));
  var calm=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var stopsAt=[],now=0,goal=0,frame=0,current=0;

  var art=rider.querySelector('svg');
  function pedal(on){if(art&&art.pauseAnimations){if(on)art.unpauseAnimations();else art.pauseAnimations();}}
  pedal(false);

  function draw(){
    var box=road.getBoundingClientRect(),d='',prev=null,probe=lines[0];
    stopsAt=[];
    dots.forEach(function(dot){
      var r=dot.getBoundingClientRect(),x=r.left+r.width/2-box.left,y=r.top+r.height/2-box.top;
      if(!prev)d='M'+x+' 0L'+x+' '+y;
      else{var m=(prev.y+y)/2;d+='C'+prev.x+' '+m+' '+x+' '+m+' '+x+' '+y;}
      probe.setAttribute('d',d);stopsAt.push(probe.getTotalLength());prev={x:x,y:y};
    });
    lines.forEach(function(p){p.setAttribute('d',d);});
    now=goal=stopsAt[current]||0;place(1);
  }
  function place(dir){
    var p=lines[0].getPointAtLength(now),q=lines[0].getPointAtLength(now+dir*4);
    var flip=q.x<p.x-.5?-1:1;
    rider.style.transform='translate('+(p.x-rider.offsetWidth/2)+'px,'+(p.y-rider.offsetWidth*1.05)+'px) scaleX('+flip+')';
    rider.style.opacity=1;
  }
  function step(){
    var gap=goal-now,dir=gap<0?-1:1;
    now=Math.abs(gap)<2?goal:now+dir*Math.max(2,Math.abs(gap)*.07);
    place(dir);
    if(now===goal){frame=0;pedal(false);}else frame=requestAnimationFrame(step);
  }
  function ride(i){
    current=i;goal=stopsAt[i];
    if(calm){now=goal;place(1);return;}
    if(!frame&&now!==goal){pedal(true);frame=requestAnimationFrame(step);}
  }
  dots.forEach(function(dot,i){
    var link=dot.parentNode.querySelector('a');
    ['pointerenter','focus'].forEach(function(ev){link.addEventListener(ev,function(){ride(i);});});
  });
  // Di layar sentuh, sepeda mengikuti guliran halaman.
  if(window.matchMedia('(hover: none)').matches){
    window.addEventListener('scroll',function(){
      var mid=window.innerHeight*.6,best=0;
      dots.forEach(function(dot,i){if(dot.getBoundingClientRect().top<mid)best=i;});
      if(best!==current)ride(best);
    },{passive:true});
  }
  window.addEventListener('resize',draw);
  if(document.fonts&&document.fonts.ready)document.fonts.ready.then(draw);
  draw();
})();
