<?php
require_once 'config/conexion.php';
header('Content-Type: application/json');
$db = (new Conexion())->conectar();
$action = $_GET['action'] ?? '';

if ($action == 'reservar_paquete') {
    try {
        $db->beginTransaction();
        $cliente_id = $_POST['cliente_id'];
        $paquete_id = $_POST['paquete_id'];
        $fecha_viaje = $_POST['fecha_viaje'];
        $num_personas = $_POST['num_personas'];
        $tipo_pago = $_POST['tipo_pago'];

        // Obtener precio unitario
        $stmt = $db->prepare("SELECT precio FROM paquetes WHERE id = ?");
        $stmt->execute([$paquete_id]);
        $precio_unitario = $stmt->fetchColumn();
        $costo_total = $precio_unitario * $num_personas;

        // Crear reserva
        $stmt = $db->prepare("INSERT INTO reservas (cliente_id, paquete_id, fecha_reserva, fecha_viaje, num_personas, costo_total, estado) VALUES (?, ?, CURDATE(), ?, ?, ?, 'pendiente')");
        $stmt->execute([$cliente_id, $paquete_id, $fecha_viaje, $num_personas, $costo_total]);
        $reserva_id = $db->lastInsertId();

        // Registrar pago (simulado pagado)
        $stmt = $db->prepare("INSERT INTO pagos (cliente_id, reserva_id, monto, tipo_pago, estado_pago, fecha_pago) VALUES (?, ?, ?, ?, 'Pagado', CURDATE())");
        $stmt->execute([$cliente_id, $reserva_id, $costo_total, $tipo_pago]);

        $db->commit();
        echo json_encode(['status'=>'success', 'message'=>'Reserva confirmada. ¡Disfruta tu viaje!']);
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode(['status'=>'error', 'message'=>'Error al reservar: '.$e->getMessage()]);
    }
    exit;
}
?>