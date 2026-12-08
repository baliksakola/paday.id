<?php
// Teks beranda: nilai bawaan + isian admin (disimpan sebagai JSON di settings.px_home).
function px_fields(): array {
    return [
        'greet'      => ['Sapaan kecil di atas judul', 'Halo. Pelan-pelan saja.', 80],
        'title'      => ['Judul besar', 'Ikut saya bersepeda sebentar', 80],
        'intro'      => ['Perkenalan', 'Guru Matematika, pendengar hip-hop, pesepeda, pembaca, dan penggemar pixel art. Gulir ke bawah untuk mulai mengayuh.', 300],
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
