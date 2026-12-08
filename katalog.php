<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$cats=$pdo->query('SELECT * FROM categories ORDER BY sort,id')->fetchAll();
$products=$pdo->query('SELECT * FROM products WHERE visible=1 ORDER BY category_id,sort,id')->fetchAll();
$grouped=[];foreach($products as $p)$grouped[(int)($p['category_id']??0)][]=$p;
$first=[];foreach($pdo->query('SELECT product_id,file FROM product_images ORDER BY sort,id') as $x)if(!isset($first[$x['product_id']])&&is_file(__DIR__.'/'.$x['file']))$first[$x['product_id']]=$x['file'];
$wa=preg_replace('/\D/','',$s['whatsapp']??'');
page_head($s,'Katalog Produk Digital | '.$s['site_name'],'Jelajahi produk digital, template, dan alat kerja dari '.$s['site_name'].'.',false,'katalog');
?>
<section class="sec"><div class="wrap">
  <a class="back" href="/">← Kembali ke beranda</a>
  <div class="sec-head"><p class="kw">DIGITAL CATALOG</p><h1 class="display" style="font-size:clamp(2.6rem,6vw,4.6rem)"><?=e(home_text($s,'home_categories_title'))?></h1><p class="lead"><?=e(home_text($s,'home_categories_subtitle'))?></p></div>
  <div class="catalog-tools catalog-tools-v2" role="search">
    <label class="catalog-search-label" for="catalog-search">Cari produk</label>
    <input id="catalog-search" class="catalog-search" type="search" placeholder="Cari nama produk atau kebutuhan..." autocomplete="off">
    <label class="catalog-sort-label" for="catalog-sort">Urutkan</label>
    <select id="catalog-sort" class="catalog-sort">
      <option value="default">Rekomendasi</option>
      <option value="name">Nama: A–Z</option>
      <option value="price-asc">Harga: termurah</option>
      <option value="price-desc">Harga: termahal</option>
    </select>
    <span class="catalog-result" id="catalog-result" aria-live="polite"><?=count($products)?> produk tersedia</span>
  </div>
  <?php if($cats):?><nav class="catalog-jump catalog-filter" aria-label="Filter kategori produk" style="display:flex;flex-wrap:wrap;gap:.55rem;margin:1.5rem 0 2.5rem">
    <button type="button" class="btn catalog-filter-btn is-active" data-category-filter="all" aria-pressed="true">Semua produk</button>
    <?php foreach($cats as $c):if(empty($grouped[(int)$c['id']]))continue;?><button type="button" class="btn ghost catalog-filter-btn" data-category-filter="<?=$c['id']?>" aria-pressed="false"><?=e($c['name'])?></button><?php endforeach;?>
    <?php if(!empty($grouped[0])):?><button type="button" class="btn ghost catalog-filter-btn" data-category-filter="0" aria-pressed="false">Lainnya</button><?php endif;?>
  </nav><?php endif;?>
  <?php foreach($cats as $c):$items=$grouped[(int)$c['id']]??[];if(!$items)continue;?>
    <section id="kategori-<?=$c['id']?>" class="catalog-category" data-catalog-category style="padding-top:1rem;margin-top:1.5rem">
      <div class="sec-head"><p class="kw">KATEGORI / <?=e($c['name'])?></p><h2 class="h2"><?=e($c['name'])?></h2><?php if(trim((string)$c['description'])!==''):?><p><?=e($c['description'])?></p><?php endif;?></div>
      <div class="prob-grid"><?php foreach($items as $p)product_card($p,$first[$p['id']]??null,$wa,true);?></div>
    </section>
  <?php endforeach;?>
  <?php $uncategorized=$grouped[0]??[];if($uncategorized):?><section class="catalog-category" data-catalog-category style="padding-top:1rem;margin-top:1.5rem"><div class="sec-head"><p class="kw">LAINNYA</p><h2 class="h2">Produk lainnya</h2></div><div class="prob-grid"><?php foreach($uncategorized as $p)product_card($p,$first[$p['id']]??null,$wa,true);?></div></section><?php endif;?>
  <?php if($products):?><div class="card catalog-empty" id="catalog-empty" hidden style="margin-top:1.5rem;padding:1.5rem"><h2>Produk tidak ditemukan</h2><p class="muted">Coba kata kunci lain atau hapus pencarian.</p></div><?php endif;?>
  <?php if(!$products):?><div class="card" style="margin-top:2rem;padding:2rem"><h2>Belum ada produk yang diterbitkan</h2><p class="muted" style="margin-top:.5rem">Produk akan muncul di halaman ini setelah ditambahkan dan diaktifkan dari dashboard admin.</p></div><?php endif;?>
</div></section>
<script>
(function(){
  var input=document.getElementById('catalog-search');
  if(!input)return;
  var sort=document.getElementById('catalog-sort');
  var cards=[].slice.call(document.querySelectorAll('[data-catalog-item]'));
  var groups=[].slice.call(document.querySelectorAll('[data-catalog-category]'));
  var filters=[].slice.call(document.querySelectorAll('[data-category-filter]'));
  var result=document.getElementById('catalog-result');
  var empty=document.getElementById('catalog-empty');
  cards.forEach(function(card,index){card.dataset.originalIndex=String(index)});
  var activeCategory='all';
  function apply(){
    var q=input.value.trim().toLocaleLowerCase('id'),shown=0;
    cards.forEach(function(card){
      var category=card.dataset.category||'0';
      var categoryMatch=activeCategory==='all'||category===activeCategory;
      var searchMatch=!q||(card.getAttribute('data-search')||'').indexOf(q)!==-1;
      card.hidden=!(categoryMatch&&searchMatch);
      if(!card.hidden)shown++;
    });
    groups.forEach(function(group){
      var visible=group.querySelector('[data-catalog-item]:not([hidden])');
      group.hidden=!visible;
    });
    var mode=sort?sort.value:'default';
    groups.forEach(function(group){
      var grid=group.querySelector('.prob-grid');
      if(!grid)return;
      var visibleCards=[].slice.call(grid.querySelectorAll('[data-catalog-item]'));
      visibleCards.sort(function(a,b){
        if(mode==='name')return (a.dataset.name||'').localeCompare(b.dataset.name||'','id');
        if(mode==='price-asc')return (+a.dataset.price)-(+b.dataset.price);
        if(mode==='price-desc')return (+b.dataset.price)-(+a.dataset.price);
        return (+a.dataset.originalIndex)-(+b.dataset.originalIndex);
      });
      visibleCards.forEach(function(card){grid.appendChild(card)});
    });
    filters.forEach(function(btn){
      var on=btn.dataset.categoryFilter===activeCategory;
      btn.classList.toggle('is-active',on);
      btn.classList.toggle('ghost',!on);
      btn.setAttribute('aria-pressed',on?'true':'false');
    });
    if(result)result.textContent=shown+' dari '+cards.length+' produk';
    if(empty)empty.hidden=shown!==0;
  }
  input.addEventListener('input',apply);
  if(sort)sort.addEventListener('change',apply);
  filters.forEach(function(btn){btn.addEventListener('click',function(){activeCategory=btn.dataset.categoryFilter||'all';apply()})});
  apply();
})();
</script>
<?php page_foot($s);
