<?php
session_start();
require_once __DIR__ . '/db.php';

// Si ya hay sesión, redirige a welcome
if (isset($_SESSION['user_id'])) {
    header('Location: welcome.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Correo inválido.';
    } else {
        // Buscar usuario en la BD usando PDO
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result && password_verify($pass, $result['password'])) {
            // Guardar el ID del usuario en sesión
            $_SESSION['user_id'] = $result['id'];
            header('Location: welcome.php');
            exit;
        } else {
            $message = 'Correo o contraseña incorrectos.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<form method="POST">
    <h2>Iniciar sesión</h2>
    <?php if ($message): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <input type="email" name="email" placeholder="Correo" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button type="submit">Entrar</button>
    <p>
        <a href="register.php" class="link">Registrarse</a> | 
        <a href="forgot.php" class="link">¿Olvidaste tu contraseña?</a>
    </p>
</form>
</div>
</body>
</html>
