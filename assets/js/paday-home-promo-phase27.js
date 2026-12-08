(function(){
  'use strict';
  var timer=document.querySelector('[data-home-promo-countdown]');
  if(!timer)return;
  var end=Date.parse(timer.getAttribute('data-end')||'');
  if(!Number.isFinite(end)){timer.hidden=true;return;}
  var fields={days:timer.querySelector('[data-promo-days]'),hours:timer.querySelector('[data-promo-hours]'),minutes:timer.querySelector('[data-promo-minutes]'),seconds:timer.querySelector('[data-promo-seconds]')};
  function pad(n){return String(n).padStart(2,'0');}
  function update(){
    var remaining=Math.max(0,Math.floor((end-Date.now())/1000));
    var days=Math.floor(remaining/86400);remaining%=86400;
    var hours=Math.floor(remaining/3600);remaining%=3600;
    var minutes=Math.floor(remaining/60);var seconds=remaining%60;
    if(fields.days)fields.days.textContent=pad(days);
    if(fields.hours)fields.hours.textContent=pad(hours);
    if(fields.minutes)fields.minutes.textContent=pad(minutes);
    if(fields.seconds)fields.seconds.textContent=pad(seconds);
    if(end<=Date.now()){
      var banner=timer.closest('.home-promo-wrap');
      if(banner)banner.remove();
      clearInterval(interval);
    }
  }
  update();
  var interval=window.setInterval(update,1000);
})();
