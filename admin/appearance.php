<?php
require __DIR__ . '/_layout.php';
$colors=['theme_bg'=>'#f3ece0','theme_panel'=>'#fffdf8','theme_text'=>'#14213d','theme_muted'=>'#4a4f63','theme_accent'=>'#ff7a30','theme_secondary'=>'#0e8f83','theme_blue'=>'#2b6cb0'];
$presets=[
 'paday'=>['#f3ece0','#fffdf8','#14213d','#4a4f63','#ff7a30','#0e8f83','#2b6cb0'],
 'midnight'=>['#101827','#1b2940','#f6f1e1','#b6c2d2','#ff9a55','#2ed3c0','#7bdcff'],
 'forest'=>['#edf2e8','#fbfff7','#183b32','#52685c','#d47736','#397d62','#739c86'],
 'sunset'=>['#fff0e5','#fffaf5','#48263d','#806477','#ef7048','#b84f72','#e7a35b'],
 'mono'=>['#eeeeea','#ffffff','#202020','#666666','#333333','#888888','#555555']
];
$names=['paday'=>'PADAY — Cream & Teal','midnight'=>'Midnight Ride','forest'=>'Forest Route','sunset'=>'Sunset Boulevard','mono'=>'Monochrome'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$preset=(string)($_POST['preset']??'custom');$q=db()->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
 if(isset($presets[$preset])){$values=array_combine(array_keys($colors),$presets[$preset]);}
 else{$values=[];foreach($colors as $key=>$fallback){$value=(string)($_POST[$key]??$fallback);if(!preg_match('/^#[0-9a-fA-F]{6}$/',$value))throw new RuntimeException('Format warna tidak valid.');$values[$key]=strtolower($value);}}
 foreach($values as $key=>$value)$q->execute([$key,$value]);
 $q->execute(['theme_preset',isset($presets[$preset])?$preset:'custom']);
 flash('Tema berhasil disimpan.');redirect('admin/appearance.php');
}
$current=[];foreach($colors as $key=>$fallback)$current[$key]=setting($key,$fallback);
admin_header('Tema Website');
?><div class="panel"><p class="muted">Pilih satu palet untuk seluruh website, termasuk tombol, navigasi, kartu, dan elemen utama Rute Gowes. Atur warna manual bila diperlukan. Tema diterapkan ke seluruh halaman dan elemen utama Rute Gowes.</p><form method="post" id="themeForm"><?=csrf_field()?><div class="field"><label>THEME COLLECTION</label><select name="preset" id="themePreset"><option value="custom">Custom Colors</option><?php foreach($names as $key=>$name):?><option value="<?=e($key)?>" <?=setting('theme_preset','paday')===$key?'selected':''?>><?=e($name)?></option><?php endforeach?></select></div><div class="form-grid"><?php foreach($colors as $key=>$fallback):?><div class="field"><label><?=e(strtoupper(str_replace('theme_','',$key)))?></label><input type="color" data-theme-color name="<?=e($key)?>" value="<?=e($current[$key])?>"></div><?php endforeach?></div><div class="theme-swatches" id="themeSwatches" aria-label="Pratinjau palet"></div><div class="theme-preview" id="themePreview"><small>PADAY.ID / LIVE PREVIEW</small><h2>THINK. RIDE. CREATE.</h2><p>Math Teacher · Cycling · HipHop</p><span>RUTE GOWES</span></div><button class="admin-btn">SIMPAN TEMA</button></form></div>
<script>
const presets=<?=json_encode($presets,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
const keys=<?=json_encode(array_keys($colors))?>,form=document.getElementById('themeForm'),preview=document.getElementById('themePreview'),select=document.getElementById('themePreset');
const inputs=[...form.querySelectorAll('[data-theme-color]')];
function paint(){const v=Object.fromEntries(inputs.map(i=>[i.name,i.value]));preview.style.background=v.theme_bg;preview.style.color=v.theme_text;preview.style.borderColor=v.theme_accent;preview.querySelector('p').style.color=v.theme_muted;preview.querySelector('span').style.color=v.theme_secondary;preview.querySelector('h2').style.color=v.theme_accent;const sw=document.getElementById('themeSwatches');sw.replaceChildren(...[v.theme_bg,v.theme_panel,v.theme_text,v.theme_accent,v.theme_secondary,v.theme_blue].map(color=>{const el=document.createElement('i');el.style.background=color;el.title=color;return el;}));}
inputs.forEach(i=>i.addEventListener('input',()=>{select.value='custom';paint();}));
select.addEventListener('change',()=>{if(!presets[select.value])return;keys.forEach((key,i)=>inputs.find(x=>x.name===key).value=presets[select.value][i]);paint();});
paint();
</script><?php admin_footer();