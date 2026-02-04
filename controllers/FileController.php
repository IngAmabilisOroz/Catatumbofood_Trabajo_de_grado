<?php
// controllers/FileController.php
require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../app/config/config.php';

class FileController {
    public static function streamComprobante(string $file): void {
        enforce_auth(['cliente','validador','admin']);
        $safe = basename($file);
        $path = __DIR__ . '/../uploads/' . $safe;
        if (!is_file($path)) { http_response_code(404); echo 'No encontrado'; return; }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }
}
