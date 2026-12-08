<?php
// Satu menu bawah (HP) untuk beranda dan semua halaman, supaya tampil sama di mana pun.
function pd_tabbar(string $active = 'beranda'): void {
    $items = [
        'beranda' => ['Beranda', '/', '<path d="M3 11l9-8 9 8M5 10v10h14V10"/>'],
        'portfolio' => ['Karya', 'portfolio.php', '<path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>'],
        'kelas' => ['Kelas', 'classroom.php', '<path d="M3 5h18v11H3zM8 20h8M12 16v4"/>'],
        'garasi' => ['Garasi', 'garage.php', '<circle cx="6" cy="16" r="4"/><circle cx="18" cy="16" r="4"/><path d="M6 16l4-7h6l2 7M10 9l3 7H6"/>'],
        'blog' => ['Catatan', 'blog.php', '<path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5"/>'],
    ];
    echo '<nav class="pd-tab" aria-label="Menu bawah">';
    foreach ($items as $id => [$label, $href, $icon]) {
        echo '<a href="/' . ltrim($href, '/') . '"' . ($id === $active ? ' class="on" aria-current="page"' : '') . '>'
           . '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">' . $icon . '</svg>'
           . '<span>' . $label . '</span></a>';
    }
    echo '</nav>';
}
