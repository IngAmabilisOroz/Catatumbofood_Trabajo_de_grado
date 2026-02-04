<?php
require_once __DIR__ . '/FileController.php';
FileController::streamComprobante($_GET['file'] ?? '');
