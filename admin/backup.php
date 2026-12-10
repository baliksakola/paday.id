<?php
require __DIR__ . '/_layout.php';
if(isset($_GET['download'])){
 $tables=db()->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
 $out="-- Pixel Persona CMS backup\n-- ".date('c')."\nSET FOREIGN_KEY_CHECKS=0;\n\n";
 foreach($tables as $table){
  $qtable='`'.str_replace('`','``',$table).'`';
  $create=db()->query("SHOW CREATE TABLE $qtable")->fetch(PDO::FETCH_NUM);
  $out.="DROP TABLE IF EXISTS $qtable;\n".$create[1].";\n\n";
  foreach(db()->query("SELECT * FROM $qtable") as $row){
   $cols=array_map(fn($c)=>'`'.str_replace('`','``',$c).'`',array_keys($row));
   $vals=array_map(fn($v)=>$v===null?'NULL':db()->quote((string)$v),array_values($row));
   $out.="INSERT INTO $qtable (".implode(',',$cols).") VALUES (".implode(',',$vals).");\n";
  }
  $out.="\n";
 }
 $out.="SET FOREIGN_KEY_CHECKS=1;\n";
 header('Content-Type: application/sql; charset=utf-8');
 header('Content-Disposition: attachment; filename="pixel-persona-backup-'.date('Ymd-His').'.sql"');
 echo $out; exit;
}
admin_header('Backup Database');
?><div class="panel"><h2>Cadangkan database</h2><p class="muted">Unduh seluruh tabel MySQL sebagai file SQL. Simpan backup di perangkat pribadi yang aman, bukan di folder website publik.</p><a class="admin-btn" href="<?=url('admin/backup.php?download=1')?>">UNDUH BACKUP SQL ↓</a><p class="hint">Folder uploads berisi gambar dan perlu dicadangkan terpisah melalui File Manager hosting.</p></div><?php admin_footer();