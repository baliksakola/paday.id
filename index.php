<?php
declare(strict_types=1);

/**
 * PADAY.ID — Homepage controller
 * Query dan blok homepage diisolasi agar satu bagian yang gagal tidak
 * menjatuhkan seluruh halaman. Detail error hanya masuk PHP error log.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/inc/home_blocks.php';

$homeLog = static function (string $stage, Throwable $error): void {
    error_log('[PADAY HOME][' . $stage . '] ' . get_class($error) . ': ' . $error->getMessage());
};

$homeFetchAll = static function (string $stage, string $sql) use ($pdo, $homeLog): array {
    try {
        $stmt = $pdo->query($sql);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    } catch (Throwable $error) {
        $homeLog($stage, $error);
        return [];
    }
};

$homeFetchOne = static function (string $stage, string $sql) use ($pdo, $homeLog): ?array {
    try {
        $stmt = $pdo->query($sql);
        $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
        return is_array($row) ? $row : null;
    } catch (Throwable $error) {
        $homeLog($stage, $error);
        return null;
    }
};

try {
    $s = settings($pdo);
    if (!is_array($s)) {
        $s = [];
    }
} catch (Throwable $error) {
    $homeLog('settings', $error);
    $s = [];
}

$homePreview = false;
if (isset($_GET['home_preview']) && !empty($_SESSION['admin']) && !empty($_SESSION['uid'])) {
    $lastAdminActivity = (int)($_SESSION['last_activity'] ?? 0);
    $sessionToken = (string)($_SESSION['home_preview_token'] ?? '');
    $requestToken = (string)($_GET['home_preview'] ?? '');

    if (
        $lastAdminActivity > 0 &&
        time() - $lastAdminActivity <= 1800 &&
        $sessionToken !== '' &&
        hash_equals($sessionToken, $requestToken)
    ) {
        $previewDraft = json_decode((string)($s['home_draft_json'] ?? ''), true);
        if (is_array($previewDraft)) {
            $s = array_merge($s, $previewDraft);
            $homePreview = true;
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
        }
    }
}

$links = $homeFetchAll('links', 'SELECT * FROM links ORDER BY sort,id');
$wa = preg_replace('/\\D/', '', (string)($s['whatsapp'] ?? ''));

$photoRaw = trim((string)($s['photo'] ?? ''));
$photo = '';
$photoUrl = '';
$hasPhoto = false;

if ($photoRaw !== '' && !preg_match('~^(?:https?:)?//~i', $photoRaw)) {
    $relative = ltrim(str_replace('\\\\', '/', $photoRaw), '/');
    if (strpos($relative, '..') === false) {
        $uploadRoot = realpath(__DIR__ . '/uploads');
        $candidate = realpath(__DIR__ . '/' . $relative);
        if (
            $uploadRoot &&
            $candidate &&
            strpos($candidate, $uploadRoot . DIRECTORY_SEPARATOR) === 0 &&
            is_file($candidate) &&
            @getimagesize($candidate)
        ) {
            $photo = $relative;
            $hasPhoto = true;
            $photoUrl = site_base() . '/' . implode('/', array_map('rawurlencode', explode('/', $relative)));
        }
    }
}

if (!$hasPhoto && preg_match('~^https://~i', $photoRaw) && filter_var($photoRaw, FILTER_VALIDATE_URL)) {
    $photoUrl = $photoRaw;
    $hasPhoto = true;
}

$heroPhoto = '';
$heroPhotoUrl = '';
$heroPhotoRaw = trim((string)($s['home_hero_image'] ?? ''));

if ($heroPhotoRaw !== '' && !preg_match('~^(?:https?:)?//~i', $heroPhotoRaw)) {
    $heroRelative = ltrim(str_replace('\\\\', '/', $heroPhotoRaw), '/');
    if (strpos($heroRelative, '..') === false) {
        $heroRoot = realpath(__DIR__ . '/uploads');
        $heroCandidate = realpath(__DIR__ . '/' . $heroRelative);
        if (
            $heroRoot &&
            $heroCandidate &&
            strpos($heroCandidate, $heroRoot . DIRECTORY_SEPARATOR) === 0 &&
            is_file($heroCandidate) &&
            @getimagesize($heroCandidate)
        ) {
            $heroPhoto = $heroRelative;
            $heroPhotoUrl = site_base() . '/' . implode('/', array_map('rawurlencode', explode('/', $heroRelative)));
        }
    }
}

$heroPreloadUrl = '';
$heroPreloadPath = $heroPhoto !== '' ? __DIR__ . '/' . $heroPhoto : ($photo !== '' ? __DIR__ . '/' . $photo : '');
$heroPreloadBase = $heroPhotoUrl !== '' ? $heroPhotoUrl : ($hasPhoto ? $photoUrl : '');

if ($heroPreloadBase !== '') {
    $separator = strpos($heroPreloadBase, '?') !== false ? '&' : '?';
    $version = is_file($heroPreloadPath) ? (string)@filemtime($heroPreloadPath) : (string)time();
    $heroPreloadUrl = $heroPreloadBase . $separator . 'v=' . $version;
}

$owner = trim((string)($s['owner'] ?? $s['site_name'] ?? 'Dayang'));
$brand = trim((string)($s['site_name'] ?? 'Dayang Fresh'));
$tagline = trim((string)($s['tagline'] ?? 'Website, sistem digital, dan produk praktis untuk kebutuhan nyata.'));
$ld = [
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => $owner,
    'url' => site_base() . '/',
    'description' => $tagline,
];

if ($hasPhoto) {
    $ld['image'] = $photoUrl;
}
if ($wa) {
    $ld['contactPoint'] = [
        '@type' => 'ContactPoint',
        'contactType' => 'business inquiries',
        'telephone' => '+' . $wa,
    ];
}

// Homepage publik: hero, profil, karya/produk, lalu kontak.
$known = ['hero', 'about', 'discover', 'kontak'];
$order = $known;
$hide = array_map('trim', explode(',', (string)($s['home_hide'] ?? '')));
$aboutEnabled = !in_array('about', $hide, true) && trim((string)($s['about'] ?? '')) !== '';

$homeProductLimit = 4;
$homeShelfLimit = max(2, min(8, (int)($s['home_shelf_count'] ?? 4)));

$homeProducts = $homeFetchAll(
    'products_featured',
    'SELECT p.*,c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id=p.category_id
     WHERE p.visible=1
     ORDER BY p.featured DESC,p.sort,p.id
     LIMIT ' . $homeProductLimit
);

$homeNewestProducts = $homeFetchAll(
    'products_newest',
    'SELECT p.*,c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id=p.category_id
     WHERE p.visible=1
     ORDER BY p.id DESC
     LIMIT ' . $homeShelfLimit
);

$homePopularProducts = $homeFetchAll(
    'products_popular',
    "SELECT p.*,c.name AS category_name,COALESCE(s.sold_count,0) AS sold_count
     FROM products p
     LEFT JOIN categories c ON c.id=p.category_id
     LEFT JOIN (
        SELECT product_id,COUNT(*) AS sold_count
        FROM orders
        WHERE product_id IS NOT NULL AND status IN ('dibayar','selesai')
        GROUP BY product_id
     ) s ON s.product_id=p.id
     WHERE p.visible=1 AND COALESCE(s.sold_count,0)>0
     ORDER BY sold_count DESC,p.featured DESC,p.sort,p.id DESC
     LIMIT " . $homeShelfLimit
);

$homeOfferProducts = $homeFetchAll(
    'products_offers',
    "SELECT p.*,c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id=p.category_id
     WHERE p.visible=1 AND p.featured=1 AND p.price>0
       AND (p.old_price>p.price OR TRIM(p.badge)<>'')
     ORDER BY p.sort,p.id DESC
     LIMIT " . $homeShelfLimit
);

$homeFreeProducts = $homeFetchAll(
    'products_free',
    'SELECT p.*,c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id=p.category_id
     WHERE p.visible=1 AND p.price=0
     ORDER BY p.featured DESC,p.sort,p.id DESC
     LIMIT ' . $homeShelfLimit
);

$homeProductImages = [];
$homeProductCategories = [];
$seenHomeCategories = [];

foreach ($homeProducts as $hp) {
    $cid = (int)($hp['category_id'] ?? 0);
    if (!isset($seenHomeCategories[$cid])) {
        $seenHomeCategories[$cid] = true;
        $categoryName = trim((string)($hp['category_name'] ?? ''));
        $homeProductCategories[] = [
            'id' => $cid,
            'name' => $categoryName !== '' ? $categoryName : 'Lainnya',
        ];
    }
}

$allHomeRows = array_merge(
    $homeProducts,
    $homeNewestProducts,
    $homePopularProducts,
    $homeOfferProducts,
    $homeFreeProducts
);

if ($allHomeRows) {
    $homeProductIds = array_fill_keys(
        array_map(static fn($row) => (int)($row['id'] ?? 0), $allHomeRows),
        true
    );

    $imageRows = $homeFetchAll(
        'product_images',
        'SELECT product_id,file FROM product_images ORDER BY sort,id'
    );

    foreach ($imageRows as $imageRow) {
        $pid = (int)($imageRow['product_id'] ?? 0);
        $file = (string)($imageRow['file'] ?? '');
        if (
            isset($homeProductIds[$pid]) &&
            !isset($homeProductImages[$pid]) &&
            $file !== '' &&
            strpos($file, '..') === false &&
            is_file(__DIR__ . '/' . ltrim($file, '/'))
        ) {
            $homeProductImages[$pid] = ltrim($file, '/');
        }
    }
}

$D = compact(
    's',
    'links',
    'wa',
    'photo',
    'hasPhoto',
    'owner',
    'homeProducts',
    'homeProductImages',
    'homeProductCategories',
    'homeNewestProducts',
    'homePopularProducts',
    'homeOfferProducts',
    'homeFreeProducts',
    'photoUrl',
    'heroPhoto',
    'heroPhotoUrl'
);

try {
    page_head(
        $s,
        $brand . ' — ' . $tagline,
        $tagline,
        true,
        '',
        ['jsonld' => $ld, 'preload_image' => $heroPreloadUrl]
    );
} catch (Throwable $error) {
    $homeLog('page_head', $error);
    http_response_code(500);
    exit('Halaman sedang mengalami gangguan. Silakan coba kembali beberapa saat lagi.');
}

if ($homePreview):
?>
<style>
.phase32-preview-bar{position:relative;z-index:9999;display:flex;align-items:center;justify-content:center;gap:.75rem;flex-wrap:wrap;padding:12px 18px;background:#182033;color:#fff;font:600 13px/1.4 system-ui,sans-serif;text-align:center}
.phase32-preview-bar strong{color:#ffd36a}.phase32-preview-bar a{color:#fff;text-decoration:underline;text-underline-offset:3px}
</style>
<div class="phase32-preview-bar"><strong>PRATINJAU DRAFT</strong><span>Hanya terlihat oleh sesi admin ini. Pengunjung masih melihat versi publik.</span><a href="<?=e(site_base())?>/admin.php?p=home">Kembali ke editor</a></div>
<?php
endif;

$homeRender = [
    'hero' => 'blk_hero',
    'promo' => 'blk_home_promo',
    'discover' => 'blk_discover',
    'smart' => 'blk_smart_products',
    'conversion' => 'blk_conversion_products',
    'services' => 'blk_services',
    'portal' => 'blk_portal',
    'about' => 'blk_about',
    'kontak' => 'blk_kontak',
];

foreach ($order as $homeKey) {
    if (in_array($homeKey, $hide, true)) {
        continue;
    }
    if ($homeKey === 'about' && !$aboutEnabled) {
        continue;
    }
    if ($homeKey === 'portal' && !$links) {
        continue;
    }

    if (isset($homeRender[$homeKey])) {
        $blockFunction = $homeRender[$homeKey];
        if (function_exists($blockFunction)) {
            try {
                $blockFunction($D);
            } catch (Throwable $error) {
                $homeLog('block_' . $homeKey, $error);
            }
        }
    }
}

try {
    page_foot($s);
} catch (Throwable $error) {
    $homeLog('page_foot', $error);
    if (!headers_sent()) {
        http_response_code(500);
    }
}
