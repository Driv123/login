<?php
require_once 'db.php'; // Define $pdo (instancia PDO)
require_once __DIR__ . '/vendor/autoload.php'; // Carga automática de Composer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

    if (!$email) {
        $message = "Correo inválido.";
    } else {
        // Verificar si el correo existe
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            $message = "El correo no está registrado.";
        } else {
            // Crear token
            $token = bin2hex(random_bytes(16));
            $expires = time() + 3600; // Expira en 1 hora

            // Crear tabla de restablecimiento si no existe
            $pdo->exec("CREATE TABLE IF NOT EXISTS password_resets (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email TEXT,
                token TEXT,
                expires_at INTEGER
            )");

            // Insertar token
            $stmt = $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$email, $token, $expires]);

            // Enviar correo con PHPMailer (instalado por Composer)
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'pruebitasxd53@gmail.com'; // tu correo
                $mail->Password = 'mztcxekhvpswgese';        // tu contraseña de aplicación
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('pruebitasxd53@gmail.com', 'Soporte App');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Restablece tu contraseña';
                $reset_link = "https://login-1-k6zb.onrender.com/reset.php?token=$token";
                $mail->Body = "Haz clic en este enlace para restablecer tu contraseña:<br>
                               <a href='$reset_link'>$reset_link</a><br><br>
                               Este enlace expirará en 1 hora.";

                $mail->send();
                $message = "Correo enviado correctamente a <strong>$email</strong>.";
            } catch (Exception $e) {
                $message = "Error al enviar el correo: {$mail->ErrorInfo}";
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Recuperar Contraseña</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="POST">
    <h2>Recuperar Contraseña</h2>
    <?php if ($message): ?>
        <p class="info"><?= $message ?></p>
    <?php endif; ?>
    <input type="email" name="email" placeholder="Tu correo" required>
    <button type="submit">Enviar enlace</button>
    <p><a href="index.php">Volver al login</a></p>
</form>
</body>
</html>
