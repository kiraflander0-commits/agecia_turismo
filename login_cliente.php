<?php
session_start();
require_once 'config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    try {
        $db = (new Conexion())->conectar();
        $stmt = $db->prepare("SELECT id, nombre_completo, password_hash FROM clientes WHERE email = ?");
        $stmt->execute([$email]);
        $cliente = $stmt->fetch();
        if ($cliente && password_verify($password, $cliente['password_hash'])) {
            $_SESSION['cliente_id'] = $cliente['id'];
            $_SESSION['cliente_nombre'] = $cliente['nombre_completo'];
            header("Location: dashboard_cliente.php");
            exit;
        } else {
            $error = "Email o contraseña incorrectos.";
        }
    } catch (Exception $e) {
        $error = "Error al iniciar sesión.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agencia de Turismo - Iniciar Sesión</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="login-container">
<div class="login-card">
    <h2>✈️ Bienvenido</h2>
    <div class="welcome">AGENCIA DE TURISMO</div>
    <?php if (isset($error)): ?>
        <div class="alert-danger" style="margin-bottom:15px;"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">INICIAR SESIÓN</button>
    </form>
    <div class="extra-links">
        ¿No tienes cuenta? <a href="register_cliente.php">Regístrate aquí</a><br>
        <a href="login_admin.php">Acceso administrador</a>
    </div>
</div>
</body>
</html>