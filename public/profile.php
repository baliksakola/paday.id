<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
$profile = row('SELECT p.*,m.id AS photo_id FROM profile p LEFT JOIN media_library m ON m.id=p.photo_media_id WHERE p.id = 1') ?? [
 'full_name'=>'Dani Yayang Abdullah','display_name'=>'Dayang','professional_title'=>'Guru Matematika · Wakasek Sarana Prasarana',
 'short_bio'=>'Guru matematika dan pengelola sarana prasarana di SMKS Budi Mandiri Tanjungsari.',
 'full_bio'=>'Saya mengajar matematika dan mengelola sarana prasarana sekolah. Di luar kegiatan pendidikan, saya tertarik pada pengembangan website, aplikasi, dan proyek digital.'
];
$experiences = rows('SELECT * FROM cv_experiences ORDER BY sort_order ASC, start_date DESC');
$education = rows('SELECT * FROM cv_education ORDER BY sort_order ASC, end_year DESC');
$skills = rows('SELECT * FROM cv_skills ORDER BY skill_group, sort_order, skill_name');
site_header('Profil & CV','profile.php');
?>
<section class="page-hero"><p class="eyebrow">01 / SADEL — IDENTITAS</p><h1>Profil <em><?= e($profile['display_name']) ?>.</em></h1><p><?= e($profile['short_bio']) ?></p></section>
<div class="content-grid">
 <section class="content-card"><?php if (!empty($profile['photo_id'])): ?><img class="profile-photo" src="<?= e(page_url('media.php?id='.(int)$profile['photo_id'])) ?>" alt="<?= e($profile['full_name']) ?>"><?php endif; ?><small>IDENTITAS</small><h2><?= e($profile['full_name']) ?></h2><p><?= e($profile['professional_title']) ?></p><?php if (!empty($profile['email'])): ?><p><a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a></p><?php endif; ?><?php if (!empty($profile['address'])): ?><p><?= e($profile['address']) ?></p><?php endif; ?></section>
 <section class="content-card"><small>TENTANG SAYA</small><h2>Ruang belajar dan berkarya</h2><p><?= nl2br(e($profile['full_bio'] ?: $profile['short_bio'])) ?></p></section>
</div>
<h2 class="section-title">Pengalaman</h2>
<?php if ($experiences): ?><div class="timeline"><?php foreach ($experiences as $item): ?><article class="timeline-item"><h3><?= e($item['position_title']) ?> — <?= e($item['organization']) ?></h3><small><?= e($item['location']) ?> · <?= e($item['start_date']) ?> – <?= !empty($item['is_current']) ? 'Sekarang' : e($item['end_date'] ?: 'Selesai') ?></small><?php if ($item['description']): ?><p><?= nl2br(e($item['description'])) ?></p><?php endif; ?></article><?php endforeach; ?></div><?php else: ?><div class="empty-state">Riwayat pengalaman belum ditambahkan. Konten ini dapat dikelola melalui panel admin pada tahap berikutnya.</div><?php endif; ?>
<h2 class="section-title">Pendidikan</h2>
<?php if ($education): ?><div class="timeline"><?php foreach ($education as $item): ?><article class="timeline-item"><h3><?= e($item['institution']) ?></h3><small><?= e($item['qualification']) ?> <?= $item['field_of_study'] ? '· '.e($item['field_of_study']) : '' ?> · <?= e($item['start_year']) ?>–<?= e($item['end_year']) ?></small><?php if ($item['description']): ?><p><?= e($item['description']) ?></p><?php endif; ?></article><?php endforeach; ?></div><?php else: ?><div class="empty-state">Data pendidikan belum tersedia.</div><?php endif; ?>
<h2 class="section-title">Keahlian</h2>
<?php if ($skills): ?><div class="tag-list"><?php foreach ($skills as $skill): ?><span class="tag"><?= e($skill['skill_name']) ?><?= $skill['proficiency'] ? ' · '.(int)$skill['proficiency'].'%' : '' ?></span><?php endforeach; ?></div><?php else: ?><div class="empty-state">Daftar keahlian belum ditambahkan.</div><?php endif; ?>
<?php site_footer(); ?>
