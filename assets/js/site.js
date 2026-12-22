(function(){
var r=document.documentElement;
function applyTheme(t){if(t==='light'||t==='dark')r.dataset.theme=t}
var themeRev=r.dataset.themeRev||'1';
document.querySelectorAll('[data-theme-toggle]').forEach(function(tb){tb.addEventListener('click',function(){var t=r.dataset.theme==='dark'?'light':'dark';applyTheme(t);try{localStorage.setItem('df-theme-pref',JSON.stringify({rev:themeRev,mode:t}))}catch(e){}})});
window.addEventListener('storage',function(e){if(e.key==='df-theme-pref'){try{var p=JSON.parse(e.newValue||'null');if(p&&p.rev===themeRev)applyTheme(p.mode)}catch(x){}}});
/* muncul saat digulir */
var els=document.querySelectorAll('[data-reveal]');
if('IntersectionObserver' in window){var io=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target)}})},{threshold:.1});els.forEach(function(el){io.observe(el)})}
else els.forEach(function(el){el.classList.add('in')});
/* sorotan mengikuti kursor pada kotak bento */
if(matchMedia('(pointer:fine)').matches)document.addEventListener('pointermove',function(e){var t=e.target.closest&&e.target.closest('.tile');if(!t)return;var b=t.getBoundingClientRect();t.style.setProperty('--mx',(e.clientX-b.left)+'px');t.style.setProperty('--my',(e.clientY-b.top)+'px')},{passive:true});
/* hitung naik */
document.querySelectorAll('[data-count]').forEach(function(el){var n=+el.dataset.count;if(!n||matchMedia('(prefers-reduced-motion:reduce)').matches)return;var t0=null;el.textContent='0';
function step(t){if(t0===null)t0=t;var p=Math.min((t-t0)/900,1);el.textContent=Math.round(n*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(step)}setTimeout(function(){requestAnimationFrame(step)},300)});
/* testimoni bergantian */
document.querySelectorAll('[data-quotes]').forEach(function(box){var q=box.querySelectorAll('.q'),d=box.querySelectorAll('.dots i'),i=0,timer;if(q.length<2)return;
function show(n){q[i].classList.remove('on');if(d[i])d[i].classList.remove('on');i=n%q.length;q[i].classList.add('on');if(d[i])d[i].classList.add('on')}
function start(){timer=setInterval(function(){show(i+1)},6500)}start();
d.forEach(function(x,n){x.addEventListener('click',function(){clearInterval(timer);show(n);start()})})});
/* penanda menu aktif */
var home=document.body.dataset.page==='home',spy=[].slice.call(document.querySelectorAll('[data-spy]')),last='';
function set(id){if(id===last)return;last=id;spy.forEach(function(a){var on=a.dataset.spy===id;a.classList.toggle('is-active',on);if(on)a.setAttribute('aria-current','true');else a.removeAttribute('aria-current')})}
if(home){var ids=[['layanan','layanan'],['produk','produk'],['portfolio','portfolio'],['profil','profil'],['kontak','kontak']],tick=false;
function f(){tick=false;var y=innerHeight*.45,cur='beranda',best=-1e9;
ids.forEach(function(p){var el=document.getElementById(p[1]);if(!el)return;var t=el.getBoundingClientRect().top;if(t<=y&&t>best){best=t;cur=p[0]}});
if(scrollY<120)cur='beranda';if(innerHeight+scrollY>=document.documentElement.scrollHeight-4)cur='kontak';set(cur)}
addEventListener('scroll',function(){if(!tick){tick=true;requestAnimationFrame(f)}},{passive:true});f()}
else{var a0=document.querySelector('.nav a.is-active');last=a0?a0.dataset.spy:''}
/* Interaksi beranda Phase 22 */
if(home){
  var progress=document.querySelector('[data-scroll-progress]'),header=document.querySelector('[data-header]'),backTop=document.querySelector('[data-back-top]'),scrollQueued=false;
  function updateHomeScroll(){
    scrollQueued=false;
    var max=document.documentElement.scrollHeight-innerHeight;
    var pct=max>0?Math.min(100,Math.max(0,(scrollY/max)*100)):0;
    if(progress)progress.style.width=pct+'%';
    if(header)header.classList.toggle('is-scrolled',scrollY>24);
    if(backTop)backTop.classList.toggle('is-visible',scrollY>520);
  }
  addEventListener('scroll',function(){if(!scrollQueued){scrollQueued=true;requestAnimationFrame(updateHomeScroll)}},{passive:true});
  updateHomeScroll();
  if(backTop)backTop.addEventListener('click',function(){window.scrollTo({top:0,behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'})});

  /* Produk dan testimoni: tombol + drag/trackpad + keyboard */
  document.querySelectorAll('[data-home-carousel]').forEach(function(shell){
    var track=shell.querySelector('[data-carousel-track]');if(!track)return;
    var prev=shell.querySelector('[data-carousel-prev]'),next=shell.querySelector('[data-carousel-next]');
    function step(){var card=track.firstElementChild;return card?Math.max(card.getBoundingClientRect().width+16,220):280}
    function move(dir){track.scrollBy({left:step()*dir,behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'})}
    if(prev)prev.addEventListener('click',function(){move(-1)});
    if(next)next.addEventListener('click',function(){move(1)});
    track.addEventListener('keydown',function(e){if(e.key==='ArrowRight'){e.preventDefault();move(1)}if(e.key==='ArrowLeft'){e.preventDefault();move(-1)}});
    function updateButtons(){var end=track.scrollWidth-track.clientWidth-4;if(prev)prev.disabled=track.scrollLeft<=4;if(next)next.disabled=track.scrollLeft>=end}
    track.addEventListener('scroll',updateButtons,{passive:true});addEventListener('resize',updateButtons);updateButtons();
  });

  /* Pencarian produk dan filter kategori langsung di beranda */
  var discovery=document.querySelector('[data-home-product-grid]');
  if(discovery){
    var search=document.querySelector('[data-home-product-search]'),items=[].slice.call(discovery.querySelectorAll('[data-home-product-item]'));
    var filters=[].slice.call(document.querySelectorAll('[data-home-category]')),count=document.querySelector('[data-home-product-count]'),empty=document.querySelector('[data-home-product-empty]'),active='all';
    var wishlistFilter=document.querySelector('[data-home-wishlist-filter]'),wishlistCount=document.querySelector('[data-home-wishlist-count]'),wishlistKey='paday-home-wishlist-v1',favoriteIds=[];
    try{var storedFavorites=JSON.parse(localStorage.getItem(wishlistKey)||'[]');if(Array.isArray(storedFavorites))favoriteIds=storedFavorites.map(String).slice(0,500)}catch(ignore){}
    var onlyFavorites=false;
    function applyHomeProducts(){
      var q=search?search.value.trim().toLocaleLowerCase('id'):'';var shown=0;
      items.forEach(function(card){var text=(card.dataset.search||'').toLocaleLowerCase('id'),cat=card.dataset.category||'0',isFavorite=favoriteIds.indexOf(String(card.dataset.productId))!==-1;var visible=(!q||text.indexOf(q)!==-1)&&(active==='all'||cat===active)&&(!onlyFavorites||isFavorite);card.hidden=!visible;if(visible)shown++});
      filters.forEach(function(btn){var on=(btn.dataset.homeCategory||'all')===active;btn.classList.toggle('is-active',on);btn.setAttribute('aria-pressed',on?'true':'false')});
      if(count)count.textContent=shown+' dari '+items.length+' produk';if(empty)empty.hidden=shown!==0;
      if(wishlistFilter){wishlistFilter.classList.toggle('is-active',onlyFavorites);wishlistFilter.setAttribute('aria-pressed',onlyFavorites?'true':'false')}
      if(wishlistCount)wishlistCount.textContent=String(favoriteIds.length);
    }
    if(search)search.addEventListener('input',applyHomeProducts);
    filters.forEach(function(btn){btn.addEventListener('click',function(){active=btn.dataset.homeCategory||'all';applyHomeProducts()})});
    if(wishlistFilter)wishlistFilter.addEventListener('click',function(){onlyFavorites=!onlyFavorites;applyHomeProducts()});
    applyHomeProducts();
  }
  /* Tombol konsultasi WhatsApp muncul setelah pengunjung mulai menjelajah */
  var waFloat=document.querySelector('[data-home-wa-float]');
  if(waFloat){var waTick=false;function updateWaFloat(){waTick=false;var visible=scrollY>260;waFloat.classList.toggle('is-visible',visible);waFloat.setAttribute('tabindex',visible?'0':'-1')}addEventListener('scroll',function(){if(!waTick){waTick=true;requestAnimationFrame(updateWaFloat)}},{passive:true});updateWaFloat()}


  /* Phase 26: riwayat lokal dan rekomendasi berdasarkan kategori terakhir dilihat */
  var recentHomeKey='paday-home-recent-v1',recentHomeIds=[];
  try{var recentStored=JSON.parse(localStorage.getItem(recentHomeKey)||'[]');if(Array.isArray(recentStored))recentHomeIds=recentStored.map(function(x){return String(x).replace(/[^0-9]/g,'')}).filter(Boolean).slice(0,8)}catch(ignore){}
  function homeProductCards(){return [].slice.call(document.querySelectorAll('[data-home-product-item]'))}
  function rememberHomeProduct(card){
    if(!card||!card.dataset.productId)return;
    var id=String(card.dataset.productId).replace(/[^0-9]/g,'');if(!id)return;
    recentHomeIds=recentHomeIds.filter(function(x){return x!==id});recentHomeIds.unshift(id);recentHomeIds=recentHomeIds.slice(0,8);
    try{localStorage.setItem(recentHomeKey,JSON.stringify(recentHomeIds))}catch(ignore){}
    renderHomePersonalShelves();
  }
  function renderHomePersonalShelves(){
    var cards=homeProductCards(),byId={};cards.forEach(function(card){var id=String(card.dataset.productId||'');if(id&&!byId[id])byId[id]=card});
    var recentSection=document.querySelector('[data-home-recent-section]'),recentList=document.querySelector('[data-home-recent-list]'),recommendSection=document.querySelector('[data-home-recommend-section]'),recommendList=document.querySelector('[data-home-recommend-list]');
    if(!recentSection||!recentList||!recommendSection||!recommendList)return;
    function miniCard(card,label){
      var d=card.dataset,article=document.createElement('article');article.className='home-mini-card';
      var link=document.createElement('a');link.className='home-mini-card-link';link.href=d.productUrl||'katalog.php';
      if(d.productImage){var img=document.createElement('img');img.src=d.productImage;img.alt='';img.loading='lazy';img.decoding='async';link.appendChild(img)}
      var content=document.createElement('span');content.className='home-mini-card-copy';
      var category=document.createElement('small');category.textContent=d.productCategoryName||'Produk digital';
      var title=document.createElement('b');title.textContent=d.productName||'Produk digital';
      var price=document.createElement('strong');var amount=Number(d.productPrice)||0;price.textContent=amount===0?'Gratis':new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(amount);
      content.append(category,title,price);link.appendChild(content);article.appendChild(link);
      if(label){var badge=document.createElement('span');badge.className='home-mini-badge';badge.textContent=label;article.appendChild(badge)}
      return article;
    }
    var recent=recentHomeIds.map(function(id){return byId[id]}).filter(Boolean);
    recentList.replaceChildren();recent.slice(0,4).forEach(function(card){recentList.appendChild(miniCard(card,'Terakhir dilihat'))});
    recentSection.hidden=recent.length===0;
    var recommended=[];
    if(recent.length){var categoryId=recent[0].dataset.productCategory||'0',seen=recentHomeIds.slice();recommended=cards.filter(function(card){return (card.dataset.productCategory||'0')===categoryId&&seen.indexOf(String(card.dataset.productId))===-1}).filter(function(card,index,array){return array.findIndex(function(other){return other.dataset.productId===card.dataset.productId})===index}).slice(0,4)}
    recommendList.replaceChildren();recommended.forEach(function(card){recommendList.appendChild(miniCard(card,'Rekomendasi'))});
    recommendSection.hidden=recommended.length===0;
  }
  renderHomePersonalShelves();
  document.addEventListener('click',function(e){var link=e.target.closest&&e.target.closest('a'),card=link&&link.closest('[data-home-product-item]');if(card&&link.href&&link.href.indexOf('produk.php')!==-1)rememberHomeProduct(card)},true);
  var clearRecent=document.querySelector('[data-home-recent-clear]');if(clearRecent)clearRecent.addEventListener('click',function(){recentHomeIds=[];try{localStorage.removeItem(recentHomeKey)}catch(ignore){}renderHomePersonalShelves()});

  /* Phase 24: pratinjau cepat dan rekomendasi satu kategori */
  var quickDialog=document.querySelector('[data-home-quick-dialog]');
  if(quickDialog){
    var quickNodes={
      image:quickDialog.querySelector('[data-home-quick-image]'),
      placeholder:quickDialog.querySelector('[data-home-quick-placeholder]'),
      category:quickDialog.querySelector('[data-home-quick-category]'),
      badge:quickDialog.querySelector('[data-home-quick-badge]'),
      name:quickDialog.querySelector('[data-home-quick-name]'),
      description:quickDialog.querySelector('[data-home-quick-description]'),
      price:quickDialog.querySelector('[data-home-quick-price]'),
      link:quickDialog.querySelector('[data-home-quick-link]'),
      relatedWrap:quickDialog.querySelector('[data-home-quick-related-wrap]'),
      related:quickDialog.querySelector('[data-home-quick-related]')
    };
    var homeCards=[].slice.call(document.querySelectorAll('[data-home-product-item]'));
    function rupiah(n){return new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(Math.max(0,Number(n)||0))}
    function openQuick(card){
      rememberHomeProduct(card);
      var d=card.dataset;
      quickNodes.name.textContent=d.productName||'Produk digital';
      quickNodes.description.textContent=d.productDescription||'Informasi produk belum tersedia.';
      quickNodes.category.textContent=(d.productCategoryName||'Produk digital').toLocaleUpperCase('id');
      quickNodes.link.href=d.productUrl||'katalog.php';
      quickNodes.price.replaceChildren();
      var price=Number(d.productPrice)||0,old=Number(d.productOldPrice)||0;
      if(old>price){var strike=document.createElement('s');strike.textContent=rupiah(old);quickNodes.price.appendChild(strike)}
      var strong=document.createElement('strong');strong.textContent=price===0?'Gratis':rupiah(price);quickNodes.price.appendChild(strong);
      if(d.productBadge){quickNodes.badge.textContent=d.productBadge;quickNodes.badge.hidden=false}else{quickNodes.badge.hidden=true}
      if(d.productImage){quickNodes.image.src=d.productImage;quickNodes.image.alt=d.productName||'Gambar produk';quickNodes.image.hidden=false;quickNodes.placeholder.hidden=true}
      else{quickNodes.image.removeAttribute('src');quickNodes.image.hidden=true;quickNodes.placeholder.hidden=false}
      quickNodes.related.replaceChildren();
      var related=homeCards.filter(function(other){return other!==card&&other.dataset.productCategory===d.productCategory}).slice(0,3);
      related.forEach(function(other){
        var link=document.createElement('a');link.href=other.dataset.productUrl||'katalog.php';
        var title=document.createElement('b');title.textContent=other.dataset.productName||'Produk';
        var amount=document.createElement('span');var n=Number(other.dataset.productPrice)||0;amount.textContent=n===0?'Gratis':rupiah(n);
        link.append(title,amount);quickNodes.related.appendChild(link);
      });
      quickNodes.relatedWrap.hidden=related.length===0;
      if(typeof quickDialog.showModal==='function')quickDialog.showModal();else quickDialog.setAttribute('open','');
    }
    document.addEventListener('click',function(e){
      var trigger=e.target.closest&&e.target.closest('[data-home-quick-view]');
      if(trigger){var card=trigger.closest('[data-home-product-item]');if(card){e.preventDefault();openQuick(card)}}
    });
    quickDialog.querySelectorAll('[data-home-quick-close]').forEach(function(btn){btn.addEventListener('click',function(){quickDialog.close?quickDialog.close():quickDialog.removeAttribute('open')})});
    quickDialog.addEventListener('click',function(e){if(e.target===quickDialog)quickDialog.close?quickDialog.close():quickDialog.removeAttribute('open')});
    document.addEventListener('keydown',function(e){if(e.key==='Escape'&&quickDialog.open)quickDialog.close()});
  }

  /* Phase 25: wishlist lokal, perbandingan maksimal tiga produk, dan berbagi produk */
  if(discovery){
  var compareDialog=document.querySelector('[data-home-compare-dialog]'),compareBar=document.querySelector('[data-home-compare-bar]'),compareContent=document.querySelector('[data-home-compare-content]'),compareIds=[];
  var actionToast=document.querySelector('[data-home-action-toast]'),toastTimer=null;
  function showHomeToast(message){if(!actionToast)return;actionToast.textContent=message;actionToast.classList.add('is-visible');if(toastTimer)clearTimeout(toastTimer);toastTimer=setTimeout(function(){actionToast.classList.remove('is-visible')},2600)}
  function productCardForId(id){return document.querySelector('[data-home-product-item][data-product-id="'+String(id).replace(/[^0-9]/g,'')+'"]')}
  function syncWishlistButtons(){
    document.querySelectorAll('[data-home-wishlist-toggle]').forEach(function(btn){var card=btn.closest('[data-home-product-item]'),id=card?String(card.dataset.productId):'',on=favoriteIds.indexOf(id)!==-1;btn.classList.toggle('is-saved',on);btn.setAttribute('aria-pressed',on?'true':'false');btn.setAttribute('aria-label',on?'Hapus dari favorit':'Simpan ke favorit');btn.title=on?'Hapus dari favorit':'Simpan ke favorit';var label=btn.querySelector('.home-product-action-label');if(label)label.textContent=on?'Tersimpan':'Favorit';var icon=btn.querySelector('[aria-hidden="true"]');if(icon)icon.textContent=on?'♥':'♡'});
  }
  function syncCompareButtons(){
    document.querySelectorAll('[data-home-compare-toggle]').forEach(function(btn){var card=btn.closest('[data-home-product-item]'),id=card?String(card.dataset.productId):'',on=compareIds.indexOf(id)!==-1;btn.classList.toggle('is-selected',on);btn.setAttribute('aria-pressed',on?'true':'false');btn.setAttribute('aria-label',on?'Batalkan perbandingan':'Bandingkan produk');var label=btn.querySelector('.home-product-action-label');if(label)label.textContent=on?'Dipilih':'Bandingkan'});
    var n=document.querySelector('[data-home-compare-count]'),open=document.querySelector('[data-home-compare-open]');if(n)n.textContent=String(compareIds.length);if(compareBar)compareBar.hidden=compareIds.length===0;if(open)open.disabled=compareIds.length<2;
  }
  syncWishlistButtons();syncCompareButtons();
  document.addEventListener('click',function(e){
    var wish=e.target.closest&&e.target.closest('[data-home-wishlist-toggle]');
    if(wish){var wc=wish.closest('[data-home-product-item]');if(!wc)return;var wid=String(wc.dataset.productId),wi=favoriteIds.indexOf(wid);if(wi===-1){favoriteIds.push(wid);showHomeToast('Produk disimpan ke favorit.')}else{favoriteIds.splice(wi,1);showHomeToast('Produk dihapus dari favorit.')}try{localStorage.setItem(wishlistKey,JSON.stringify(favoriteIds))}catch(ignore){}syncWishlistButtons();if(search)search.dispatchEvent(new Event('input'));return}
    var compare=e.target.closest&&e.target.closest('[data-home-compare-toggle]');
    if(compare){var cc=compare.closest('[data-home-product-item]');if(!cc)return;var cid=String(cc.dataset.productId),ci=compareIds.indexOf(cid);if(ci!==-1){compareIds.splice(ci,1);showHomeToast('Produk dihapus dari daftar perbandingan.')}else if(compareIds.length>=3){showHomeToast('Maksimal 3 produk dapat dibandingkan.');return}else{compareIds.push(cid);showHomeToast('Produk ditambahkan ke perbandingan.')}syncCompareButtons();return}
    var share=e.target.closest&&e.target.closest('[data-home-share]');
    if(share){var sc=share.closest('[data-home-product-item]');if(!sc)return;var sd=sc.dataset,shareUrl=new URL(sd.productUrl||'katalog.php',location.href).href,shareData={title:sd.productName||'Produk PADAY.ID',text:'Lihat produk '+(sd.productName||'')+' di PADAY.ID',url:shareUrl};
      if(navigator.share){navigator.share(shareData).then(function(){showHomeToast('Produk berhasil dibagikan.')}).catch(function(err){if(err&&err.name!=='AbortError')showHomeToast('Produk belum berhasil dibagikan.')})}
      else{var copyPromise=navigator.clipboard&&navigator.clipboard.writeText?navigator.clipboard.writeText(shareUrl):Promise.reject();copyPromise.then(function(){showHomeToast('Link produk disalin.')}).catch(function(){var ta=document.createElement('textarea');ta.value=shareUrl;ta.setAttribute('readonly','');ta.style.position='fixed';ta.style.opacity='0';document.body.appendChild(ta);ta.select();var ok=false;try{ok=document.execCommand('copy')}catch(ignore){}ta.remove();showHomeToast(ok?'Link produk disalin.':'Salin link dari halaman detail produk.')})}
    }
  });
  function openCompare(){
    if(!compareDialog||!compareContent||compareIds.length<2)return;
    compareContent.replaceChildren();var table=document.createElement('table');table.className='home-compare-table';var head=document.createElement('thead'),hr=document.createElement('tr'),blank=document.createElement('th');blank.textContent='Informasi';hr.appendChild(blank);
    var cards=compareIds.map(productCardForId).filter(Boolean);
    cards.forEach(function(card){var th=document.createElement('th');th.textContent=card.dataset.productName||'Produk';hr.appendChild(th)});head.appendChild(hr);table.appendChild(head);
    var body=document.createElement('tbody');
    [['Kategori',function(c){return c.dataset.productCategoryName||'Lainnya'}],['Harga',function(c){var n=Number(c.dataset.productPrice)||0;return n===0?'Gratis':new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(n)}],['Deskripsi',function(c){var t=c.dataset.productDescription||'Belum tersedia';return t.length>180?t.slice(0,177)+'…':t}],['Aksi',function(c){return c.dataset.productUrl||'katalog.php'}]].forEach(function(row){var tr=document.createElement('tr'),th=document.createElement('th');th.scope='row';th.textContent=row[0];tr.appendChild(th);cards.forEach(function(card){var td=document.createElement('td');if(row[0]==='Aksi'){var a=document.createElement('a');a.href=row[1](card);a.className='home-compare-detail';a.textContent='Lihat detail ↗';td.appendChild(a)}else td.textContent=row[1](card);tr.appendChild(td)});body.appendChild(tr)});
    table.appendChild(body);compareContent.appendChild(table);if(typeof compareDialog.showModal==='function')compareDialog.showModal();else compareDialog.setAttribute('open','');
  }
  var compareOpen=document.querySelector('[data-home-compare-open]'),compareClear=document.querySelector('[data-home-compare-clear]');if(compareOpen)compareOpen.addEventListener('click',openCompare);
  if(compareClear)compareClear.addEventListener('click',function(){compareIds=[];syncCompareButtons();showHomeToast('Daftar perbandingan dikosongkan.')});
  if(compareDialog){compareDialog.querySelectorAll('[data-home-compare-close]').forEach(function(btn){btn.addEventListener('click',function(){compareDialog.close?compareDialog.close():compareDialog.removeAttribute('open')})});compareDialog.addEventListener('click',function(e){if(e.target===compareDialog)compareDialog.close?compareDialog.close():compareDialog.removeAttribute('open')})}
  }

  /* Gerakan perspektif ringan pada foto hero dan kartu — hanya pointer desktop */
  if(matchMedia('(pointer:fine) and (prefers-reduced-motion: no-preference)').matches){
    var stage=document.querySelector('.creative-portrait-stage');
    if(stage){stage.addEventListener('pointermove',function(e){var b=stage.getBoundingClientRect(),x=(e.clientX-b.left)/b.width-.5,y=(e.clientY-b.top)/b.height-.5;stage.style.setProperty('--tilt-x',(y*-3.5).toFixed(2)+'deg');stage.style.setProperty('--tilt-y',(x*4).toFixed(2)+'deg')});stage.addEventListener('pointerleave',function(){stage.style.setProperty('--tilt-x','0deg');stage.style.setProperty('--tilt-y','0deg')})}
    document.querySelectorAll('.creative-service,.creative-work').forEach(function(card){card.addEventListener('pointermove',function(e){var b=card.getBoundingClientRect(),x=(e.clientX-b.left)/b.width-.5,y=(e.clientY-b.top)/b.height-.5;card.style.setProperty('--card-rx',(y*-2.2).toFixed(2)+'deg');card.style.setProperty('--card-ry',(x*2.2).toFixed(2)+'deg')});card.addEventListener('pointerleave',function(){card.style.setProperty('--card-rx','0deg');card.style.setProperty('--card-ry','0deg')})});
  }
}

/* Phase 28: analytics beranda tanpa IP, fingerprint, atau identitas pengunjung */
if(document.body && document.body.dataset.page==='home'){
  var homeTrackSeen=new Set();
  try{JSON.parse(sessionStorage.getItem('paday-home-events')||'[]').forEach(function(k){homeTrackSeen.add(k)})}catch(ignore){}
  function trackHomeEvent(eventKey,targetId,targetLabel,sectionKey,dedupe){
    var key=[eventKey,targetId||0,sectionKey||''].join(':');
    if(dedupe&&homeTrackSeen.has(key))return;
    if(dedupe){homeTrackSeen.add(key);try{sessionStorage.setItem('paday-home-events',JSON.stringify(Array.from(homeTrackSeen).slice(-180)))}catch(ignore){}}
    var form=new FormData();form.append('event',eventKey);form.append('target_id',String(targetId||0));form.append('target_label',String(targetLabel||'').slice(0,160));form.append('section',String(sectionKey||'').slice(0,40));
    if(navigator.sendBeacon){try{navigator.sendBeacon('home_event.php',form);return}catch(ignore){}}
    if(window.fetch){fetch('home_event.php',{method:'POST',body:form,credentials:'same-origin',keepalive:true}).catch(function(){})}
  }
  function homeSection(el){var sec=el&&el.closest('section[id]');return sec?sec.id:'home'}
  function homeCard(el){return el&&el.closest('[data-home-product-item]')}
  function homeCardData(card){return card?{id:Number(card.dataset.productId)||0,label:card.dataset.productName||'',section:homeSection(card)}:{id:0,label:'',section:'home'}}
  if('IntersectionObserver' in window){
    var promoNode=document.querySelector('.home-promo-banner');
    if(promoNode){var promoObserver=new IntersectionObserver(function(entries){entries.forEach(function(entry){if(entry.isIntersecting){trackHomeEvent('promo_impression',0,'Banner promosi','home-promo',true);promoObserver.disconnect()}});},{threshold:.35});promoObserver.observe(promoNode)}
    var productNodes=document.querySelectorAll('[data-home-product-item]');
    if(productNodes.length){var productObserver=new IntersectionObserver(function(entries){entries.forEach(function(entry){if(entry.isIntersecting){var d=homeCardData(entry.target);trackHomeEvent('product_impression',d.id,d.label,d.section,true);productObserver.unobserve(entry.target)}})},{threshold:.45});productNodes.forEach(function(node){productObserver.observe(node)})}
  }
  document.addEventListener('click',function(e){
    var el=e.target.closest&&e.target.closest('a,button');if(!el)return;
    if(el.matches('.home-promo-cta')){trackHomeEvent('promo_click',0,'Banner promosi','home-promo',false);return}
    if(el.matches('[data-home-quick-view]')){var q=homeCard(el),qd=homeCardData(q);trackHomeEvent('quick_view',qd.id,qd.label,qd.section,false);return}
    if(el.matches('[data-home-wishlist-toggle]')){var w=homeCard(el),wd=homeCardData(w);trackHomeEvent(el.getAttribute('aria-pressed')==='true'?'wishlist_add':'wishlist_remove',wd.id,wd.label,wd.section,false);return}
    if(el.matches('[data-home-compare-toggle]')){var c=homeCard(el),cd=homeCardData(c);trackHomeEvent(el.getAttribute('aria-pressed')==='true'?'compare_add':'compare_remove',cd.id,cd.label,cd.section,false);return}
    if(el.matches('[data-home-share]')){var sh=homeCard(el),sd=homeCardData(sh);trackHomeEvent('share_click',sd.id,sd.label,sd.section,false);return}
    if(el.matches('.creative-btn-primary')){trackHomeEvent('hero_cta_click',0,(el.textContent||'').trim(),'hero',false);return}
    if(el.matches('.home-discovery-all')||el.matches('a[href="katalog.php"]')){trackHomeEvent('catalog_click',0,(el.textContent||'Katalog').trim(),'home',false);return}
    if(el.matches('a[href*="wa.me"]')){trackHomeEvent('whatsapp_click',0,'WhatsApp',homeSection(el),false);return}
    if(el.matches('[data-home-product-item] a[href*="produk.php"]')||el.closest('[data-home-product-item]')&&el.matches('a[href]')){
      var dc=homeCard(el),dd=homeCardData(dc);trackHomeEvent('product_detail_click',dd.id,dd.label,dd.section,false);return
    }
  });
  var homeSearch=document.querySelector('[data-home-product-search]');
  if(homeSearch){var searchTimer=null;homeSearch.addEventListener('input',function(){if(searchTimer)clearTimeout(searchTimer);searchTimer=setTimeout(function(){var value=(homeSearch.value||'').trim();if(value.length>=3)trackHomeEvent('product_search',0,'Pencarian beranda','home-discovery',true)},650)})}
  document.addEventListener('click',function(e){var filter=e.target.closest&&e.target.closest('[data-home-category]');if(filter)trackHomeEvent('category_filter',0,(filter.textContent||'').trim(),'home-discovery',false)});
}

/* hitung klik WhatsApp (tanpa menyimpan data pribadi) */
document.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('a[href*="wa.me"]');if(!a||!navigator.sendBeacon)return;
var f=new FormData();f.append('label',a.dataset.track||('WA @ '+location.pathname.split('/').pop()+location.search));try{navigator.sendBeacon('klik.php',f)}catch(x){}});
/* galeri produk */
var m=document.getElementById('gmain');
if(m){var bs=document.querySelectorAll('[data-thumb]');bs.forEach(function(b){b.addEventListener('click',function(){m.src=b.dataset.thumb;bs.forEach(function(x){x.removeAttribute('aria-current')});b.setAttribute('aria-current','true')})})}
})();
