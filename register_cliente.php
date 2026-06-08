<?php
session_start();
require_once 'config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre_completo'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    try {
        $db = (new Conexion())->conectar();
        $stmt = $db->prepare("INSERT INTO clientes (nombre_completo, email, telefono, password_hash) VALUES (?,?,?,?)");
        $stmt->execute([$nombre, $email, $telefono, $password]);
        $id = $db->lastInsertId();
        $_SESSION['cliente_id'] = $id;
        $_SESSION['cliente_nombre'] = $nombre;
        header("Location: dashboard_cliente.php");
        exit;
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) $error = "El email ya está registrado.";
        else $error = "Error al registrar. Intente de nuevo.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Agencia de Turismo</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="login-container">
<div class="login-card">
    <h2>📝 Crear cuenta</h2>
    <?php if (isset($error)) echo "<div class='alert-danger'>$error</div>"; ?>
    <form method="POST">
        <input type="text" name="nombre_completo" placeholder="Nombre completo" required>
        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="text" name="telefono" placeholder="Teléfono">
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">REGISTRARSE</button>
    </form>
    <div class="extra-links">¿Ya tienes cuenta? <a href="login_cliente.php">Inicia sesión</a></div>
</div>
</body>
</html>