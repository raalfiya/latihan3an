<?php
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function redirect(string $url = 'index.php'): void {
    header('Location: ' . $url);
    exit;
}
function uploadCover(array $file, string $oldCover = ''): string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return $oldCover;
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return $oldCover;

    $tmp = $file['tmp_name'];
    if (($file['size'] ?? 0) > 4 * 1024 * 1024) return $oldCover;

    $mime = mime_content_type($tmp);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) return $oldCover;

    $filename = 'cover_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($tmp, __DIR__ . '/../uploads/' . $filename)) return $oldCover;

    if ($oldCover !== '') {
        $oldPath = __DIR__ . '/../uploads/' . basename($oldCover);
        if (is_file($oldPath)) @unlink($oldPath);
    }
    return $filename;
}
