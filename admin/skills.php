<?php
require __DIR__ . '/_layout.php';
function skill_items():array{$v=json_decode(setting('skill_items','[]'),true);return is_array($v)?$v:[];}
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$items=[];$names=$_POST['name']??[];$levels=$_POST['level']??[];$groups=$_POST['group']??[];
 foreach($names as $i=>$name){$name=trim((string)$name);if($name==='')continue;$items[]=['name'=>mb_substr($name,0,80),'level'=>max(0,min(100,(int)($levels[$i]??50))),'group'=>mb_substr(trim((string)($groups[$i]??'Creative')),0,50)];}
 $q=db()->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
 $q->execute(['skill_items',json_encode($items,JSON_UNESCAPED_UNICODE)]);
 flash('Skills berhasil disimpan.');redirect('admin/skills.php');
}
$items=skill_items();if(!$items)$items=[['name'=>'Matematika','level'=>90,'group'=>'Teaching'],['name'=>'PHP & Web','level'=>70,'group'=>'Technology'],['name'=>'Cycling','level'=>85,'group'=>'Lifestyle']];
admin_header('Skills & Expertise');
?><div class="panel"><div class="eyebrow">PLAYER STATS / SKILL TREE</div><h2>Skills & Expertise</h2><p class="muted">Level adalah indikator visual yang kamu tentukan sendiri, bukan pengukuran objektif.</p><form method="post"><?=csrf_field()?><div id="skillFields"><?php foreach($items as $item):?><div class="skill-edit-row"><div class="form-grid"><div class="field"><label>NAMA SKILL</label><input name="name[]" value="<?=e($item['name']??'')?>"></div><div class="field"><label>KATEGORI</label><input name="group[]" value="<?=e($item['group']??'Creative')?>"></div><div class="field"><label>LEVEL VISUAL (0–100)</label><input type="number" min="0" max="100" name="level[]" value="<?=(int)($item['level']??50)?>"></div></div><button type="button" class="danger-link remove-row">HAPUS SKILL</button></div><?php endforeach?></div><div class="actions-inline"><button type="button" class="admin-btn secondary-btn" id="addSkill">+ TAMBAH SKILL</button><button class="admin-btn">SIMPAN SKILLS</button></div></form></div>
<template id="skillTemplate"><div class="skill-edit-row"><div class="form-grid"><div class="field"><label>NAMA SKILL</label><input name="name[]"></div><div class="field"><label>KATEGORI</label><input name="group[]"></div><div class="field"><label>LEVEL VISUAL (0–100)</label><input type="number" min="0" max="100" name="level[]" value="50"></div></div><button type="button" class="danger-link remove-row">HAPUS SKILL</button></div></template>
<script>
const fields=document.getElementById('skillFields'),tpl=document.getElementById('skillTemplate');
document.getElementById('addSkill').addEventListener('click',()=>fields.append(tpl.content.cloneNode(true)));
fields.addEventListener('click',e=>{if(e.target.closest('.remove-row'))e.target.closest('.skill-edit-row').remove();});
</script><?php admin_footer();