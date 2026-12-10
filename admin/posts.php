<?php
require __DIR__ . '/_layout.php';
function make_slug(string $s):string {
    $s=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$s) ?: $s;
    $s=strtolower(trim($s)); $s=preg_replace('/[^a-z0-9]+/','-',$s);
    return trim($s,'-') ?: 'artikel';
}
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='delete'){
    verify_csrf(); db()->prepare('DELETE FROM posts WHERE id=?')->execute([(int)($_POST['id']??0)]);
    flash('Tulisan berhasil dihapus.'); redirect('admin/posts.php');
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $id=(int)($_POST['id']??0);
    $title=trim((string)($_POST['title']??''));
    $slug=make_slug((string)($_POST['slug']?:$title));
    $check=db()->prepare('SELECT id FROM posts WHERE slug=? AND id<>?'); $check->execute([$slug,$id]);
    if($check->fetch()) $slug.='-'.substr(bin2hex(random_bytes(3)),0,6);
    $old=null;
    if($id){$q=db()->prepare('SELECT image FROM posts WHERE id=?');$q->execute([$id]);$old=$q->fetchColumn()?:null;}
    $image=upload_image('image',$old);
    $status=($_POST['status']??'draft')==='published'?'published':'draft';
    $publishedAt=$status==='published'?date('Y-m-d H:i:s'):null;
    $data=[$title,$slug,trim((string)($_POST['category']??'Umum')),trim((string)($_POST['content']??'')),$image,trim((string)($_POST['meta_title']??'')),trim((string)($_POST['meta_description']??'')),$status,$publishedAt];
    if($id){$data[]=$id;db()->prepare('UPDATE posts SET title=?,slug=?,category=?,content=?,image=?,meta_title=?,meta_description=?,status=?,published_at=? WHERE id=?')->execute($data);}
    else db()->prepare('INSERT INTO posts(title,slug,category,content,image,meta_title,meta_description,status,published_at) VALUES(?,?,?,?,?,?,?,?,?)')->execute($data);
    flash('Tulisan berhasil disimpan.'); redirect('admin/posts.php');
}
$edit=null;
if(isset($_GET['edit'])){$q=db()->prepare('SELECT * FROM posts WHERE id=?');$q->execute([(int)$_GET['edit']]);$edit=$q->fetch();}
$rows=db()->query('SELECT * FROM posts ORDER BY created_at DESC')->fetchAll();
admin_header('Kelola Tulisan');
?><div class="panel"><div class="eyebrow">EDITOR / NOTEBOOK</div><h2><?=$edit?'Edit Tulisan':'Tulis Artikel Baru'?></h2><form method="post" enctype="multipart/form-data"><?=csrf_field()?><input type="hidden" name="id" value="<?=(int)($edit['id']??0)?>"><div class="form-grid">
<div class="field full"><label>JUDUL</label><input name="title" required value="<?=e($edit['title']??'')?>"></div>
<div class="field"><label>SLUG URL</label><input name="slug" placeholder="otomatis-dari-judul" value="<?=e($edit['slug']??'')?>"></div>
<div class="field"><label>KATEGORI</label><input name="category" value="<?=e($edit['category']??'Umum')?>"></div>
<div class="field"><label>STATUS</label><select name="status"><option value="draft" <?=($edit['status']??'draft')==='draft'?'selected':''?>>Draft</option><option value="published" <?=($edit['status']??'')==='published'?'selected':''?>>Published</option></select></div>
<div class="field"><label>GAMBAR SAMPUL</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"></div>
<div class="field"><label>SEO TITLE</label><input name="meta_title" maxlength="180" value="<?=e($edit['meta_title']??'')?>"></div>
<div class="field full"><label>SEO DESCRIPTION</label><input name="meta_description" maxlength="255" value="<?=e($edit['meta_description']??'')?>"></div>
<div class="field full"><label>ISI TULISAN — MARKDOWN EDITOR</label>
<div class="editor-toolbar"><button type="button" data-wrap="**" title="Bold"><b>B</b></button><button type="button" data-wrap="*" title="Italic"><i>I</i></button><button type="button" data-prefix="## " title="Heading">H2</button><button type="button" data-prefix="- " title="Bullet">• List</button><button type="button" data-prefix="> " title="Quote">❝ Quote</button><button type="button" data-wrap="`" title="Code">Code</button></div>
<textarea id="markdownEditor" name="content" style="min-height:320px" required placeholder="# Judul bagian&#10;&#10;Tulis ceritamu di sini. Gunakan toolbar atau Markdown."><?=e($edit['content']??'')?></textarea>
<p class="hint">Mendukung heading (#), bold (**teks**), italic (*teks*), bullet (-), kutipan (&gt;), kode (`teks`), dan tautan [label](https://alamat).</p>
</div></div><div class="actions-inline"><button class="admin-btn">SIMPAN TULISAN</button><?php if($edit && $edit['status']==='published'):?><a class="admin-btn secondary-btn" target="_blank" href="<?=url('article.php?slug='.rawurlencode($edit['slug']))?>">LIHAT ARTIKEL ↗</a><?php endif?></div></form></div>
<div class="panel" style="margin-top:22px"><h2>Daftar Tulisan</h2><div class="table-wrap"><table class="admin-table"><tr><th>JUDUL</th><th>STATUS</th><th>AKSI</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['title'])?><br><small class="muted"><?=e($r['slug'])?></small></td><td><?=e($r['status'])?></td><td class="actions-inline"><a href="?edit=<?=$r['id']?>">Edit</a><?php if($r['status']==='published'):?><a target="_blank" href="<?=url('article.php?slug='.rawurlencode($r['slug']))?>">Lihat</a><?php endif?><form method="post" onsubmit="return confirm('Hapus tulisan ini?')"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="danger-link">Hapus</button></form></td></tr><?php endforeach?></table></div></div>
<script>
document.querySelectorAll('.editor-toolbar button').forEach(button=>button.addEventListener('click',()=>{const area=document.getElementById('markdownEditor');const start=area.selectionStart,end=area.selectionEnd,selected=area.value.slice(start,end);let insert='';if(button.dataset.wrap){const mark=button.dataset.wrap;insert=mark+(selected||'teks')+mark;}else{const prefix=button.dataset.prefix;insert=selected?selected.split('\n').map(line=>prefix+line).join('\n'):prefix;}area.setRangeText(insert,start,end,'select');area.focus();}));
</script>
<?php admin_footer();