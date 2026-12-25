<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$st=$pdo->prepare('SELECT p.*,c.name cname,c.slug cslug FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=? AND p.visible=1');
$st->execute([(int)($_GET['id']??0)]);$p=$st->fetch();
if(!$p){header('Location: /');exit;}
$im=$pdo->prepare('SELECT file FROM product_images WHERE product_id=? ORDER BY sort,id');$im->execute([$p['id']]);
$imgs=array_values(array_filter($im->fetchAll(PDO::FETCH_COLUMN),fn($f)=>is_file(__DIR__.'/'.$f)));
$feat=array_values(array_filter(array_map('trim',preg_split('/\R/',(string)$p['features']))));
$fmt=array_values(array_filter(array_map('trim',explode(',',(string)$p['file_format']))));
if($p['category_id']!==null){
  $rel=$pdo->prepare('SELECT id,name,description,price,old_price,category_id FROM products WHERE category_id=? AND id<>? AND visible=1 ORDER BY featured DESC,sort,id LIMIT 3');
  $rel->execute([$p['category_id'],$p['id']]);
}else{
  $rel=$pdo->prepare('SELECT id,name,description,price,old_price,category_id FROM products WHERE category_id IS NULL AND id<>? AND visible=1 ORDER BY featured DESC,sort,id LIMIT 3');
  $rel->execute([$p['id']]);
}
$rel=$rel->fetchAll();
foreach($rel as &$rp){$ri=$pdo->prepare('SELECT file FROM product_images WHERE product_id=? ORDER BY sort,id LIMIT 1');$ri->execute([$rp['id']]);$rp['image']=$ri->fetchColumn()?:'';}unset($rp);
$wa=preg_replace('/\D/','',$s['whatsapp']??'');
$prev=$p['preview_file']&&is_file(__DIR__.'/'.$p['preview_file']);
$sb=site_base();
$ld=['@context'=>'https://schema.org','@type'=>'Product','name'=>$p['name'],'sku'=>'PD'.$p['id'],'description'=>mb_substr(trim(preg_replace('/\s+/',' ',strip_tags((string)$p['description']))),0,300),
 'brand'=>['@type'=>'Brand','name'=>$s['site_name']],
 'offers'=>['@type'=>'Offer','url'=>$sb.'/produk.php?id='.(int)$p['id'],'priceCurrency'=>'IDR','price'=>(string)(int)$p['price'],'availability'=>'https://schema.org/InStock']];
if($imgs)$ld['image']=array_map(fn($f)=>$sb.'/'.$f,$imgs);
$seoTitle=trim((string)($p['meta_title']??''))?:($p['name'].' | '.$s['site_name']);
$seoDesc=trim((string)($p['meta_description']??''))?:mb_substr(trim(preg_replace('/\s+/',' ',strip_tags((string)$p['description']))),0,160);
page_head($s,$seoTitle,$seoDesc,false,'katalog',['image'=>$imgs[0]??null,'jsonld'=>$ld,'type'=>'product']);
?>
<section class="sec product-detail-section"><div class="wrap">
  <div class="product-page-kicker"><span>PADAY DIGITAL GOODS</span><span aria-hidden="true">✳</span><span>TOOLS FOR IDEAS IN MOTION</span></div>
  <nav class="product-breadcrumb" aria-label="Breadcrumb">
    <a href="/">Beranda</a><span aria-hidden="true">/</span><a href="katalog.php">Produk digital</a>
    <?php if($p['cslug']):?><span aria-hidden="true">/</span><a href="kategori.php?s=<?=e($p['cslug'])?>"><?=e($p['cname'])?></a><?php endif;?>
    <span aria-hidden="true">/</span><span aria-current="page"><?=e($p['name'])?></span>
  </nav>
  <div class="detail product-detail">
    <div class="gallery product-gallery">
      <?php if($imgs):?>
        <div class="main product-main-image"><img id="gmain" src="<?=e($imgs[0])?>" alt="<?=e($p['name'])?>" fetchpriority="high" decoding="async"></div>
        <?php if(count($imgs)>1):?><div class="thumbs product-thumbs" aria-label="Pilih gambar produk"><?php foreach($imgs as $n=>$f):?><button type="button" data-thumb="<?=e($f)?>" aria-label="Tampilkan gambar <?=$n+1?>"<?=$n===0?' aria-current="true"':''?>><img src="<?=e($f)?>" alt="" loading="lazy" decoding="async"></button><?php endforeach;?></div><?php endif;?>
      <?php else:?><div class="main ph product-main-image"><span class="ico-wrap big"><?=icon_svg('box')?></span></div><?php endif;?>
      <?php if($prev):?><a class="product-preview-link" href="<?=e($p['preview_file'])?>" target="_blank" rel="noopener">Buka file preview <span aria-hidden="true">↗</span></a><?php endif;?>
    </div>
    <div class="info product-info">
      <div class="product-meta-line">
        <span class="product-category"><?=e($p['cname']?:'Produk digital')?></span>
        <?php if(trim((string)$p['badge'])!==''):?><span class="product-badge"><?=e($p['badge'])?></span><?php endif;?>
      </div>
      <h1 class="display product-title"><?=e($p['name'])?></h1>
      <?php if(trim((string)$p['description'])!==''):?><p class="lead product-lead"><?=nl2br(e($p['description']))?></p><?php endif;?>
      <div class="product-purchase-panel">
        <div class="product-price-block"><span class="product-price-label">Harga produk</span><?=price_html($p)?></div>
        <?php if($fmt):?><div class="fmt product-formats"><span>Format file:</span><?php foreach($fmt as $f):?><em><?=e($f)?></em><?php endforeach;?></div><?php endif;?>
        <div class="product-action-stack">
          <a class="btn product-buy-btn" href="pesan.php?id=<?=(int)$p['id']?>"><?=(int)$p['price']===0?'Dapatkan Produk Gratis':'Pesan Sekarang'?> <span aria-hidden="true">→</span></a>
          <?php if($wa):?><a class="btn ghost product-wa-btn" data-track="WA produk <?=e($p['name'])?>" href="https://wa.me/<?=e($wa)?>?text=<?=urlencode('Halo, saya ingin bertanya tentang produk '.$p['name'].' di PADAY.ID. Link: '.$sb.'/produk.php?id='.(int)$p['id'])?>" target="_blank" rel="noopener">Tanya via WhatsApp</a><?php endif;?>
          <?php if($p['demo_url']):?><a class="product-text-link" href="<?=e($p['demo_url'])?>" target="_blank" rel="noopener">Lihat demo produk ↗</a><?php endif;?>
        </div>
        <p class="product-trust-note"><span aria-hidden="true">✓</span> Informasi dan pemesanan langsung melalui PADAY.ID.</p>
      </div>
      <div class="product-utility-row"><span class="product-reference">REF. PD-<?=str_pad((string)(int)$p['id'],4,'0',STR_PAD_LEFT)?></span><button class="product-share" type="button" id="product-share" data-title="<?=e($p['name'])?>" data-url="<?=e($sb.'/produk.php?id='.(int)$p['id'])?>">Bagikan produk <span aria-hidden="true">↗</span></button></div>
      <span class="product-share-status" id="product-share-status" role="status" aria-live="polite"></span>
    </div>
  </div>

  <?php if(trim((string)$p['long_desc'])!==''||$feat):?>
  <div class="detail-body product-detail-body">
    <?php if(trim((string)$p['long_desc'])!==''):?><section class="product-description-panel"><p class="kw">TENTANG PRODUK</p><h2 class="h2">Apa yang akan Anda dapatkan?</h2><div class="longdesc"><?=nl2br(e($p['long_desc']))?></div></section><?php endif;?>
    <?php if($feat):?><section class="product-feature-panel"><p class="kw">FITUR & ISI</p><h2 class="h2">Yang termasuk di dalamnya</h2><ul class="feat"><?php foreach($feat as $f):?><li><?=e($f)?></li><?php endforeach;?></ul></section><?php endif;?>
  </div>
  <?php endif;?>

  <?php if($rel):?><section class="product-related-section">
    <div class="sec-head"><p class="kw">JELAJAHI LEBIH LANJUT</p><h2 class="h2">Produk terkait</h2><p>Temukan produk lain dalam kategori yang sama.</p></div>
    <div class="prob-grid"><?php foreach($rel as $r):?><article class="prob product-related-card">
      <a class="thumb" href="produk.php?id=<?=(int)$r['id']?>"><?php if($r['image']&&is_file(__DIR__.'/'.$r['image'])):?><img src="<?=e($r['image'])?>" alt="<?=e($r['name'])?>" loading="lazy" decoding="async"><?php else:?><span class="ph"><?=icon_svg('box')?></span><?php endif;?></a>
      <h3><a href="produk.php?id=<?=(int)$r['id']?>"><?=e($r['name'])?></a></h3>
      <?php if(trim((string)$r['description'])!==''):?><p><?=e(mb_strimwidth((string)$r['description'],0,110,'…'))?></p><?php endif;?>
      <?=price_html($r)?>
      <div class="btns"><a class="btn" href="produk.php?id=<?=(int)$r['id']?>">Lihat detail <span aria-hidden="true">→</span></a></div>
    </article><?php endforeach;?></div>
  </section><?php endif;?>
</div></section>
<script>
(function(){
  var share=document.getElementById('product-share'),status=document.getElementById('product-share-status');
  var galleryButtons=[].slice.call(document.querySelectorAll('[data-thumb]'));
  document.addEventListener('keydown',function(event){
    if(!galleryButtons.length||event.altKey||event.ctrlKey||event.metaKey)return;
    if(event.key!=='ArrowRight'&&event.key!=='ArrowLeft')return;
    var active=galleryButtons.findIndex(function(button){return button.getAttribute('aria-current')==='true'});
    if(active<0)active=0;
    var next=(active+(event.key==='ArrowRight'?1:-1)+galleryButtons.length)%galleryButtons.length;
    if(document.activeElement&&/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName))return;
    event.preventDefault();galleryButtons[next].click();galleryButtons[next].focus();
  });
  if(!share)return;
  share.addEventListener('click',async function(){
    var url=share.getAttribute('data-url'),title=share.getAttribute('data-title')||document.title;
    try{
      if(navigator.share){await navigator.share({title:title,text:'Lihat produk ini di PADAY.ID',url:url});}
      else if(navigator.clipboard&&window.isSecureContext){await navigator.clipboard.writeText(url);if(status)status.textContent='Tautan produk berhasil disalin.';}
      else{var field=document.createElement('textarea');field.value=url;field.setAttribute('readonly','');field.style.position='absolute';field.style.left='-9999px';document.body.appendChild(field);field.select();var copied=document.execCommand('copy');field.remove();if(status)status.textContent=copied?'Tautan produk berhasil disalin.':'Salin tautan dari alamat browser.';}
    }catch(err){if(status&&err.name!=='AbortError')status.textContent='Tautan belum dapat dibagikan. Salin alamat dari browser.';}
  });
})();
</script>
<?php page_foot($s);
