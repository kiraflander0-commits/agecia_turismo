<?php
session_start();
if (!isset($_SESSION['cliente_id'])) { header("Location: login_cliente.php"); exit; }

require_once 'config/conexion.php';
$db = (new Conexion())->conectar();
$cliente_id = $_SESSION['cliente_id'];

// Obtener paquetes con imagen
$paquetes = $db->query("SELECT p.*, d.nombre as destino FROM paquetes p JOIN destinos d ON p.destino_id = d.id WHERE p.disponible = 1 ORDER BY d.nombre")->fetchAll();

// Reservas del cliente
$reservas = $db->prepare("SELECT r.*, p.nombre_paquete, d.nombre as destino, p.imagen_url FROM reservas r JOIN paquetes p ON r.paquete_id = p.id JOIN destinos d ON p.destino_id = d.id WHERE r.cliente_id = ? ORDER BY r.fecha_reserva DESC");
$reservas->execute([$cliente_id]);
$reservas = $reservas->fetchAll();

// Verificar deudas (pagos pendientes)
$deudas = $db->prepare("SELECT COUNT(*) FROM pagos WHERE cliente_id = ? AND estado_pago = 'Pendiente'");
$deudas->execute([$cliente_id]);
$tiene_deuda = $deudas->fetchColumn() > 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Dashboard - Agencia de Turismo</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header>
    <h1>✈️ Agencia de Turismo</h1>
    <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['cliente_nombre']); ?></p>
    <a href="logout_cliente.php" class="logout-btn">Cerrar sesión</a>
</header>

<div class="container">
    <?php if ($tiene_deuda): ?>
        <div class="alert-danger">⚠️ Tiene pagos pendientes. Por favor, regularice.</div>
    <?php endif; ?>

    <!-- SECCIÓN DE PAQUETES DESTACADOS -->
    <div class="card">
        <h2>🌍 Paquetes turísticos</h2>
        <div class="paquetes-grid">
            <?php foreach ($paquetes as $p): ?>
                <div class="paquete-card">
                    <img src="<?php echo $p['imagen_url'] ?: 'https://via.placeholder.com/300x200?text=Sin+imagen'; ?>" alt="<?php echo $p['nombre_paquete']; ?>">
                    <div class="paquete-info">
                        <h3><?php echo $p['nombre_paquete']; ?></h3>
                        <p class="destino"><?php echo $p['destino']; ?> • <?php echo $p['duracion_dias']; ?> días</p>
                        <p class="precio">S/ <?php echo number_format($p['precio'], 2); ?> <span>/ persona</span></p>
                        <button class="btn-reservar" data-id="<?php echo $p['id']; ?>" data-nombre="<?php echo $p['nombre_paquete']; ?>" data-precio="<?php echo $p['precio']; ?>">Reservar ahora</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- HISTORIAL DE RESERVAS -->
    <div class="card">
        <h2>📋 Mis reservas</h2>
        <div class="table-responsive">
            <table>
                <thead><tr><th>Paquete</th><th>Destino</th><th>Fecha viaje</th><th>Personas</th><th>Costo total</th><th>Estado</th></tr></thead>
                <tbody>
                <?php foreach ($reservas as $r): ?>
                    <tr>
                        <td><img src="<?php echo $r['imagen_url']; ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px; margin-right: 10px;"> <?php echo $r['nombre_paquete']; ?></td>
                        <td><?php echo $r['destino']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($r['fecha_viaje'])); ?></td>
                        <td><?php echo $r['num_personas']; ?></td>
                        <td>S/ <?php echo number_format($r['costo_total'],2); ?></td>
                        <td><?php echo $r['estado']; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL PARA RESERVA -->
<div id="modalReserva" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Reservar paquete</h3>
        <form id="formReservaModal">
            <input type="hidden" name="paquete_id" id="paquete_id">
            <input type="hidden" name="cliente_id" value="<?php echo $cliente_id; ?>">
            <div class="form-group">
                <label>Paquete:</label>
                <input type="text" id="paquete_nombre" readonly>
            </div>
            <div class="form-group">
                <label>Fecha de viaje:</label>
                <input type="date" name="fecha_viaje" required>
            </div>
            <div class="form-group">
                <label>Número de personas:</label>
                <input type="number" name="num_personas" id="num_personas_modal" value="1" min="1" required>
            </div>
            <div class="form-group">
                <label>Método de pago:</label>
                <select name="tipo_pago" required>
                    <option>Efectivo</option><option>Yape</option><option>Plin</option><option>Transferencia</option>
                </select>
            </div>
            <div id="resumenModal" class="cost-summary"></div>
            <button type="submit">Confirmar reserva</button>
        </form>
    </div>
</div>

<div class="nav-tabs">
    <a href="dashboard_cliente.php" class="nav-item active">🏠<br>Inicio</a>
    <a href="admin.php" class="nav-item">⚙️<br>Admin</a>
</div>

<script>
// Obtener elementos del modal
const modal = document.getElementById('modalReserva');
const closeBtn = document.querySelector('.close');
const reservarBtns = document.querySelectorAll('.btn-reservar');
const paqueteIdInput = document.getElementById('paquete_id');
const paqueteNombreInput = document.getElementById('paquete_nombre');
const numPersonasInput = document.getElementById('num_personas_modal');
const resumenDiv = document.getElementById('resumenModal');
let currentPrecio = 0;

function actualizarResumen() {
    let personas = parseInt(numPersonasInput.value);
    let total = currentPrecio * personas;
    resumenDiv.innerHTML = `<div class="cost-summary">Total a pagar: S/ ${total.toFixed(2)}</div>`;
}

reservarBtns.forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const nombre = this.getAttribute('data-nombre');
        const precio = parseFloat(this.getAttribute('data-precio'));
        paqueteIdInput.value = id;
        paqueteNombreInput.value = nombre;
        currentPrecio = precio;
        actualizarResumen();
        modal.style.display = 'flex';
    });
});

closeBtn.onclick = () => modal.style.display = 'none';
window.onclick = (e) => { if (e.target == modal) modal.style.display = 'none'; };
numPersonasInput.addEventListener('input', actualizarResumen);

document.getElementById('formReservaModal').addEventListener('submit', function(e) {
    e.preventDefault();
    fetch('procesar.php?action=reservar_paquete', {
        method: 'POST',
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.status === 'success') location.reload();
    })
    .catch(() => alert('Error al reservar'));
});
</script>
</body>
</html>