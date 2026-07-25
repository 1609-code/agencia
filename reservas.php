<?php
/**
 * reservas.php
 * ─────────────────────────────────────────────────────────────
 */
require_once 'db.php';
require_once 'funciones.php';

// ── Consulta simple: todas las reservas ───────────────────────
$reservas = [];
try {
    $conn   = obtenerConexion();
    $result = $conn->query(
        "SELECT r.id_reserva, r.id_cliente, r.fecha_reserva,
                v.origen, v.destino,
                h.nombre AS hotel
         FROM   reserva r
         JOIN   vuelo   v ON r.id_vuelo = v.id_vuelo
         JOIN   hotel   h ON r.id_hotel = h.id_hotel
         ORDER  BY r.fecha_reserva ASC"
    );
    $reservas = $result->fetch_all(MYSQLI_ASSOC);
} catch (RuntimeException $e) {}

// ── Consulta avanzada: hoteles con más de 2 reservas ──────────
$hotelesFrecuentes = [];
try {
    $result = $conn->query(
        "SELECT   h.id_hotel,
                  h.nombre,
                  h.ubicacion,
                  h.tarifa_noche,
                  COUNT(r.id_reserva) AS total_reservas
         FROM     hotel   h
         JOIN     reserva r ON h.id_hotel = r.id_hotel
         GROUP BY h.id_hotel, h.nombre, h.ubicacion, h.tarifa_noche
         HAVING   COUNT(r.id_reserva) > 2
         ORDER BY total_reservas DESC"
    );
    $hotelesFrecuentes = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
} catch (RuntimeException $e) {}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="styles.css"/>
  <title>Reservas — Agencia de Viajes</title>
</head>
<body>

<header class="hero">
  <div class="hero-content">
    <span class="hero-eyebrow">✈ Agencia de Viajes</span>
    <h1>Gestión de <em>Reservas</em></h1>
  </div>
</header>

<main class="main-wrapper">

  <!-- TABLA SIMPLE: todas las reservas -->
  <h2 class="section-title">Reservas registradas</h2>
  <div class="tabla-wrapper">
    <table class="tabla-datos">
      <thead>
        <tr>
          <th>ID Reserva</th><th>ID Cliente</th><th>Fecha Reserva</th>
          <th>Vuelo (Origen → Destino)</th><th>Hotel</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($reservas)): ?>
          <tr><td colspan="5" style="text-align:center">Sin reservas registradas.</td></tr>
        <?php else: ?>
          <?php foreach ($reservas as $r): ?>
            <tr>
              <td><?php echo $r['id_reserva']; ?></td>
              <td><?php echo $r['id_cliente']; ?></td>
              <td><?php echo date('d/m/Y', strtotime($r['fecha_reserva'])); ?></td>
              <td>
                <?php echo htmlspecialchars($r['origen']); ?> →
                <?php echo htmlspecialchars($r['destino']); ?>
              </td>
              <td><?php echo htmlspecialchars($r['hotel']); ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- CONSULTA AVANZADA: hoteles con más de 2 reservas -->
  <h2 class="section-title" style="margin-top:48px">
    🏆 Hoteles con más de 2 reservas
  </h2>
  <p style="color:#6B7280;margin-bottom:20px;font-size:.9rem">
    Consulta SQL con <code>JOIN</code>, <code>GROUP BY</code> y <code>HAVING</code>
    sobre las tablas RESERVA y HOTEL.
  </p>

  <div class="tabla-wrapper">
    <table class="tabla-datos">
      <thead>
        <tr>
          <th>ID Hotel</th><th>Nombre</th><th>Ubicación</th>
          <th>Tarifa/noche (USD)</th><th>Total reservas</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($hotelesFrecuentes)): ?>
          <tr>
            <td colspan="5" style="text-align:center">
              Ningún hotel supera las 2 reservas aún.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($hotelesFrecuentes as $hf): ?>
            <tr>
              <td><?php echo $hf['id_hotel']; ?></td>
              <td><?php echo htmlspecialchars($hf['nombre']); ?></td>
              <td><?php echo htmlspecialchars($hf['ubicacion']); ?></td>
              <td><?php echo number_format($hf['tarifa_noche'], 2); ?></td>
              <td>
                <strong style="color:#E8553E">
                  <?php echo $hf['total_reservas']; ?>
                </strong>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div style="display:flex;gap:12px;margin-top:32px;flex-wrap:wrap">
    <a href="vuelos.php" class="btn-primary"
       style="text-decoration:none;display:inline-block;padding:11px 24px">
      ✈ Gestionar vuelos
    </a>
    <a href="hoteles.php" class="btn-primary"
       style="text-decoration:none;display:inline-block;padding:11px 24px">
      🏨 Gestionar hoteles
    </a>
    <a href="index.php" class="btn-secondary"
       style="text-decoration:none;display:inline-block;padding:11px 24px">
      ← Volver al inicio
    </a>
  </div>

</main>

<footer class="footer">
  <p>© 2025 Agencia de Viajes · Todos los derechos reservados</p>
</footer>

</body>
</html>