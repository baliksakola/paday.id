<?php
require __DIR__ . '/_layout.php';
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='delete'){verify_csrf();db()->prepare('DELETE FROM projects WHERE id=?')->execute([(int)($_POST['id']??0)]);flash('Projek berhasil dihapus.');redirect('admin/projects.php');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$id=(int)($_POST['id']??0);$old=null;
 if($id){$q=db()->prepare('SELECT image FROM projects WHERE id=?');$q->execute([$id]);$old=$q->fetchColumn()?:null;}
 $image=upload_image('image',$old);
 $data=[trim((string)($_POST['title']??'')),trim((string)($_POST['category']??'')),trim((string)($_POST['description']??'')),trim((string)($_POST['project_url']??'')),$image,trim((string)($_POST['meta_title']??'')),trim((string)($_POST['meta_description']??'')),(int)($_POST['sort_order']??0),($_POST['status']??'draft')==='published'?'published':'draft'];
 if($id){$data[]=$id;db()->prepare('UPDATE projects SET title=?,category=?,description=?,project_url=?,image=?,meta_title=?,meta_description=?,sort_order=?,status=? WHERE id=?')->execute($data);}
 else db()->prepare('INSERT INTO projects(title,category,description,project_url,image,meta_title,meta_description,sort_order,status) VALUES(?,?,?,?,?,?,?,?,?)')->execute($data);
 flash('Projek berhasil disimpan.');redirect('admin/projects.php');
}
$edit=null;if(isset($_GET['edit'])){$q=db()->prepare('SELECT * FROM projects WHERE id=?');$q->execute([(int)$_GET['edit']]);$edit=$q->fetch();}
$rows=db()->query('SELECT * FROM projects ORDER BY sort_order,created_at DESC')->fetchAll();admin_header('Kelola Projek');
?><div class="panel"><div class="eyebrow">PORTFOLIO / BUILD LOG</div><h2><?=$edit?'Edit Projek':'Tambah Projek'?></h2><form method="post" enctype="multipart/form-data"><?=csrf_field()?><input type="hidden" name="id" value="<?=(int)($edit['id']??0)?>"><div class="form-grid">
<div class="field"><label>NAMA PROJEK</label><input name="title" required value="<?=e($edit['title']??'')?>"></div><div class="field"><label>KATEGORI</label><input name="category" value="<?=e($edit['category']??'Education')?>"></div>
<div class="field full"><label>DESKRIPSI / CERITA PROJEK</label><textarea name="description" required><?=e($edit['description']??'')?></textarea></div>
<div class="field"><label>URL EKSTERNAL (OPSIONAL)</label><input name="project_url" type="url" value="<?=e($edit['project_url']??'')?>"></div><div class="field"><label>URUTAN</label><input type="number" name="sort_order" value="<?=e((string)($edit['sort_order']??0))?>"></div>
<div class="field"><label>STATUS</label><select name="status"><option value="published" <?=($edit['status']??'published')==='published'?'selected':''?>>Published</option><option value="draft" <?=($edit['status']??'')==='draft'?'selected':''?>>Draft</option></select></div><div class="field"><label>GAMBAR</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"></div>
<div class="field"><label>SEO TITLE</label><input name="meta_title" maxlength="180" value="<?=e($edit['meta_title']??'')?>"></div><div class="field"><label>SEO DESCRIPTION</label><input name="meta_description" maxlength="255" value="<?=e($edit['meta_description']??'')?>"></div>
</div><button class="admin-btn">SIMPAN PROJEK</button></form></div>
<div class="panel" style="margin-top:22px"><h2>Daftar Projek</h2><div class="table-wrap"><table class="admin-table"><tr><th>JUDUL</th><th>STATUS</th><th>AKSI</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['title'])?><br><small class="muted">ID #<?=$r['id']?></small></td><td><?=e($r['status'])?></td><td class="actions-inline"><a href="?edit=<?=$r['id']?>">Edit</a><?php if($r['status']==='published'):?><a target="_blank" href="<?=url('project.php?id='.(int)$r['id'])?>">Detail ↗</a><?php endif?><form method="post" onsubmit="return confirm('Hapus projek ini?')"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="danger-link">Hapus</button></form></td></tr><?php endforeach?></table></div></div><?php admin_footer();