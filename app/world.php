<?php
// Ilustrasi pixel art "Jalan Malam": satu pemandangan, tiap bangunan = satu menu.
function px_rects(array $map, array $pal, int $ox, int $oy): string {
    $o = '';
    foreach ($map as $y => $row) {
        $x = 0; $n = strlen($row);
        while ($x < $n) {
            $c = $row[$x];
            if ($c === '.' || !isset($pal[$c])) { $x++; continue; }
            $s = $x; while ($x < $n && $row[$x] === $c) $x++;
            $o .= '<rect x="' . ($ox + $s) . '" y="' . ($oy + $y) . '" width="' . ($x - $s) . '" height="1" fill="' . $pal[$c] . '"/>';
        }
    }
    return $o;
}
function r(int $x, int $y, int $w, int $h, string $cls = '', string $fill = ''): string {
    return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '"' . ($cls ? ' class="' . $cls . '"' : '') . ($fill ? ' fill="' . $fill . '"' : '') . '/>';
}
function hot(string $id, string $label, string $inner, int $lx, int $ly, string $aria): string {
    $w = strlen($label) * 3 + 6;
    return '<g class="hot" data-open="dlg-' . $id . '" role="button" tabindex="0" aria-label="' . htmlspecialchars($aria, ENT_QUOTES) . '">' . $inner
        . '<g class="tag" transform="translate(' . ($lx - intdiv($w, 2)) . ' ' . $ly . ')">' . r(0, 0, $w, 8, 'tag-bg') . '<text x="' . intdiv($w, 2) . '" y="5.6" text-anchor="middle">' . htmlspecialchars($label) . '</text></g></g>';
}
function world_svg(array $show): string {
    $s = '<svg class="world-svg" viewBox="0 0 320 120" preserveAspectRatio="xMidYMax slice" shape-rendering="crispEdges" role="img" aria-label="Pemandangan pixel: sekolah, toko buku, lab, studio musik, dan kotak pos">';
    // langit berlapis
    $s .= r(0, 0, 320, 24, 'sk1') . r(0, 24, 320, 24, 'sk2') . r(0, 48, 320, 22, 'sk3') . r(0, 70, 320, 30, 'sk4');
    mt_srand(11);
    for ($i = 0; $i < 46; $i++) { $s .= '<rect class="star" style="animation-delay:-' . (mt_rand(0, 30) / 10) . 's" x="' . mt_rand(2, 316) . '" y="' . mt_rand(2, 56) . '" width="1" height="1"/>'; }
    // bulan / matahari
    $s .= px_rects(['..####..', '.######.', '########', '########', '########', '########', '.######.', '..####..'], ['#' => 'var(--w-moon)'], 276, 10);
    $s .= '<g class="w-cloud"><rect x="0" y="22" width="18" height="3" fill="var(--w-cloud)"/><rect x="4" y="19" width="10" height="3" fill="var(--w-cloud)"/></g><g class="w-cloud c2"><rect x="0" y="36" width="14" height="2" fill="var(--w-cloud)"/><rect x="3" y="34" width="7" height="2" fill="var(--w-cloud)"/></g>';
    // siluet jauh
    $x = 0; mt_srand(5);
    while ($x < 320) { $w = mt_rand(10, 22); $h = mt_rand(14, 38); $s .= r($x, 96 - $h, $w, $h, 'far'); $x += $w + mt_rand(0, 3); }
    // SEKOLAH
    $school = r(14, 52, 66, 44, 'b-school') . r(12, 48, 70, 5, 'roof') . r(44, 40, 6, 8, 'roof') . r(47, 32, 1, 8, 'pole') . r(48, 32, 6, 4, 'flag')
        . r(22, 58, 10, 8, 'win') . r(62, 58, 10, 8, 'win') . r(24, 72, 8, 8, 'win') . r(62, 72, 8, 8, 'win')
        . r(34, 56, 26, 17, 'board') . r(35, 57, 24, 15, 'board2')
        . '<text class="chalk" x="47" y="66" text-anchor="middle">∑ π √</text>'
        . r(42, 80, 12, 16, 'door') . r(52, 88, 1, 1, '', '#ffd98a') . r(10, 96, 74, 2, 'step');
    if ($show['timeline']) $s .= hot('timeline', 'SEKOLAH', $school, 47, 44, 'Buka perjalanan');
    else $s .= $school;
    // STUDIO MUSIK (boombox besar)
    $bb = r(90, 78, 32, 18, 'bb') . r(92, 80, 28, 3, 'bb2') . r(95, 85, 10, 10, 'spk') . r(108, 85, 10, 10, 'spk') . r(98, 88, 4, 4, 'cone') . r(111, 88, 4, 4, 'cone') . r(103, 74, 16, 1, 'bb2') . r(118, 66, 1, 9, 'pole')
        . '<g class="eqb">' . r(95, 70, 3, 6) . r(99, 70, 3, 6) . r(103, 70, 3, 6) . r(107, 70, 3, 6) . r(111, 70, 3, 6) . '</g>';
    if ($show['music']) $s .= hot('music', 'MUSIK', $bb, 106, 58, 'Buka musik'); else $s .= $bb;
    // TOKO BUKU
    $bk = r(132, 56, 60, 40, 'b-book') . r(130, 52, 64, 4, 'roof');
    for ($i = 0; $i < 10; $i++) $bk .= r(130 + $i * 6, 58, 6, 6, $i % 2 ? 'aw1' : 'aw2');
    $bk .= r(138, 68, 22, 20, 'win') . r(166, 68, 20, 20, 'win');
    $cols = ['#ff7b9c', '#c7f36b', '#7bdcff', '#ffd98a', '#c9a0ff'];
    for ($i = 0; $i < 6; $i++) { $bk .= r(140 + $i * 3, 74 - ($i % 3), 2, 8 + ($i % 3), '', $cols[$i % 5]) . r(142, 84, 1, 1, '', '#000'); }
    for ($i = 0; $i < 5; $i++) $bk .= r(168 + $i * 3, 73 - ($i % 2) * 2, 2, 9 + ($i % 2) * 2, '', $cols[($i + 2) % 5]);
    $bk .= r(152, 80, 12, 16, 'door');
    if ($show['writing']) $s .= hot('writing', 'BUKU', $bk, 162, 43, 'Buka tulisan'); else $s .= $bk;
    // LAB / KARYA
    $lab = r(204, 60, 56, 36, 'b-lab') . r(202, 56, 60, 4, 'roof') . r(210, 66, 24, 16, 'mon') . r(211, 67, 22, 14, 'mon2') . r(222, 82, 2, 4, 'pole') . r(218, 86, 10, 1, 'pole')
        . r(213, 69, 8, 1, '', '#c7f36b') . r(213, 72, 12, 1, '', '#ff7b9c') . r(213, 75, 6, 1, '', '#7bdcff') . r(213, 78, 10, 1, '', '#c7f36b')
        . r(240, 68, 14, 28, 'door') . r(246, 80, 1, 1, '', '#ffd98a');
    if ($show['projects']) $s .= hot('projects', 'LAB KARYA', $lab, 232, 47, 'Buka karya'); else $s .= $lab;
    // PORTAL (papan penunjuk)
    $sp = r(274, 70, 2, 26, 'pole') . r(266, 72, 18, 5, 'sign1') . r(272, 79, 18, 5, 'sign2') . '<text class="sg" x="268" y="76">↗</text>';
    if ($show['portal']) $s .= hot('portal', 'PORTAL', $sp, 278, 60, 'Buka portal link'); else $s .= $sp;
    // KOTAK POS (kontak)
    $mb = r(300, 86, 2, 10, 'pole') . r(294, 76, 16, 10, 'mailbox') . r(296, 78, 12, 2, 'mb2') . r(308, 72, 1, 6, 'pole') . r(308, 72, 4, 3, 'flag');
    $s .= '<a href="' . url('contact.php') . '" class="hot" aria-label="Kontak">' . $mb . '<g class="tag" transform="translate(291 99)">' . r(0, 0, 24, 8, 'tag-bg') . '<text x="12" y="5.6" text-anchor="middle">KONTAK</text></g></a>';
    // tanah + jalan
    $s .= r(0, 96, 320, 24, 'gnd') . r(0, 96, 320, 2, 'gnd2') . r(0, 112, 320, 8, 'road');
    for ($i = 0; $i < 16; $i++) $s .= r($i * 22 + 4, 116, 10, 1, 'dash');
    // tiang lampu
    foreach ([118, 196, 262] as $lx) $s .= r($lx, 70, 2, 28, 'pole') . r($lx - 3, 68, 8, 3, 'pole') . '<g class="glow" fill="#ffd98a"><rect x="' . ($lx - 7) . '" y="72" width="16" height="24" opacity=".07"/><rect x="' . ($lx - 4) . '" y="72" width="10" height="24" opacity=".09"/></g>' . r($lx - 2, 71, 6, 2, '', '#ffe7a8');
    // KARAKTER (guru) berdiri
    $pal = ['K' => '#241c2c', 'S' => '#efb68f', 'C' => 'var(--secondary,#ff7b9c)', 'H' => '#46516a', 'B' => 'var(--accent,#c7f36b)', 'D' => '#2c3150', 'W' => '#fff', 'G' => '#8c97b3'];
    $me = ['....CCCC....', '...CCCCCC...', '..HCCCCCCH..', '.HHSSSSSSHH.', '.HHSKSSKSHH.', '..SSSSSSSS..', '...SSKKSS...', '..BBBBBBBB..', '.BBBBBBBBBB.', '.BBBWBBWBBB.', '.SBBBBBBBBS.', '.SBBBBBBBBS.', '..DDDDDDDD..', '..DDD..DDD..', '..DDD..DDD..', '.KKKK..KKKK.'];
    $s .= '<g class="me">' . r(150, 96, 14, 2, '', '#00000055') . px_rects($me, $pal, 151, 81) . '</g>';
    // pesepeda lewat
    $bike = ['....KK......', '...KSSK.....', '...KCCK.....', '..BBBBB.....', '.BBBBBBBG...', '.BBBBBBBG...', '..DD..DGG...'];
    $s .= '<g class="rider"><g transform="translate(0 104)">' . px_rects($bike, $pal, 0, -2) . r(-2, 5, 6, 1, '', '#ffffff10') . '<g class="wheel w1">' . r(-1, 3, 6, 6, '', '#0d0f1a') . r(0, 4, 4, 4, '', '#2f364f') . r(2, 3, 1, 6, '', 'var(--accent,#c7f36b)') . '</g><g class="wheel w2">' . r(9, 3, 6, 6, '', '#0d0f1a') . r(10, 4, 4, 4, '', '#2f364f') . r(12, 3, 1, 6, '', 'var(--accent,#c7f36b)') . '</g></g></g>';
    $s .= '</svg>';
    return $s;
}
