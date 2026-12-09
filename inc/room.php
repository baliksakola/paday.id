<?php
// Diorama kamar isometrik. Semua benda disusun dari balok: x ke kanan-depan, y ke kiri-depan, z ke atas.
function iso_pt(float $x, float $y, float $z = 0): string { return round(($x - $y) * 0.866, 2) . ',' . round(($x + $y) * 0.5 - $z, 2); }
function iso_poly(array $points, string $fill): string { return '<polygon fill="' . $fill . '" points="' . implode(' ', array_map(fn($p) => iso_pt(...$p), $points)) . '"/>'; }
function iso_shade(string $hex, float $f): string {
    $c = array_map('hexdec', str_split(ltrim($hex, '#'), 2));
    return sprintf('#%02x%02x%02x', ...array_map(fn($v) => (int) min(255, $v * $f), $c));
}
function iso_box(float $x, float $y, float $z, float $w, float $d, float $h, string $color): string {
    return iso_poly([[$x, $y + $d, $z], [$x + $w, $y + $d, $z], [$x + $w, $y + $d, $z + $h], [$x, $y + $d, $z + $h]], iso_shade($color, 0.78))
        . iso_poly([[$x + $w, $y, $z], [$x + $w, $y + $d, $z], [$x + $w, $y + $d, $z + $h], [$x + $w, $y, $z + $h]], iso_shade($color, 0.6))
        . iso_poly([[$x, $y, $z + $h], [$x + $w, $y, $z + $h], [$x + $w, $y + $d, $z + $h], [$x, $y + $d, $z + $h]], $color);
}
// Bidang tegak untuk menggambar datar: menghadap sepanjang sumbu x (dinding kanan) atau y (dinding kiri).
function iso_plane(float $x, float $y, float $z, string $axis, string $inner): string {
    $m = $axis === 'x' ? '0.866,0.5,0,1' : '0.866,-0.5,0,1';
    return '<g transform="matrix(' . $m . ',' . iso_pt($x, $y, $z) . ')">' . $inner . '</g>';
}
// Menggeser sebuah benda di lantai.
function iso_move(float $dx, float $dy, string $inner): string { return '<g transform="translate(' . iso_pt($dx, $dy) . ')">' . $inner . '</g>'; }
function iso_obj(string $id, string $label, string $inner): string {
    return '<g class="obj" data-open="d-' . $id . '" role="button" tabindex="0" aria-label="' . $label . '">' . $inner . '</g>';
}

function room_svg(): string {
    $o = '<svg class="iso" viewBox="-128 -90 256 244" role="group" aria-label="Kamar piksel 3D. Pilih benda untuk membukanya.">';
    // Lantai papan dan dua dinding.
    $o .= iso_box(0, 0, -7, 140, 140, 7, '#9a6a45');
    for ($y = 12; $y < 140; $y += 12) $o .= iso_poly([[0, $y, 0], [140, $y, 0], [140, $y + 0.8, 0], [0, $y + 0.8, 0]], '#7d5236');
    $o .= iso_box(-4, -4, 0, 144, 4, 80, '#2b2455') . iso_box(-4, 0, 0, 4, 140, 80, '#2b2455');
    $o .= iso_poly([[0, 0, 0], [140, 0, 0], [140, 0, 78], [0, 0, 78]], '#4b3d8f') . iso_poly([[0, 0, 0], [0, 140, 0], [0, 140, 78], [0, 0, 78]], '#3b3076');

    // Jendela di dinding kiri.
    $o .= iso_plane(0.5, 128, 62, 'y', '<rect width="30" height="30" fill="#6b4a3a"/><rect class="sky" x="2" y="2" width="26" height="26"/><rect class="orb" x="18" y="6" width="6" height="6"/><path d="M14 2h2v26h-2zM2 14h26v2H2z" fill="#6b4a3a"/>');
    // Poster kaset.
    $o .= iso_plane(0.5, 86, 60, 'y', '<rect width="15" height="19" fill="#ff7aa2"/><rect x="2" y="3" width="11" height="8" fill="#14102b"/><circle cx="5" cy="7" r="1.6" fill="#fff"/><circle cx="10" cy="7" r="1.6" fill="#fff"/><rect x="3" y="14" width="9" height="2" fill="#14102b"/>');
    // Papan tulis di dinding kanan.
    $o .= iso_obj('papan', 'Matematika', iso_plane(30, 0.6, 62, 'x', '<rect width="46" height="30" fill="#8a5a3a"/><rect x="2" y="2" width="42" height="24" fill="#1f5c45"/><text x="5" y="11" fill="#e8fff0" font-size="6.5" font-family="monospace">a²+b²=c²</text><path d="M6 22l8-6v6z" fill="none" stroke="#ffd866" stroke-width="1"/><text x="18" y="21" fill="#ffd866" font-size="6.5" font-family="monospace">π≈3,14</text>'));

    // Lampu lantai: sakelar mode hening.
    $o .= '<circle class="glow" cx="0" cy="-34" r="34"/>';
    $o .= '<g class="obj" id="lamp" role="button" tabindex="0" aria-label="Matikan atau nyalakan lampu" aria-pressed="false">'
        . iso_box(5, 5, 0, 9, 9, 2, '#4a4180') . iso_box(8.5, 8.5, 2, 2, 2, 36, '#4a4180') . iso_box(4, 4, 38, 11, 11, 10, '#ffd866') . '</g>';

    // Rak buku.
    $shelf = iso_box(0, 22, 0, 11, 28, 40, '#8a5a3a');
    $colors = ['#ff7aa2', '#8be9fd', '#ffd866', '#7ee787', '#b49cff'];
    for ($row = 0; $row < 3; $row++) {
        $books = '<rect width="24" height="10" fill="#3a2a22"/>';
        for ($i = 0; $i < 7; $i++) { $h = 9 - ($i * 5 + $row) % 3; $books .= '<rect x="' . (0.8 + $i * 3.3) . '" y="' . (10 - $h) . '" width="2.8" height="' . $h . '" fill="' . $colors[($i + 2 * $row) % 5] . '"/>'; }
        $shelf .= iso_plane(11.1, 48, 37 - $row * 12.5, 'y', $books);
    }
    $o .= iso_obj('rak', 'Buku', iso_move(0, 14, $shelf));

    // Meja dan komputer.
    $desk = '';
    foreach ([[68, 3], [94, 3], [68, 18], [94, 18]] as [$x, $y]) $desk .= iso_box($x, $y, 0, 3, 3, 20, '#6b4a3a');
    $desk .= iso_box(66, 1, 20, 33, 22, 3, '#a8704a') . iso_box(79, 6, 23, 6, 4, 5, '#4a4180') . iso_box(72, 6, 27, 22, 3, 17, '#2b2455')
        . iso_plane(73.5, 9.1, 42, 'x', '<rect width="19" height="13" fill="#14102b"/><rect x="2" y="2" width="8" height="1.8" fill="#7ee787"/><rect x="4" y="5.5" width="11" height="1.8" fill="#8be9fd"/><rect class="cursor" x="2" y="9" width="3" height="1.8" fill="#ff7aa2"/>')
        . iso_box(74, 14, 23, 16, 6, 1.5, '#c9c1ee');
    $o .= iso_obj('komputer', 'Karya', iso_move(36, 0, $desk));
    // Tanaman.
    $plant = static fn(float $x, float $y): string => iso_box($x, $y, 0, 10, 10, 11, '#c9714a') . iso_box($x + 1, $y + 1, 11, 8, 8, 9, '#2f8f5b') . iso_box($x + 3, $y + 3, 20, 5, 5, 9, '#4fbf7a');
    $o .= $plant(126, 36);

    // Karpet.
    $o .= iso_poly([[44, 44, 0.2], [106, 44, 0.2], [106, 106, 0.2], [44, 106, 0.2]], '#b49cff') . iso_poly([[50, 50, 0.4], [100, 50, 0.4], [100, 100, 0.4], [50, 100, 0.4]], '#2b2455');
    // Saya: duduk membaca sambil memakai headphone.
    $me = iso_box(44, 52, 0, 7, 17, 5, '#25316b') . iso_box(56, 52, 0, 7, 17, 5, '#25316b') . iso_box(44, 45, 0, 19, 11, 6, '#25316b')
        . iso_box(45, 45, 6, 17, 10, 18, '#397cff') . iso_box(41, 48, 10, 4, 12, 5, '#397cff') . iso_box(62, 48, 10, 4, 12, 5, '#397cff')
        . '<g class="head">' . iso_box(46, 44, 24, 15, 13, 14, '#f2c09a') . iso_box(45, 43, 36, 17, 15, 4, '#241a33')
        . iso_plane(48, 57.2, 33, 'x', '<rect class="eye" width="2" height="2.4" fill="#14102b"/><rect class="eye" x="8" width="2" height="2.4" fill="#14102b"/><rect x="3.5" y="5" width="3" height="1" fill="#14102b"/>')
        . iso_box(43, 47, 26, 3, 7, 9, '#ff7aa2') . iso_box(61, 47, 26, 3, 7, 9, '#ff7aa2') . iso_box(45, 49, 40, 17, 3, 2, '#ff7aa2') . '</g>'
        . iso_box(45, 61, 10, 17, 3, 11, '#ffffff') . iso_box(53, 64, 10, 1.2, 0.6, 11, '#ff7aa2');
    $o .= iso_obj('saya', 'Saya', iso_move(20, 20, $me));
    // Tumpukan buku di karpet.
    $o .= iso_box(92, 62, 0, 12, 9, 3, '#ff7aa2') . iso_box(93, 63, 3, 11, 8, 3, '#8be9fd') . iso_box(92, 63, 6, 10, 8, 3, '#ffd866');

    // Radio.
    $radio = iso_box(9, 68, 0, 12, 26, 15, '#4a4180') . iso_box(13, 74, 15, 3, 14, 3, '#2b2455')
        . iso_plane(21.1, 93, 13, 'y', '<circle cx="6" cy="6" r="4.6" fill="#ff7aa2"/><circle cx="6" cy="6" r="1.6" fill="#14102b"/><circle cx="22" cy="6" r="4.6" fill="#ff7aa2"/><circle cx="22" cy="6" r="1.6" fill="#14102b"/><rect x="11.5" y="2" width="5" height="3" fill="#8be9fd"/><rect x="12" y="8" width="4" height="2" fill="#ffd866"/>');
    $o .= iso_obj('radio', 'Hip-hop', iso_move(0, 34, $radio));
    $o .= $plant(6, 130);

    // Sepeda bersandar di sisi kanan.
    $bike = '<g fill="none" stroke="#14102b" stroke-width="2.6"><circle cx="8" cy="20" r="8.5"/><circle cx="34" cy="20" r="8.5"/></g>'
        . '<path d="M8 20L15 8H29L34 20M8 20H21L15 8M21 20L29 8V3" fill="none" stroke="#8be9fd" stroke-width="2.2"/><path d="M11 5h8v2.5h-8zM28 2h7v2.5h-7z" fill="#14102b"/>';
    $o .= iso_obj('sepeda', 'Sepeda', iso_plane(128, 118, 29, 'y', '<rect width="42" height="30" fill="transparent"/>' . $bike));

    // Kotak surat untuk menyapa.
    $mail = iso_box(53, 90, 0, 3, 3, 12, '#6b4a3a') . iso_box(48, 87, 12, 13, 9, 10, '#ff8d9b') . iso_plane(49.5, 96.1, 20, 'x', '<rect width="9" height="6" fill="#fff"/><path d="M0 0l4.5 3.5L9 0" fill="none" stroke="#14102b" stroke-width=".8"/>') . iso_box(61, 89, 20, 1, 2, 8, '#ffd866');
    $o .= iso_obj('pintu', 'Sapa', iso_move(26, 38, $mail));

    // Hiasan bergerak.
    foreach ([['∑', 8, -64, 0], ['x²', 36, -54, 1.4], ['π', 58, -44, 2.6]] as [$t, $x, $y, $delay]) $o .= '<text class="fx" x="' . $x . '" y="' . $y . '" style="animation-delay:' . $delay . 's">' . $t . '</text>';
    foreach ([[-95, 40, 0], [-85, 34, 0.7], [-101, 28, 1.3]] as [$x, $y, $delay]) $o .= '<text class="note" x="' . $x . '" y="' . $y . '" style="animation-delay:' . $delay . 's">♪</text>';

    // Label (digambar paling akhir agar selalu terbaca).
    foreach ([['papan', 'Matematika', 52, -50], ['rak', 'Buku', -40, -20], ['komputer', 'Karya', 96, 13], ['saya', 'Saya', 2, 24], ['radio', 'Hip-hop', -93, 76], ['sepeda', 'Sepeda', 72, 116], ['pintu', 'Sapa', -49, 112]] as [$id, $label, $x, $y]) {
        $w = mb_strlen($label) * 4.6 + 8;
        $o .= '<g class="pin" data-open="d-' . $id . '" aria-hidden="true"><rect x="' . ($x - $w / 2) . '" y="' . ($y - 7) . '" width="' . $w . '" height="11"/><text x="' . $x . '" y="' . ($y + 1) . '">' . $label . '</text></g>';
    }
    return $o . '</svg>';
}
