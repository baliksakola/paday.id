<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
$errors = [];
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['_csrf'] ?? null)) $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.';
    if (!empty($_POST['website'] ?? '')) $errors[] = 'Permintaan tidak dapat diproses.';
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $subject = trim((string)($_POST['subject'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));
    if ($name === '' || strlen($name) > 140) $errors[] = 'Nama wajib diisi (maksimal 140 karakter).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Alamat email tidak valid.';
    if ($subject === '' || strlen($subject) > 190) $errors[] = 'Subjek wajib diisi (maksimal 190 karakter).';
    if ($message === '' || strlen($message) > 5000) $errors[] = 'Pesan wajib diisi (maksimal 5.000 karakter).';
    if (!$errors) {
        $pdo = db();
        if (!$pdo) $errors[] = 'Layanan pesan sedang belum tersedia. Silakan hubungi melalui email atau WhatsApp.';
        else {
            try {
                $statement = $pdo->prepare("INSERT INTO contact_messages (sender_name,sender_email,subject,message_body,ip_hash) VALUES (?,?,?,?,?)");
                $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
                $secret = (string)(getenv('APP_SECRET') ?: '');
                $ipHash = ($ip !== '' && $secret !== '') ? hash_hmac('sha256', $ip, $secret) : null;
                $statement->execute([$name,$email,$subject,$message,$ipHash]);
                $sent = true;
                $_SESSION['_csrf'] = bin2hex(random_bytes(32));
            } catch (Throwable $error) {
                error_log('[PADAY.ID] Contact form failed: '.$error->getMessage());
                $errors[] = 'Pesan belum dapat disimpan. Coba lagi nanti.';
            }
        }
    }
}
$profile = row('SELECT email, phone, whatsapp FROM profile WHERE id=1') ?? [];
site_header('Kontak','contact.php');
?>
<section class="page-hero"><p class="eyebrow">05 / BEL — HUBUNGI</p><h1>Mulai <em>percakapan.</em></h1><p>Gunakan formulir untuk pertanyaan, masukan, atau peluang kolaborasi.</p></section>
<?php if ($sent): ?><div class="notice" role="status">Pesan berhasil dikirim dan tersimpan. Terima kasih.</div><?php endif; ?>
<?php foreach ($errors as $error): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endforeach; ?>
<div class="contact-layout">
<section class="content-card"><small>KONTAK LANGSUNG</small><h2>Terhubung</h2>
<?php if (!empty($profile['email'])): ?><p>Email: <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a></p><?php endif; ?>
<?php if (!empty($profile['whatsapp'])): $wa = preg_replace('/\D+/', '', $profile['whatsapp']); ?><p>WhatsApp: <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener noreferrer"><?= e($profile['whatsapp']) ?></a></p><?php elseif (!empty($profile['phone'])): ?><p>Telepon: <?= e($profile['phone']) ?></p><?php endif; ?>
<p class="muted">Informasi kontak akan tampil jika sudah diisi pada data profil.</p></section>
<section class="content-card"><small>KIRIM PESAN</small><h2>Formulir kontak</h2>
<form class="contact-form" method="post" action="contact.php">
<input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
<div class="form-field" aria-hidden="true" style="position:absolute;left:-10000px"><label for="website">Website</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
<div class="form-field"><label for="name">Nama</label><input id="name" name="name" maxlength="140" required value="<?= e($_POST['name'] ?? '') ?>"></div>
<div class="form-field"><label for="email">Email</label><input id="email" name="email" type="email" maxlength="190" required value="<?= e($_POST['email'] ?? '') ?>"></div>
<div class="form-field"><label for="subject">Subjek</label><input id="subject" name="subject" maxlength="190" required value="<?= e($_POST['subject'] ?? '') ?>"></div>
<div class="form-field"><label for="message">Pesan</label><textarea id="message" name="message" maxlength="5000" required><?= e($_POST['message'] ?? '') ?></textarea></div>
<button class="primary-button" type="submit">KIRIM PESAN ↗</button>
</form></section></div>
<?php site_footer(); ?>
