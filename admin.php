<?php
session_start();
if (!isset($_SESSION['admin_logged'])) { header("Location: login_admin.php"); exit; }
require_once 'config/conexion.php';
$db = (new Conexion())->conectar();

// (Implementa aquí eliminación de reservas, paquetes, etc. Por brevedad, dejo la estructura general)
$total_reservas = $db->query("SELECT COUNT(*) FROM reservas")->fetchColumn();
$ingresos = $db->query("SELECT SUM(monto) FROM pagos WHERE estado_pago='Pagado'")->fetchColumn();
$reservas_recientes = $db->query("SELECT r.*, c.nombre_completo, p.nombre_paquete FROM reservas r JOIN clientes c ON r.cliente_id = c.id JOIN paquetes p ON r.paquete_id = p.id ORDER BY r.created_at DESC LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Admin - Agencia de Turismo</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header><h1>📊 Panel Administrativo</h1><a href="logout.php" class="logout-btn">Cerrar sesión</a></header>
<div class="container">
    <div class="card"><h2>Resumen</h2><div class="metrics-grid"><div class="metric"><span class="metric-icon">📅</span><div><strong>Reservas totales</strong><div><?php echo $total_reservas; ?></div></div></div><div class="metric"><span class="metric-icon">💰</span><div><strong>Ingresos totales</strong><div>S/ <?php echo number_format($ingresos,2); ?></div></div></div></div></div>
    <div class="card"><h2>Últimas reservas</h2><div class="table-responsive"><table><thead><tr><th>Cliente</th><th>Paquete</th><th>Fecha viaje</th><th>Monto</th><th>Estado</th></tr></thead><tbody><?php foreach($reservas_recientes as $r): ?><tr><td><?php echo $r['nombre_completo']; ?></td><td><?php echo $r['nombre_paquete']; ?></td><td><?php echo $r['fecha_viaje']; ?></td><td><?php echo $r['costo_total']; ?></td><td><?php echo $r['estado']; ?></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
</body>
</html>