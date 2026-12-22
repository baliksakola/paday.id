<?php
declare(strict_types=1);

final class Upload
{
    public static function image(array $file, int $adminId): ?int
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) throw new RuntimeException('Unggahan gagal diproses.');
        if (($file['size'] ?? 0) > 5 * 1024 * 1024) throw new RuntimeException('Ukuran gambar maksimal 5 MB.');
        $tmp = (string)($file['tmp_name'] ?? '');
        if (!is_uploaded_file($tmp)) throw new RuntimeException('Berkas unggahan tidak valid.');
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp);
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
        if (!isset($allowed[$mime]) || @getimagesize($tmp) === false) throw new RuntimeException('Format gambar harus JPG, PNG, WEBP, atau GIF.');
        $stored = bin2hex(random_bytes(18)) . '.' . $allowed[$mime];
        $root = dirname(__DIR__, 2) . '/storage/uploads';
        if (!is_dir($root) && !mkdir($root, 0750, true) && !is_dir($root)) throw new RuntimeException('Folder penyimpanan tidak dapat dibuat.');
        $target = $root . '/' . $stored;
        if (!move_uploaded_file($tmp, $target)) throw new RuntimeException('Gambar tidak dapat disimpan.');
        $pdo = db();
        $stmt = $pdo->prepare('INSERT INTO media_library (uploaded_by,original_name,stored_name,relative_path,mime_type,file_extension,file_size) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$adminId, basename((string)$file['name']), $stored, 'storage/uploads/' . $stored, $mime, $allowed[$mime], (int)$file['size']]);
        return (int)$pdo->lastInsertId();
    }
}
