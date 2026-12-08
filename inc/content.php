<?php
// Teks yang bisa diubah dari admin (disimpan sebagai JSON di settings.px_home).
function px_fields(): array {
    return [
        'greet'      => ['Sapaan kecil di atas nama', 'Halo, saya', 80],
        'role'       => ['Peran utama (di bawah nama)', 'Guru Matematika', 80],
        'tags'       => ['Ciri saya (pisahkan dengan koma)', 'Hip-hop, Bersepeda, Membaca, Pixel art, Introvert', 150],
        'intro'      => ['Perkenalan singkat', 'Pelan-pelan saja. Gulir ke bawah, kita bersepeda sambil kenalan.', 300],
        'now'        => ['Sedang apa sekarang (boleh kosong)', '', 120],
        'math_text'  => ['Pos Matematika', 'Sehari-hari saya bergaul dengan angka. Soal yang rumit biasanya lebih ramah kalau dipecah pelan-pelan. Coba satu?', 400],
        'beat_text'  => ['Pos Hip-hop', 'Beat yang pas jadi teman bekerja. Rima dan ketukan itu pola, jadi masih saudara dengan Matematika. Silakan pukul padnya.', 400],
        'bike_text'  => ['Pos Sepeda', 'Mengayuh sendirian adalah cara saya mengisi ulang tenaga dan merapikan isi kepala.', 400],
        'read_text'  => ['Pos Membaca', 'Obrolan paling tenang yang saya kenal: satu buku, satu sudut, tanpa terburu-buru.', 400],
        'books'      => ['Daftar buku (satu judul per baris, boleh kosong)', '', 600],
        'quiet_text' => ['Pos Rumah (introvert)', 'Perjalanan selesai, lampu kamar menyala. Saya tidak banyak bicara, tapi pesan tertulis selalu diterima dengan senang hati.', 400],
    ];
}
function px_content(array $settings): array {
    $saved = json_decode((string) ($settings['px_home'] ?? ''), true);
    $out = [];
    foreach (px_fields() as $key => [, $default]) {
        $out[$key] = is_array($saved) && isset($saved[$key]) ? (string) $saved[$key] : $default;
    }
    return $out;
}
function owner_name(array $s): string { return trim((string) ($s['owner'] ?? '')) ?: 'PADAY'; }
function contact_links(array $s): array {
    $out = [];
    $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', (string) ($s['whatsapp'] ?? '')));
    if ($wa !== '') $out['WhatsApp'] = 'https://wa.me/' . $wa;
    if (filter_var($s['email'] ?? '', FILTER_VALIDATE_EMAIL)) $out['Email'] = 'mailto:' . $s['email'];
    foreach (['instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'github' => 'GitHub'] as $k => $label) {
        if (preg_match('~^https?://~i', (string) ($s[$k] ?? ''))) $out[$label] = $s[$k];
    }
    return $out;
}
