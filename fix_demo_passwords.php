
<?php
// public/fix_demo_passwords.php
require_once __DIR__ . '/../app/config/database.php';

try {
    $pdo = DatabaseConnection::getConnection();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Nueva clave para pruebas
    $pwd  = 'Password123';
    $hash = password_hash($pwd, PASSWORD_DEFAULT); // bcrypt (~60 chars)

    $emails = ['admin@example.com', 'validador@example.com', 'cliente1@example.com'];

    $stmt = $pdo->prepare(
        "UPDATE usuarios SET password_hash = :h 
         WHERE email = :e AND estado = 'activo'"
    );

    foreach ($emails as $email) {
        $stmt->execute([':h' => $hash, ':e' => $email]);
        echo "Actualizado: $email<br>";
    }

    echo "<br>Contraseña para todos: <b>$pwd</b>";
} catch (Throwable $ex) {
    echo "Error: " . $ex->getMessage();
}
