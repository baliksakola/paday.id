<?php
require __DIR__ . '/_layout.php';
$colors=['theme_bg'=>'#11131d','theme_panel'=>'#1a1e2b','theme_text'=>'#f3f0e8','theme_muted'=>'#a4a9b8','theme_accent'=>'#c7f36b','theme_secondary'=>'#ff7b9c','theme_blue'=>'#7bdcff'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $q=db()->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
 foreach($colors as $key=>$fallback){$value=(string)($_POST[$key]??$fallback);if(!preg_match('/^#[0-9a-fA-F]{6}$/',$value))throw new RuntimeException('Format warna tidak valid.');$q->execute([$key,strtolower($value)]);}
 flash('Tema berhasil disimpan.');redirect('admin/appearance.php');
}
admin_header('Pixel Theme Studio');
?><div class="panel"><p class="muted">Sesuaikan warna identitas Pixel Persona. Warna diterapkan ke tema website publik.</p><form method="post"><?=csrf_field()?><div class="form-grid"><?php foreach($colors as $key=>$fallback):?><div class="field"><label><?=e(strtoupper(str_replace('theme_','',$key)))?></label><input type="color" name="<?=e($key)?>" value="<?=e(setting($key,$fallback))?>"></div><?php endforeach?></div><button class="admin-btn">SIMPAN TEMA</button></form></div><?php admin_footer();