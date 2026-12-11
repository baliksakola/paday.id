<?php
declare(strict_types=1);
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = ''): string {
    global $config;
    $base = rtrim($config['app']['base_url'] ?? '', '/');
    $full = $base . '/' . ltrim($path, '/');
    // Cache-busting: file CSS/JS diberi versi (waktu ubah file) agar browser selalu memuat yang terbaru.
    if (preg_match('~^assets/[^?]+\.(css|js)$~', ltrim($path, '/'))) {
        $file = dirname(__DIR__) . '/' . ltrim($path, '/');
        if (is_file($file)) $full .= '?v=' . filemtime($file);
    }
    return $full;
}
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void {
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419); exit('Sesi formulir kedaluwarsa. Silakan kembali dan coba lagi.');
    }
}
function setting(string $key, string $default = ''): string {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try { foreach (db()->query('SELECT setting_key, setting_value FROM settings') as $row) $cache[$row['setting_key']] = $row['setting_value']; }
        catch (Throwable $e) {}
    }
    return (string)($cache[$key] ?? $default);
}
function excerpt(string $text, int $length = 150): string {
    $text = trim(strip_tags($text));
    return mb_strlen($text) > $length ? mb_substr($text, 0, $length - 1) . '…' : $text;
}
function flash(string $message, string $type = 'success'): void { $_SESSION['_flash'] = ['message'=>$message,'type'=>$type]; }
function get_flash(): ?array { $f = $_SESSION['_flash'] ?? null; unset($_SESSION['_flash']); return $f; }
function upload_image(string $field, ?string $old = null): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return $old;
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload gagal. Periksa ukuran file dan konfigurasi hosting.');
    if ($file['size'] > 3 * 1024 * 1024) throw new RuntimeException('Ukuran gambar maksimal 3 MB.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp', 'image/gif'=>'gif'];
    if (!isset($allowed[$mime])) throw new RuntimeException('Format gambar harus JPG, PNG, WEBP, atau GIF.');
    $dir = dirname(__DIR__) . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Tidak dapat menyimpan gambar.');
    $relative = 'uploads/' . $name;
    try {
        $stmt = db()->prepare('INSERT INTO media(filename, original_name, mime_type, file_size) VALUES(?,?,?,?)');
        $stmt->execute([$relative, basename((string)$file['name']), $mime, (int)$file['size']]);
    } catch (Throwable $e) { /* media table may not exist until migration */ }
    return $relative;
}
function delete_local_image(?string $path): void {
    if (!$path || !str_starts_with($path, 'uploads/')) return;
    $full = dirname(__DIR__) . '/' . $path;
    if (is_file($full)) @unlink($full);
}

/**
 * Render a deliberately small Markdown subset.
 * Raw HTML is escaped; only tags generated here are emitted.
 */
function render_rich_text(string $source): string {
    $source = str_replace(["\r\n", "\r"], "\n", trim($source));
    if ($source === '') return '';
    $lines = explode("\n", $source);
    $out = [];
    $paragraph = [];
    $list = false;
    $flushParagraph = static function() use (&$paragraph, &$out): void {
        if ($paragraph) {
            $out[] = '<p>' . implode('<br>', array_map('render_inline_text', $paragraph)) . '</p>';
            $paragraph = [];
        }
    };
    $closeList = static function() use (&$list, &$out): void {
        if ($list) { $out[] = '</ul>'; $list = false; }
    };
    foreach ($lines as $line) {
        $trim = trim($line);
        if ($trim === '') { $flushParagraph(); $closeList(); continue; }
        if (preg_match('/^(#{1,3})\s+(.+)$/', $trim, $m)) {
            $flushParagraph(); $closeList();
            $level = strlen($m[1]) + 1;
            $out[] = '<h' . $level . '>' . render_inline_text($m[2]) . '</h' . $level . '>';
            continue;
        }
        if (preg_match('/^[-*]\s+(.+)$/', $trim, $m)) {
            $flushParagraph();
            if (!$list) { $out[] = '<ul>'; $list = true; }
            $out[] = '<li>' . render_inline_text($m[1]) . '</li>';
            continue;
        }
        if (preg_match('/^>\s?(.*)$/', $trim, $m)) {
            $flushParagraph(); $closeList();
            $out[] = '<blockquote>' . render_inline_text($m[1]) . '</blockquote>';
            continue;
        }
        if (preg_match('/^---+$/', $trim)) {
            $flushParagraph(); $closeList(); $out[] = '<hr>'; continue;
        }
        $closeList();
        $paragraph[] = $line;
    }
    $flushParagraph(); $closeList();
    return implode("\n", $out);
}
function render_inline_text(string $text): string {
    $safe = e($text);
    // Markdown links only allow absolute HTTP(S) destinations.
    $safe = preg_replace_callback('/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/', static function($m) {
        return '<a href="' . $m[2] . '" target="_blank" rel="noopener noreferrer">' . $m[1] . '</a>';
    }, $safe);
    $safe = preg_replace('/`([^`]+)`/', '<code>$1</code>', $safe);
    $safe = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $safe);
    $safe = preg_replace('/(?<!\*)\*([^*]+)\*(?!\*)/', '<em>$1</em>', $safe);
    return $safe;
}

function theme_head(): string {
    $v = fn(string $k, string $d) => e(setting($k, $d));
    return '<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Anton&family=DM+Mono:wght@400;500;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">'
        . '<script>try{var t=localStorage.getItem("theme");if(t==="light"||t==="dark")document.documentElement.setAttribute("data-theme",t)}catch(e){}</script>'
        . '<style>:root{--theme-bg:' . $v('theme_bg', '#f3ece0') . ';--theme-panel:' . $v('theme_panel', '#fffdf8') . ';--theme-text:' . $v('theme_text', '#14213d') . ';--theme-muted:' . $v('theme_muted', '#4a4f63') . ';--theme-accent:' . $v('theme_accent', '#ff7a30') . ';--theme-secondary:' . $v('theme_secondary', '#0e8f83') . ';--theme-blue:' . $v('theme_blue', '#2b6cb0') . '}</style>';
}
function site_tools(): string {
    return '<span class="tools"><button type="button" class="tool-btn" id="sfxToggle" aria-label="Suara klik" title="Suara klik">🔊</button><button type="button" class="tool-btn" id="themeToggle" aria-label="Ganti tema terang/gelap" title="Terang / gelap">◐</button></span>';
}
function pixel_avatar(): string {
    $map = ['...CCCCCC...','..CCCCCCCC..','..CCCCCCCC..','.PPSSSSSSPP.','.PPSKSSKSPP.','..SSSSSSSS..','...SSKKSS...','....SSSS....','..BBBBBBBB..','.BBBBBBBBBB.','.BBBBBBBBBB.','.SBBBBBBBBS.'];
    $col = ['C' => 'var(--secondary,#ff7b9c)', 'P' => '#46516a', 'S' => '#efb68f', 'K' => '#28202c', 'B' => 'var(--accent,#c7f36b)'];
    $r = '';
    foreach ($map as $y => $row) for ($x = 0; $x < 12; $x++) { $c = $row[$x]; if ($c !== '.') $r .= '<rect x="' . $x . '" y="' . $y . '" width="1" height="1" fill="' . $col[$c] . '"/>'; }
    return '<svg class="pc-avatar pixel-avatar" viewBox="0 0 12 12" shape-rendering="crispEdges" role="img" aria-label="Avatar pixel">' . $r . '</svg>';
}

function site_footer(): string {
    $links = [['Home', 'index.php'], ['Kamar 3D', 'kamar.php'], ['Tentang', 'hub.php?s=tentang'], ['Karya', 'hub.php?s=karya'], ['Tulisan', 'hub.php?s=tulisan'], ['Perjalanan', 'hub.php?s=perjalanan'], ['Portal', 'hub.php?s=portal'], ['Musik', 'hub.php?s=musik'], ['Kontak', 'contact.php']];
    $nav = '';
    foreach ($links as $l) $nav .= '<a href="' . e(url($l[1])) . '">' . e($l[0]) . '</a>';
    return '<footer class="pz-foot"><div class="wrap">'
        . '<nav class="pz-foot-nav" aria-label="Footer">' . $nav . '</nav>'
        . '<div class="pz-foot-row"><span>© ' . date('Y') . ' ' . e(setting('profile_name', 'PADAY')) . ' — ' . e(setting('footer_note', 'Math × Bike × Beat.')) . '</span><a href="#top" class="pz-up">KE ATAS ↑</a></div></div></footer>';
}
