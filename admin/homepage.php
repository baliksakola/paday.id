<?php
require __DIR__ . '/_layout.php';
$fields=['hero_kicker'=>'Hero eyebrow','hero_title'=>'Hero heading','hero_cta_primary'=>'Primary button','hero_cta_secondary'=>'Secondary button','about_heading'=>'About heading','portal_heading'=>'Portal heading','projects_heading'=>'Projects heading','writing_heading'=>'Writing heading','music_heading'=>'Music heading','footer_note'=>'Footer tagline'];
$defaults=['hero_kicker'=>'PERSONAL UNIVERSE / PLAYER 01','hero_title'=>'THINK. RIDE. CREATE.','hero_cta_primary'=>'KENALI SAYA','hero_cta_secondary'=>'JELAJAHI KARYA','about_heading'=>'Cerita di balik PADAY.','portal_heading'=>'Temukan saya di internet.','projects_heading'=>'Hal yang pernah saya bangun.','writing_heading'=>'Catatan, ide, dan pemikiran.','music_heading'=>'Soundtrack hari ini.','footer_note'=>'BUILT WITH PIXELS & PURPOSE.'];
$sections=['about'=>'Tentang saya','portal'=>'Portal link','projects'=>'Projek','writing'=>'Tulisan','music'=>'Musik','timeline'=>'Life Timeline','skills'=>'Skills & Expertise'];
$defaultOrder=array_keys($sections);$order=json_decode(setting('homepage_order',json_encode($defaultOrder)),true);
if(!is_array($order))$order=$defaultOrder;
$order=array_values(array_unique(array_filter($order,fn($v)=>is_string($v)&&isset($sections[$v]))));
foreach($defaultOrder as $key)if(!in_array($key,$order,true))$order[]=$key;
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$save=db()->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
 foreach($fields as $key=>$label)$save->execute([$key,trim((string)($_POST[$key]??''))]);
 foreach($sections as $key=>$label)$save->execute(['show_'.$key,isset($_POST['show_'.$key])?'1':'0']);
 $submitted=json_decode((string)($_POST['section_order']??'[]'),true);if(!is_array($submitted))$submitted=[];
 $submitted=array_values(array_unique(array_filter($submitted,fn($v)=>is_string($v)&&isset($sections[$v]))));
 foreach($defaultOrder as $key)if(!in_array($key,$submitted,true))$submitted[]=$key;
 $save->execute(['homepage_order',json_encode($submitted)]);
 flash('Homepage berhasil diperbarui.');redirect('admin/homepage.php');
}
admin_header('Homepage Builder');
?><div class="panel"><div class="eyebrow">PADAY.ID / VISUAL CONTENT CONTROL</div><h2>Hero & identitas utama</h2><p class="muted">Atur teks homepage tanpa mengedit file PHP.</p><form method="post" id="homepageForm"><?=csrf_field()?><div class="form-grid"><?php foreach($fields as $key=>$label):?><div class="field <?=$key==='hero_title'?'full':''?>"><label><?=e(strtoupper($label))?></label><?php if($key==='hero_title'||$key==='footer_note'):?><textarea name="<?=e($key)?>" rows="2"><?=e(setting($key,$defaults[$key]))?></textarea><?php else:?><input name="<?=e($key)?>" value="<?=e(setting($key,$defaults[$key]))?>"><?php endif?></div><?php endforeach?></div>
<h2>Visual section builder</h2><p class="muted">Seret kartu untuk mengubah urutan. Gunakan tombol panah pada layar sentuh atau keyboard.</p>
<div class="builder-list" id="builderList"><?php foreach($order as $key):?><div class="builder-row" draggable="true" data-section="<?=e($key)?>"><span class="drag-handle">⠿</span><strong><?=e($sections[$key])?></strong><code><?=e(strtoupper($key))?></code><span class="builder-actions"><button type="button" class="move-up" aria-label="Naikkan">↑</button><button type="button" class="move-down" aria-label="Turunkan">↓</button></span></div><?php endforeach?></div><input type="hidden" name="section_order" id="sectionOrder" value="<?=e(json_encode($order))?>">
<h2>Visibilitas section</h2><div class="visibility-grid"><?php foreach($sections as $key=>$label):?><label class="visibility-option"><input type="checkbox" name="show_<?=e($key)?>" value="1" <?=setting('show_'.$key,'1')==='1'?'checked':''?>> <span><?=e($label)?></span></label><?php endforeach?></div><button class="admin-btn">PUBLISH HOMEPAGE</button></form></div>
<div class="panel" style="margin-top:20px"><h2>Brand preview</h2><div class="brand-preview"><span>PADAY.ID</span><strong>THINK. RIDE. CREATE.</strong><small>PERSONAL WEBSITE / PIXEL ART EDITION</small></div></div><script src="<?=url('assets/admin-builder.js')?>"></script><?php admin_footer();