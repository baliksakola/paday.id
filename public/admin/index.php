<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/core/Auth.php';
require_once dirname(__DIR__, 2) . '/app/core/Csrf.php';
require_once dirname(__DIR__, 2) . '/app/core/Validator.php';
require_once dirname(__DIR__, 2) . '/app/core/Upload.php';
require_once dirname(__DIR__, 2) . '/app/core/Content.php';
require_once dirname(__DIR__, 2) . '/app/core/View.php';
Auth::requireLogin();
$pdo = db();
if (!$pdo) { http_response_code(503); exit('Database belum terhubung.'); }

function admin_notice(string $message, bool $error=false): void {
    echo '<div class="admin-alert'.($error?' error':'').'" role="status">'.e($message).'</div>';
}
function admin_redirect(string $section): never {
    header('Location: index.php?section='.rawurlencode($section));
    exit;
}
$section = (string)($_GET['section'] ?? 'dashboard');
$allowedSections = ['dashboard','profile','projects','articles','links','messages','media','security'];
if (!in_array($section,$allowedSections,true)) $section='dashboard';
$notice = '';
$error = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    Csrf::verifyRequest();
    try {
        $action=(string)($_POST['action'] ?? '');
        $adminId=(int)Auth::user()['id'];
        switch ($action) {
            case 'change_password':
                $currentPassword=(string)($_POST['current_password']??'');
                $newPassword=(string)($_POST['new_password']??'');
                $confirmPassword=(string)($_POST['confirm_password']??'');
                $account=$pdo->prepare('SELECT password_hash FROM admins WHERE id=? AND is_active=1 LIMIT 1');
                $account->execute([$adminId]);
                $accountRow=$account->fetch();
                if(!$accountRow || !password_verify($currentPassword,(string)$accountRow['password_hash'])) {
                    throw new RuntimeException('Password saat ini tidak benar.');
                }
                if(strlen($newPassword)<12) throw new RuntimeException('Password baru minimal 12 karakter.');
                if($newPassword!==$confirmPassword) throw new RuntimeException('Konfirmasi password baru tidak sama.');
                if($newPassword===$currentPassword) throw new RuntimeException('Password baru harus berbeda dari password saat ini.');
                $pdo->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash($newPassword,PASSWORD_DEFAULT),$adminId]);
                session_regenerate_id(true);
                $notice='Password berhasil diperbarui.';
                break;
            case 'save_profile':
                $profilePhoto=Upload::image($_FILES['photo']??[], $adminId);
                $stmt=$pdo->prepare('UPDATE profile SET full_name=?,display_name=?,professional_title=?,short_bio=?,full_bio=?,email=?,phone=?,whatsapp=?,address=?'.($profilePhoto?',photo_media_id=?':'').' WHERE id=1');
                $profileArgs=[
                    Validator::required((string)($_POST['full_name']??''),'Nama lengkap',160),
                    Validator::required((string)($_POST['display_name']??''),'Nama tampilan',100),
                    Validator::required((string)($_POST['professional_title']??''),'Jabatan',190),
                    trim((string)($_POST['short_bio']??'')),trim((string)($_POST['full_bio']??'')),
                    (trim((string)($_POST['email']??'')) !== '' ? Validator::email((string)$_POST['email']) : null),trim((string)($_POST['phone']??'')) ?: null,
                    trim((string)($_POST['whatsapp']??'')) ?: null,trim((string)($_POST['address']??'')) ?: null
                ];
                if($profilePhoto)$profileArgs[]=$profilePhoto;
                $stmt->execute($profileArgs);
                $notice='Profil berhasil diperbarui.'; break;
            case 'add_experience':
                $pdo->prepare('INSERT INTO cv_experiences (position_title,organization,location,description,start_date,end_date,is_current,sort_order) VALUES (?,?,?,?,?,?,?,?)')->execute([
                    Validator::required((string)$_POST['position_title'],'Jabatan',180),Validator::required((string)$_POST['organization'],'Organisasi',180),
                    trim((string)($_POST['location']??'')),trim((string)($_POST['description']??'')),
                    ($_POST['start_date']??'') ?: null,($_POST['end_date']??'') ?: null,isset($_POST['is_current'])?1:0,(int)($_POST['sort_order']??0)
                ]);
                $notice='Pengalaman ditambahkan.'; break;
            case 'delete_experience':
                $pdo->prepare('DELETE FROM cv_experiences WHERE id=?')->execute([(int)$_POST['id']]); $notice='Pengalaman dihapus.'; break;
            case 'add_education':
                $pdo->prepare('INSERT INTO cv_education (institution,qualification,field_of_study,description,start_year,end_year,sort_order) VALUES (?,?,?,?,?,?,?)')->execute([
                    Validator::required((string)$_POST['institution'],'Institusi',180),trim((string)($_POST['qualification']??'')),trim((string)($_POST['field_of_study']??'')),
                    trim((string)($_POST['description']??'')),($_POST['start_year']??'')!==''?(int)$_POST['start_year']:null,($_POST['end_year']??'')!==''?(int)$_POST['end_year']:null,(int)($_POST['sort_order']??0)
                ]); $notice='Pendidikan ditambahkan.'; break;
            case 'delete_education':
                $pdo->prepare('DELETE FROM cv_education WHERE id=?')->execute([(int)$_POST['id']]); $notice='Pendidikan dihapus.'; break;
            case 'add_skill':
                $pdo->prepare('INSERT INTO cv_skills (skill_name,skill_group,proficiency,sort_order) VALUES (?,?,?,?)')->execute([
                    Validator::required((string)$_POST['skill_name'],'Keahlian',120),trim((string)($_POST['skill_group']??'Umum')) ?: 'Umum',
                    ($_POST['proficiency']??'')!==''?(int)$_POST['proficiency']:null,(int)($_POST['sort_order']??0)
                ]); $notice='Keahlian ditambahkan.'; break;
            case 'delete_skill':
                $pdo->prepare('DELETE FROM cv_skills WHERE id=?')->execute([(int)$_POST['id']]); $notice='Keahlian dihapus.'; break;
            case 'save_project':
                $id=(int)($_POST['id']??0);
                $title=Validator::required((string)($_POST['title']??''),'Judul proyek',190);
                $slug=trim((string)($_POST['slug']??'')) ?: strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/','-',iconv('UTF-8','ASCII//TRANSLIT',$title) ?: $title),'-'));
                $summary=trim((string)($_POST['summary']??'')); $description=trim((string)($_POST['description']??''));
                $url=Validator::optionalUrl((string)($_POST['project_url']??''),'URL proyek');
                $repoUrl=Validator::optionalUrl((string)($_POST['repository_url']??''),'URL repositori');
                $status=in_array($_POST['status']??'draft',['draft','published','archived'],true)?$_POST['status']:'draft';
                $cover=Upload::image($_FILES['cover']??[], $adminId);
                if ($id) {
                    $sql='UPDATE projects SET title=?,slug=?,summary=?,description=?,project_url=?,repository_url=?,status=?,featured=?,sort_order=?,published_at=?'.($cover?',cover_media_id=?':'').' WHERE id=?';
                    $args=[$title,$slug,$summary,$description,$url,$repoUrl,$status,isset($_POST['featured'])?1:0,(int)($_POST['sort_order']??0),$status==='published'?((($_POST['published_at']??'') ?: date('Y-m-d H:i:s'))):null];
                    if($cover)$args[]=$cover; $args[]=$id; $pdo->prepare($sql)->execute($args);
                } else {
                    $pdo->prepare('INSERT INTO projects (title,slug,summary,description,project_url,repository_url,status,featured,sort_order,published_at,cover_media_id) VALUES (?,?,?,?,?,?,?,?,?,?,?)')->execute([$title,$slug,$summary,$description,$url,$repoUrl,$status,isset($_POST['featured'])?1:0,(int)($_POST['sort_order']??0),$status==='published'?($_POST['published_at']?:date('Y-m-d H:i:s')):null,$cover]);
                }
                $notice='Proyek disimpan.'; break;
            case 'delete_project':
                $pdo->prepare('DELETE FROM projects WHERE id=?')->execute([(int)$_POST['id']]); $notice='Proyek dihapus.'; break;
            case 'save_article':
                $id=(int)($_POST['id']??0); $title=Validator::required((string)($_POST['title']??''),'Judul artikel',220);
                $slug=trim((string)($_POST['slug']??'')) ?: strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/','-',iconv('UTF-8','ASCII//TRANSLIT',$title) ?: $title),'-'));
                $status=in_array($_POST['status']??'draft',['draft','published','scheduled','archived'],true)?$_POST['status']:'draft';
                $category=($_POST['category_id']??'')!==''?(int)$_POST['category_id']:null;
                $body=Content::sanitizeArticleHtml((string)($_POST['body_html']??''));
                $cover=Upload::image($_FILES['cover']??[], $adminId);
                $published=$status==='published'?($_POST['published_at']?:date('Y-m-d H:i:s')):(($_POST['published_at']??'') ?: null);
                if($id){
                    $sql='UPDATE articles SET title=?,slug=?,excerpt=?,category_id=?,body_html=?,math_source=?,status=?,published_at=?'.($cover?',cover_media_id=?':'').' WHERE id=?';
                    $args=[$title,$slug,trim((string)($_POST['excerpt']??'')),$category,$body,trim((string)($_POST['math_source']??'')),$status,$published];
                    if($cover)$args[]=$cover; $args[]=$id; $pdo->prepare($sql)->execute($args);
                }else{
                    $pdo->prepare('INSERT INTO articles (author_id,title,slug,excerpt,category_id,body_html,math_source,status,published_at,cover_media_id) VALUES (?,?,?,?,?,?,?,?,?,?)')->execute([$adminId,$title,$slug,trim((string)($_POST['excerpt']??'')),$category,$body,trim((string)($_POST['math_source']??'')),$status,$published,$cover]);
                }
                $notice='Artikel disimpan.'; break;
            case 'delete_article':
                $pdo->prepare('DELETE FROM articles WHERE id=?')->execute([(int)$_POST['id']]); $notice='Artikel dihapus.'; break;
            case 'add_category':
                $name=Validator::required((string)$_POST['name'],'Nama kategori',100);
                $slug=trim((string)($_POST['slug']??'')) ?: strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/','-',iconv('UTF-8','ASCII//TRANSLIT',$name) ?: $name),'-'));
                $pdo->prepare('INSERT INTO article_categories (name,slug,description,sort_order) VALUES (?,?,?,?)')->execute([$name,$slug,trim((string)($_POST['description']??'')),(int)($_POST['sort_order']??0)]);
                $notice='Kategori ditambahkan.'; break;
            case 'save_link':
                $id=(int)($_POST['id']??0); $title=Validator::required((string)$_POST['title'],'Nama tautan',160);
                $url=Validator::required((string)$_POST['url'],'URL',500); Validator::optionalUrl($url,'URL');
                $data=[$title,trim((string)($_POST['description']??'')),$url,trim((string)($_POST['icon']??'')),trim((string)($_POST['link_group']??'Aplikasi')) ?: 'Aplikasi',isset($_POST['open_new_tab'])?1:0,isset($_POST['is_visible'])?1:0,(int)($_POST['sort_order']??0)];
                if($id){$data[]=$id;$pdo->prepare('UPDATE portal_links SET title=?,description=?,url=?,icon=?,link_group=?,open_new_tab=?,is_visible=?,sort_order=? WHERE id=?')->execute($data);}
                else $pdo->prepare('INSERT INTO portal_links (title,description,url,icon,link_group,open_new_tab,is_visible,sort_order) VALUES (?,?,?,?,?,?,?,?)')->execute($data);
                $notice='Tautan disimpan.'; break;
            case 'delete_link':
                $pdo->prepare('DELETE FROM portal_links WHERE id=?')->execute([(int)$_POST['id']]); $notice='Tautan dihapus.'; break;
            case 'message_status':
                $status=in_array($_POST['status']??'',['unread','read','replied','archived'],true)?$_POST['status']:'unread';
                $pdo->prepare('UPDATE contact_messages SET status=? WHERE id=?')->execute([$status,(int)$_POST['id']]); $notice='Status pesan diperbarui.'; break;
            case 'upload_media':
                $mediaId=Upload::image($_FILES['media']??[], $adminId);
                if(!$mediaId) throw new RuntimeException('Pilih gambar terlebih dahulu.');
                $pdo->prepare('UPDATE media_library SET alt_text=? WHERE id=?')->execute([trim((string)($_POST['alt_text']??'')),$mediaId]);
                $notice='Gambar berhasil diunggah.'; break;
            default: throw new InvalidArgumentException('Aksi tidak dikenal.');
        }
    } catch (Throwable $exception) {
        $error=$exception instanceof PDOException ? 'Data gagal disimpan. Periksa slug duplikat dan isian formulir.' : $exception->getMessage();
        error_log('[PADAY.ID admin] '.$exception->getMessage());
    }
}
$editProject=isset($_GET['edit_project'])?row('SELECT * FROM projects WHERE id=?',[(int)$_GET['edit_project']]):null;
$editArticle=isset($_GET['edit_article'])?row('SELECT * FROM articles WHERE id=?',[(int)$_GET['edit_article']]):null;
$editLink=isset($_GET['edit_link'])?row('SELECT * FROM portal_links WHERE id=?',[(int)$_GET['edit_link']]):null;
admin_header(ucfirst($section),$section);
echo '<div class="admin-content">';
if($notice)admin_notice($notice);
if($error)admin_notice($error,true);

if($section==='security'){
 echo '<section class="admin-panel"><h2>Ganti password admin</h2><p class="admin-muted">Gunakan password unik minimal 12 karakter. Jangan gunakan kembali password dari akun lain.</p><form class="admin-form" method="post" autocomplete="off">'.Csrf::field().'<input type="hidden" name="action" value="change_password"><label class="full">Password saat ini<input type="password" name="current_password" autocomplete="current-password" required></label><label>Password baru<input type="password" name="new_password" minlength="12" autocomplete="new-password" required></label><label>Ulangi password baru<input type="password" name="confirm_password" minlength="12" autocomplete="new-password" required></label><button class="admin-button" type="submit">PERBARUI PASSWORD</button></form></section>';
}
if($section==='dashboard'){
 $counts=[
 'Proyek'=> (int)($pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn()),
 'Artikel'=> (int)($pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn()),
 'Tautan'=> (int)($pdo->query('SELECT COUNT(*) FROM portal_links')->fetchColumn()),
 'Pesan belum dibaca'=> (int)($pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status='unread'")->fetchColumn())
 ];
 echo '<div class="admin-stats">';
 foreach($counts as $label=>$count)echo '<div class="admin-stat"><small>'.e(strtoupper($label)).'</small><strong>'.$count.'</strong></div>';
 echo '</div><section class="admin-panel"><h2>Ringkasan pengelolaan</h2><p class="admin-muted">Gunakan navigasi untuk memperbarui profil dan CV, mengelola portofolio, menerbitkan artikel, mengatur tautan portal, meninjau pesan pengunjung, serta mengunggah media.</p><p class="admin-muted">Akun aktif: '.e(Auth::user()['email']??'').'</p></section>';
}
if($section==='profile'){
 $p=row('SELECT * FROM profile WHERE id=1')??[];
 echo '<section class="admin-panel"><h2>Profil utama</h2><form class="admin-form" method="post" enctype="multipart/form-data">'.Csrf::field().'<input type="hidden" name="action" value="save_profile">';
 $fields=['full_name'=>'Nama lengkap','display_name'=>'Nama tampilan','professional_title'=>'Jabatan/profesi','email'=>'Email','phone'=>'Telepon','whatsapp'=>'WhatsApp','address'=>'Alamat'];
 foreach($fields as $key=>$label)echo '<label>'.e($label).'<input name="'.e($key).'" value="'.e($p[$key]??'').'"></label>';
 echo '<label>Foto profil<input type="file" name="photo" accept="image/jpeg,image/png,image/webp,image/gif"></label><label class="full">Bio singkat<textarea name="short_bio">'.e($p['short_bio']??'').'</textarea></label><label class="full">Bio lengkap<textarea name="full_bio">'.e($p['full_bio']??'').'</textarea></label><button class="admin-button" type="submit">SIMPAN PROFIL</button></form></section>';
 $exp=rows('SELECT * FROM cv_experiences ORDER BY sort_order,start_date DESC');
 echo '<h2 class="admin-section-title">Pengalaman kerja</h2><section class="admin-panel"><form class="admin-form" method="post">'.Csrf::field().'<input type="hidden" name="action" value="add_experience"><label>Jabatan<input name="position_title" required></label><label>Organisasi<input name="organization" required></label><label>Lokasi<input name="location"></label><label>Tanggal mulai<input type="date" name="start_date"></label><label>Tanggal selesai<input type="date" name="end_date"></label><label>Urutan<input type="number" name="sort_order" value="0"></label><label class="full">Deskripsi<textarea name="description"></textarea></label><label><span><input type="checkbox" name="is_current" value="1"> Masih berlangsung</span></label><button class="admin-button">TAMBAH PENGALAMAN</button></form><div class="admin-table-wrap"><table class="admin-table"><tr><th>POSISI</th><th>ORGANISASI</th><th></th></tr>';
 foreach($exp as $v)echo '<tr><td>'.e($v['position_title']).'</td><td>'.e($v['organization']).'</td><td><form method="post">'.Csrf::field().'<input type="hidden" name="action" value="delete_experience"><input type="hidden" name="id" value="'.(int)$v['id'].'"><button class="admin-danger">Hapus</button></form></td></tr>';
 echo '</table></div></section>';
 $edu=rows('SELECT * FROM cv_education ORDER BY sort_order,end_year DESC');
 echo '<h2 class="admin-section-title">Pendidikan</h2><section class="admin-panel"><form class="admin-form" method="post">'.Csrf::field().'<input type="hidden" name="action" value="add_education"><label>Institusi<input name="institution" required></label><label>Kualifikasi<input name="qualification"></label><label>Bidang studi<input name="field_of_study"></label><label>Tahun mulai<input type="number" name="start_year"></label><label>Tahun selesai<input type="number" name="end_year"></label><label>Urutan<input type="number" name="sort_order" value="0"></label><label class="full">Deskripsi<textarea name="description"></textarea></label><button class="admin-button">TAMBAH PENDIDIKAN</button></form><div class="admin-table-wrap"><table class="admin-table"><tr><th>INSTITUSI</th><th>KUALIFIKASI</th><th></th></tr>';
 foreach($edu as $v)echo '<tr><td>'.e($v['institution']).'</td><td>'.e($v['qualification']).'</td><td><form method="post">'.Csrf::field().'<input type="hidden" name="action" value="delete_education"><input type="hidden" name="id" value="'.(int)$v['id'].'"><button class="admin-danger">Hapus</button></form></td></tr>';
 echo '</table></div></section>';
 $skills=rows('SELECT * FROM cv_skills ORDER BY skill_group,sort_order');
 echo '<h2 class="admin-section-title">Keahlian</h2><section class="admin-panel"><form class="admin-form" method="post">'.Csrf::field().'<input type="hidden" name="action" value="add_skill"><label>Nama keahlian<input name="skill_name" required></label><label>Kelompok<input name="skill_group" value="Umum"></label><label>Level (1–100)<input type="number" min="1" max="100" name="proficiency"></label><label>Urutan<input type="number" name="sort_order" value="0"></label><button class="admin-button">TAMBAH KEAHLIAN</button></form><div class="admin-table-wrap"><table class="admin-table"><tr><th>KEAHLIAN</th><th>KELOMPOK</th><th></th></tr>';
 foreach($skills as $v)echo '<tr><td>'.e($v['skill_name']).'</td><td>'.e($v['skill_group']).'</td><td><form method="post">'.Csrf::field().'<input type="hidden" name="action" value="delete_skill"><input type="hidden" name="id" value="'.(int)$v['id'].'"><button class="admin-danger">Hapus</button></form></td></tr>';
 echo '</table></div></section>';
}
if($section==='projects'){
 $v=$editProject??[];
 echo '<section class="admin-panel"><h2>'.($editProject?'Edit proyek':'Tambah proyek').'</h2><form class="admin-form" method="post" enctype="multipart/form-data">'.Csrf::field().'<input type="hidden" name="action" value="save_project"><input type="hidden" name="id" value="'.(int)($v['id']??0).'"><label>Judul proyek<input name="title" required value="'.e($v['title']??'').'"></label><label>Slug (opsional)<input name="slug" value="'.e($v['slug']??'').'"></label><label>URL proyek<input name="project_url" value="'.e($v['project_url']??'').'"></label><label>URL repositori<input name="repository_url" value="'.e($v['repository_url']??'').'"></label><label>Status<select name="status">';
 foreach(['draft'=>'Draft','published'=>'Publikasikan','archived'=>'Arsip'] as $key=>$label)echo '<option value="'.$key.'"'.(($v['status']??'draft')===$key?' selected':'').'>'.$label.'</option>';
 echo '</select></label><label>Urutan<input type="number" name="sort_order" value="'.(int)($v['sort_order']??0).'"></label><label class="full">Ringkasan<textarea name="summary">'.e($v['summary']??'').'</textarea></label><label class="full">Deskripsi<textarea name="description">'.e($v['description']??'').'</textarea></label><label>Gambar sampul<input type="file" name="cover" accept="image/jpeg,image/png,image/webp,image/gif"></label><label><span><input type="checkbox" name="featured" value="1"'.(!empty($v['featured'])?' checked':'').'> Proyek pilihan</span></label><button class="admin-button">SIMPAN PROYEK</button></form></section>';
 $list=rows('SELECT id,title,slug,status,featured FROM projects ORDER BY created_at DESC');
 echo '<section class="admin-panel"><h2>Daftar proyek</h2><div class="admin-table-wrap"><table class="admin-table"><tr><th>JUDUL</th><th>STATUS</th><th>AKSI</th></tr>';
 foreach($list as $x)echo '<tr><td>'.e($x['title']).'</td><td><span class="admin-badge">'.e($x['status']).'</span></td><td><div class="admin-actions"><a class="admin-small" href="index.php?section=projects&edit_project='.(int)$x['id'].'">Edit</a><form method="post">'.Csrf::field().'<input type="hidden" name="action" value="delete_project"><input type="hidden" name="id" value="'.(int)$x['id'].'"><button class="admin-danger">Hapus</button></form></div></td></tr>';
 echo '</table></div></section>';
}
if($section==='articles'){
 $v=$editArticle??[]; $cats=rows('SELECT id,name FROM article_categories ORDER BY sort_order,name');
 echo '<section class="admin-panel"><h2>'.($editArticle?'Edit artikel':'Tulis artikel / materi').'</h2><form class="admin-form" method="post" enctype="multipart/form-data">'.Csrf::field().'<input type="hidden" name="action" value="save_article"><input type="hidden" name="id" value="'.(int)($v['id']??0).'"><label class="full">Judul<input name="title" required value="'.e($v['title']??'').'"></label><label>Slug<input name="slug" value="'.e($v['slug']??'').'"></label><label>Kategori<select name="category_id"><option value="">Tanpa kategori</option>';
 foreach($cats as $cat)echo '<option value="'.(int)$cat['id'].'"'.((int)($v['category_id']??0)===(int)$cat['id']?' selected':'').'>'.e($cat['name']).'</option>';
 echo '</select></label><label>Status<select name="status">';
 foreach(['draft'=>'Draft','published'=>'Publikasikan','scheduled'=>'Terjadwal','archived'=>'Arsip'] as $key=>$label)echo '<option value="'.$key.'"'.(($v['status']??'draft')===$key?' selected':'').'>'.$label.'</option>';
 echo '</select></label><label>Tanggal publikasi<input type="datetime-local" name="published_at" value="'.e(!empty($v['published_at'])?date('Y-m-d\TH:i',strtotime($v['published_at'])):'').'"></label><label class="full">Ringkasan<textarea name="excerpt">'.e($v['excerpt']??'').'</textarea></label><label class="full">Isi artikel (HTML dasar: p, h2, h3, ul, ol, li, strong, em, blockquote, a)<textarea name="body_html" rows="12">'.e($v['body_html']??'').'</textarea></label><label class="full">Sumber rumus LaTeX<textarea name="math_source">'.e($v['math_source']??'').'</textarea></label><label>Gambar sampul<input type="file" name="cover" accept="image/jpeg,image/png,image/webp,image/gif"></label><button class="admin-button">SIMPAN ARTIKEL</button></form></section>';
 echo '<section class="admin-panel"><h2>Kategori artikel</h2><form class="admin-form" method="post">'.Csrf::field().'<input type="hidden" name="action" value="add_category"><label>Nama kategori<input name="name" required></label><label>Slug<input name="slug"></label><label>Deskripsi<input name="description"></label><label>Urutan<input type="number" name="sort_order" value="0"></label><button class="admin-button">TAMBAH KATEGORI</button></form></section>';
 $list=rows('SELECT a.id,a.title,a.status,a.slug,c.name category_name FROM articles a LEFT JOIN article_categories c ON c.id=a.category_id ORDER BY a.created_at DESC');
 echo '<section class="admin-panel"><h2>Daftar artikel</h2><div class="admin-table-wrap"><table class="admin-table"><tr><th>JUDUL</th><th>KATEGORI</th><th>STATUS</th><th>AKSI</th></tr>';
 foreach($list as $x)echo '<tr><td>'.e($x['title']).'</td><td>'.e($x['category_name']).'</td><td><span class="admin-badge">'.e($x['status']).'</span></td><td><div class="admin-actions"><a class="admin-small" href="index.php?section=articles&edit_article='.(int)$x['id'].'">Edit</a><form method="post">'.Csrf::field().'<input type="hidden" name="action" value="delete_article"><input type="hidden" name="id" value="'.(int)$x['id'].'"><button class="admin-danger">Hapus</button></form></div></td></tr>';
 echo '</table></div></section>';
}
if($section==='links'){
 $v=$editLink??[];
 echo '<section class="admin-panel"><h2>'.($editLink?'Edit tautan':'Tambah tautan portal').'</h2><form class="admin-form" method="post">'.Csrf::field().'<input type="hidden" name="action" value="save_link"><input type="hidden" name="id" value="'.(int)($v['id']??0).'"><label>Nama aplikasi/tautan<input name="title" required value="'.e($v['title']??'').'"></label><label>URL (http/https)<input type="url" name="url" required value="'.e($v['url']??'').'"></label><label>Kelompok<input name="link_group" value="'.e($v['link_group']??'Aplikasi').'"></label><label>Ikon/karakter<input name="icon" value="'.e($v['icon']??'↗').'"></label><label>Urutan<input type="number" name="sort_order" value="'.(int)($v['sort_order']??0).'"></label><label class="full">Deskripsi<textarea name="description">'.e($v['description']??'').'</textarea></label><label><span><input type="checkbox" name="open_new_tab" value="1"'.(!isset($v['open_new_tab'])||$v['open_new_tab']?' checked':'').'> Buka tab baru</span></label><label><span><input type="checkbox" name="is_visible" value="1"'.(!isset($v['is_visible'])||$v['is_visible']?' checked':'').'> Tampilkan di portal</span></label><button class="admin-button">SIMPAN TAUTAN</button></form></section>';
 $list=rows('SELECT * FROM portal_links ORDER BY link_group,sort_order,title');
 echo '<section class="admin-panel"><h2>Daftar tautan</h2><div class="admin-table-wrap"><table class="admin-table"><tr><th>NAMA</th><th>KELOMPOK</th><th>VISIBILITAS</th><th>AKSI</th></tr>';
 foreach($list as $x)echo '<tr><td>'.e($x['title']).'</td><td>'.e($x['link_group']).'</td><td>'.((int)$x['is_visible']?'Tampil':'Disembunyikan').'</td><td><div class="admin-actions"><a class="admin-small" href="index.php?section=links&edit_link='.(int)$x['id'].'">Edit</a><form method="post">'.Csrf::field().'<input type="hidden" name="action" value="delete_link"><input type="hidden" name="id" value="'.(int)$x['id'].'"><button class="admin-danger">Hapus</button></form></div></td></tr>';
 echo '</table></div></section>';
}
if($section==='messages'){
 $list=rows('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 200');
 echo '<section class="admin-panel"><h2>Pesan pengunjung (maksimal 200 terbaru)</h2><div class="admin-table-wrap"><table class="admin-table"><tr><th>PENGIRIM</th><th>PESAN</th><th>STATUS / AKSI</th></tr>';
 foreach($list as $x){echo '<tr><td>'.e($x['sender_name']).'<br>'.e($x['sender_email']).'<br><small>'.e($x['created_at']).'</small></td><td><b>'.e($x['subject']).'</b><br>'.nl2br(e($x['message_body'])).'</td><td><form method="post">'.Csrf::field().'<input type="hidden" name="action" value="message_status"><input type="hidden" name="id" value="'.(int)$x['id'].'"><select name="status">';
 foreach(['unread','read','replied','archived'] as $s)echo '<option'.($x['status']===$s?' selected':'').' value="'.$s.'">'.$s.'</option>';
 echo '</select> <button class="admin-small">Simpan</button></form></td></tr>';}
 echo '</table></div></section>';
}
if($section==='media'){
 echo '<section class="admin-panel"><h2>Unggah gambar</h2><p class="admin-muted">Format JPG, PNG, WEBP, GIF. Maksimal 5 MB. Nama file disimpan secara acak di luar direktori publik.</p><form class="admin-form" method="post" enctype="multipart/form-data">'.Csrf::field().'<input type="hidden" name="action" value="upload_media"><label>File gambar<input type="file" name="media" accept="image/jpeg,image/png,image/webp,image/gif" required></label><label>Teks alternatif<input name="alt_text" maxlength="255"></label><button class="admin-button">UNGGAH MEDIA</button></form></section>';
 $list=rows('SELECT original_name,relative_path,mime_type,file_size,alt_text,created_at FROM media_library ORDER BY created_at DESC LIMIT 100');
 echo '<section class="admin-panel"><h2>Media terbaru</h2><div class="admin-table-wrap"><table class="admin-table"><tr><th>NAMA ASLI</th><th>TIPE</th><th>UKURAN</th><th>TEKS ALTERNATIF</th></tr>';
 foreach($list as $x)echo '<tr><td>'.e($x['original_name']).'<br><small>'.e($x['relative_path']).'</small></td><td>'.e($x['mime_type']).'</td><td>'.number_format((int)$x['file_size']/1024,1).' KB</td><td>'.e($x['alt_text']).'</td></tr>';
 echo '</table></div></section>';
}
echo '</div>';
admin_footer();
