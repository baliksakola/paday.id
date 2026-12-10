<?php
require __DIR__ . '/_layout.php';
function page_slug(string $value): string {
 $value=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$value)?:$value;
 $value=strtolower(trim($value));$value=preg_replace('/[^a-z0-9]+/','-',$value);
 return trim($value,'-')?:'halaman';
}
function clean_block_url(string $value): string {
 $value=trim($value);
 if($value==='' )return '';
 if(str_starts_with($value,'uploads/'))return preg_match('~^uploads/(?!.*(?:^|/)\.\.(?:/|$))[a-zA-Z0-9._/-]+$~',$value)?$value:'';
 if(!filter_var($value,FILTER_VALIDATE_URL))return '';
 return in_array(strtolower((string)parse_url($value,PHP_URL_SCHEME)),['http','https'],true)?$value:'';
}
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$action=(string)($_POST['action']??'save');
 if($action==='delete'){
  $id=(int)($_POST['id']??0);db()->prepare('DELETE FROM pages WHERE id=?')->execute([$id]);flash('Halaman dihapus.');redirect('admin/pages.php');
 }
 $id=(int)($_POST['id']??0);$title=trim((string)($_POST['title']??''));
 if($title===''){$error='Judul halaman wajib diisi.';}
 else{
  $slug=page_slug((string)($_POST['slug']??'')?:$title);
  $check=db()->prepare('SELECT id FROM pages WHERE slug=? AND id<>?');$check->execute([$slug,$id]);
  if($check->fetch())$slug.='-'.substr(bin2hex(random_bytes(3)),0,6);
  $types=$_POST['block_type']??[];$titles=$_POST['block_title']??[];$bodies=$_POST['block_body']??[];$urls=$_POST['block_url']??[];$images=$_POST['block_image']??[];$blocks=[];
  foreach($types as $i=>$type){
   if(!in_array($type,['heading','text','image','button','callout','divider'],true))continue;
   $blocks[]=['type'=>$type,'title'=>mb_substr(trim((string)($titles[$i]??'')),0,180),'body'=>mb_substr(trim((string)($bodies[$i]??'')),0,12000),'url'=>clean_block_url((string)($urls[$i]??'')),'image'=>clean_block_url((string)($images[$i]??''))];
  }
  $status=($_POST['status']??'draft')==='published'?'published':'draft';
  $data=[$title,$slug,json_encode($blocks,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),trim((string)($_POST['meta_title']??'')),trim((string)($_POST['meta_description']??'')),$status];
  if($id){$data[]=$id;db()->prepare('UPDATE pages SET title=?,slug=?,blocks_json=?,meta_title=?,meta_description=?,status=? WHERE id=?')->execute($data);}
  else db()->prepare('INSERT INTO pages(title,slug,blocks_json,meta_title,meta_description,status) VALUES(?,?,?,?,?,?)')->execute($data);
  flash('Halaman berhasil disimpan.');redirect('admin/pages.php');
 }
}
$edit=null;if(isset($_GET['edit'])){$q=db()->prepare('SELECT * FROM pages WHERE id=?');$q->execute([(int)$_GET['edit']]);$edit=$q->fetch();}
$blocks=$edit?json_decode($edit['blocks_json'],true):[];if(!is_array($blocks))$blocks=[];
$rows=db()->query('SELECT id,title,slug,status,updated_at FROM pages ORDER BY updated_at DESC')->fetchAll();
admin_header('Block Page Builder');
?><div class="panel"><div class="eyebrow">CREATIVE STUDIO / BLOCK EDITOR</div><h2><?=$edit?'Edit Halaman':'Buat Halaman Baru'?></h2><p class="muted">Susun halaman dari blok konten. Gunakan tombol naik/turun untuk mengatur urutan, termasuk di layar sentuh.</p><?php if(!empty($error)):?><div class="notice error"><?=e($error)?></div><?php endif?><form method="post" id="pageForm"><?=csrf_field()?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=(int)($edit['id']??0)?>"><div class="form-grid">
<div class="field"><label>JUDUL HALAMAN</label><input name="title" required value="<?=e($edit['title']??'')?>"></div><div class="field"><label>SLUG / URL</label><input name="slug" placeholder="otomatis-dari-judul" value="<?=e($edit['slug']??'')?>"></div>
<div class="field"><label>STATUS</label><select name="status"><option value="draft" <?=($edit['status']??'draft')==='draft'?'selected':''?>>Draft</option><option value="published" <?=($edit['status']??'')==='published'?'selected':''?>>Published</option></select></div>
<div class="field"><label>SEO TITLE</label><input name="meta_title" maxlength="180" value="<?=e($edit['meta_title']??'')?>"></div>
<div class="field full"><label>SEO DESCRIPTION</label><input name="meta_description" maxlength="255" value="<?=e($edit['meta_description']??'')?>"></div>
</div>
<div class="studio-toolbar"><div><b>VISUAL STUDIO</b><small>Susun blok, gunakan template, dan lihat perubahan secara langsung.</small></div><div class="studio-actions"><button type="button" class="admin-btn secondary-btn" id="undoPage" disabled>↶ UNDO</button><button type="button" class="admin-btn secondary-btn" id="redoPage" disabled>↷ REDO</button><select id="pageTemplate" aria-label="Pilih template halaman"><option value="">Pilih template…</option><option value="profile">Personal Profile</option><option value="portfolio">Project Portfolio</option><option value="article">Long-form Story</option><option value="landing">Landing Page</option></select><button type="button" class="admin-btn secondary-btn" id="applyTemplate">GUNAKAN TEMPLATE</button></div></div>
<div class="builder-layout"><div class="builder-editor"><div class="builder-toolbar"><b>CONTENT BLOCKS</b><div class="actions-inline"><button type="button" class="admin-btn secondary-btn" data-add="heading">+ Heading</button><button type="button" class="admin-btn secondary-btn" data-add="text">+ Text</button><button type="button" class="admin-btn secondary-btn" data-add="image">+ Image</button><button type="button" class="admin-btn secondary-btn" data-add="button">+ Button</button><button type="button" class="admin-btn secondary-btn" data-add="callout">+ Callout</button><button type="button" class="admin-btn secondary-btn" data-add="divider">+ Divider</button></div></div><div id="blockList"><?php foreach($blocks as $block):?><div class="page-block-editor" data-block><div class="block-editor-head"><strong><?=e(strtoupper($block['type']??'text'))?> BLOCK</strong><div class="actions-inline"><button type="button" class="move-block-up">↑</button><button type="button" class="move-block-down">↓</button><button type="button" class="remove-block danger-link">HAPUS</button></div></div><input type="hidden" name="block_type[]" value="<?=e($block['type']??'text')?>"><div class="form-grid"><div class="field"><label>JUDUL / LABEL</label><input name="block_title[]" value="<?=e($block['title']??'')?>"></div><div class="field"><label>URL TOMBOL (OPSIONAL)</label><input name="block_url[]" value="<?=e($block['url']??'')?>"></div><div class="field full"><label>ISI / TEKS</label><textarea name="block_body[]" rows="4"><?=e($block['body']??'')?></textarea></div><div class="field full"><label>URL GAMBAR (UNTUK IMAGE BLOCK)</label><input name="block_image[]" value="<?=e($block['image']??'')?>" placeholder="uploads/nama-file.webp atau https://..."></div></div></div><?php endforeach?></div></div><aside class="builder-preview-panel"><div class="preview-head"><b>LIVE PREVIEW</b><div class="preview-devices"><button type="button" data-viewport="desktop" class="is-active">DESKTOP</button><button type="button" data-viewport="tablet">TABLET</button><button type="button" data-viewport="mobile">MOBILE</button></div></div><div class="preview-stage" data-viewport="desktop"><iframe id="pageLivePreview" title="Preview halaman PADAY.ID" sandbox=""></iframe></div><p class="muted preview-caption">Preview lokal diperbarui saat kamu mengedit konten. Tampilan final dapat sedikit berbeda dari halaman publik.</p><?php if($edit && $edit['status']==='published'):?><a class="read" target="_blank" href="<?=url('page.php?slug='.rawurlencode($edit['slug']))?>">BUKA HALAMAN PUBLIK ↗</a><?php endif?></aside></div><div class="page-save-row"><span class="muted">Perubahan belum tersimpan sampai tombol simpan ditekan.</span><button class="admin-btn">SIMPAN HALAMAN</button></div></form></div>
<div class="panel" style="margin-top:22px"><h2>Halaman tersimpan</h2><div class="table-wrap"><table class="admin-table"><tr><th>HALAMAN</th><th>STATUS</th><th>AKSI</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['title'])?><br><small class="muted">/<?=e($r['slug'])?></small></td><td><?=e($r['status'])?></td><td class="actions-inline"><a href="?edit=<?=$r['id']?>">Edit</a><?php if($r['status']==='published'):?><a target="_blank" href="<?=url('page.php?slug='.rawurlencode($r['slug']))?>">Lihat ↗</a><?php endif?><form method="post" onsubmit="return confirm('Hapus halaman ini?')"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="danger-link">Hapus</button></form></td></tr><?php endforeach?><?php if(!$rows):?><tr><td colspan="3">Belum ada halaman.</td></tr><?php endif?></table></div></div>
<template id="blockTemplate"><div class="page-block-editor" data-block><div class="block-editor-head"><strong>NEW BLOCK</strong><div class="actions-inline"><button type="button" class="move-block-up">↑</button><button type="button" class="move-block-down">↓</button><button type="button" class="remove-block danger-link">HAPUS</button></div></div><input type="hidden" name="block_type[]" value=""><div class="form-grid"><div class="field"><label>JUDUL / LABEL</label><input name="block_title[]"></div><div class="field"><label>URL TOMBOL (OPSIONAL)</label><input name="block_url[]"></div><div class="field full"><label>ISI / TEKS</label><textarea name="block_body[]" rows="4"></textarea></div><div class="field full"><label>URL GAMBAR</label><input name="block_image[]" placeholder="uploads/nama-file.webp atau https://..."></div></div></div></template>
<script src="<?=url('assets/page-builder.js')?>"></script><?php admin_footer();