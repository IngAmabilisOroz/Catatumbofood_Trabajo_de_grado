<?php
require_once __DIR__ . '/../app/core/Security.php';
start_secure_session();
enforce_auth(['cliente','admin','validador']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { json_response(['ok'=>false,'error'=>'Método no permitido'],405); exit; }
if (!validate_csrf($_POST['csrf'] ?? '')) { json_response(['ok'=>false,'error'=>'CSRF inválido'],400); exit; }
if (empty($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) { json_response(['ok'=>false,'error'=>'Archivo ausente o inválido'],400); exit; }
$f = $_FILES['archivo'];
$max = 10 * 1024 * 1024;
if ($f['size'] > $max) { json_response(['ok'=>false,'error'=>'Archivo supera 10MB'],400); exit; }
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
$allowed = ['image/jpeg','image/png','application/pdf'];
if (!in_array($mime, $allowed, true)) { json_response(['ok'=>false,'error'=>'Formato no permitido'],400); exit; }
$ext = match($mime) { 'image/jpeg'=>'.jpg','image/png'=>'.png','application/pdf'=>'.pdf', default=>'' };
$uuid = bin2hex(random_bytes(16));
$filename = $uuid.$ext;
$destDir = __DIR__ . '/../uploads';
@mkdir($destDir, 0775, true);
$dest = $destDir . DIRECTORY_SEPARATOR . $filename;
if (!move_uploaded_file($f['tmp_name'], $dest)) { json_response(['ok'=>false,'error'=>'No se pudo guardar el archivo'],500); exit; }
json_response(['ok'=>true, 'path'=>$filename, 'mime'=>$mime, 'size'=>$f['size']]);
