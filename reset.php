<?php
require_once __DIR__ . '/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $newPass = $_POST['password'] ?? '';

    if (!$email) {
        $message = 'Correo inválido.';
    } elseif (strlen($newPass) < 6) {
        $message = 'La nueva contraseña debe tener al menos 6 caracteres.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $update = $pdo->prepare('UPDATE users SET password = ? WHERE email = ?');
            $update->execute([$hash, $email]);
            $message = '✅ Contraseña actualizada con éxito. <a href="index.php">Inicia sesión</a>';
        } else {
            $message = '⚠️ No existe una cuenta con ese correo.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Restablecer Contraseña</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST" class="form-container">
        <h2>Restablecer Contraseña</h2>
        <?php if ($message): ?>
            <p class="info"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <input type="email" name="email" placeholder="Correo registrado" required>
        <input type="password" name="password" placeholder="Nueva contraseña" required>
        <button type="submit">Actualizar</button>
        <p><a href="index.php">Volver al login</a></p>
    </form>
</body>
</html>
