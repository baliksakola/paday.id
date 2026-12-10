<?php
require __DIR__ . '/_layout.php';
function timeline_items(): array {$v=json_decode(setting('timeline_items','[]'),true);return is_array($v)?$v:[];}
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$items=[];$titles=$_POST['title']??[];$dates=$_POST['date']??[];$types=$_POST['type']??[];$descs=$_POST['description']??[];
 foreach($titles as $i=>$title){$title=trim((string)$title);if($title==='')continue;$items[]=['title'=>mb_substr($title,0,120),'date'=>mb_substr(trim((string)($dates[$i]??'')),0,40),'type'=>mb_substr(trim((string)($types[$i]??'Milestone')),0,40),'description'=>mb_substr(trim((string)($descs[$i]??'')),0,500)];}
 $q=db()->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
 $q->execute(['timeline_items',json_encode($items,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)]);
 flash('Life Timeline berhasil disimpan.');redirect('admin/timeline.php');
}
$items=timeline_items();if(!$items)$items=[['title'=>'Mulai perjalanan mengajar','date'=>'2020','type'=>'Teaching','description'=>'Tambahkan cerita perjalanan profesionalmu.']];
admin_header('Life Timeline');
?><div class="panel"><div class="eyebrow">PLAYER HISTORY / TIMELINE</div><h2>Perjalanan PADAY</h2><p class="muted">Tambahkan momen penting: pendidikan, pengalaman mengajar, pencapaian, perjalanan bersepeda, dan karya.</p><form method="post"><?=csrf_field()?><div id="timelineFields"><?php foreach($items as $item):?><div class="timeline-edit-row"><div class="form-grid"><div class="field"><label>JUDUL MOMEN</label><input name="title[]" value="<?=e($item['title']??'')?>"></div><div class="field"><label>TAHUN / TANGGAL</label><input name="date[]" value="<?=e($item['date']??'')?>" placeholder="2024"></div><div class="field"><label>KATEGORI</label><input name="type[]" value="<?=e($item['type']??'Milestone')?>"></div><div class="field"><label>DESKRIPSI</label><textarea name="description[]" rows="2"><?=e($item['description']??'')?></textarea></div></div><button type="button" class="danger-link remove-row">HAPUS MOMEN</button></div><?php endforeach?></div><div class="actions-inline"><button type="button" class="admin-btn secondary-btn" id="addTimeline">+ TAMBAH MOMEN</button><button class="admin-btn">SIMPAN TIMELINE</button></div></form></div>
<template id="timelineTemplate"><div class="timeline-edit-row"><div class="form-grid"><div class="field"><label>JUDUL MOMEN</label><input name="title[]"></div><div class="field"><label>TAHUN / TANGGAL</label><input name="date[]" placeholder="2024"></div><div class="field"><label>KATEGORI</label><input name="type[]" placeholder="Teaching / Cycling / Creative"></div><div class="field"><label>DESKRIPSI</label><textarea name="description[]" rows="2"></textarea></div></div><button type="button" class="danger-link remove-row">HAPUS MOMEN</button></div></template>
<script>
const fields=document.getElementById('timelineFields'),tpl=document.getElementById('timelineTemplate');
document.getElementById('addTimeline').addEventListener('click',()=>fields.append(tpl.content.cloneNode(true)));
fields.addEventListener('click',e=>{if(e.target.closest('.remove-row'))e.target.closest('.timeline-edit-row').remove();});
</script><?php admin_footer();