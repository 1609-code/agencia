<?php
/**
 * vuelos.php
 * Formulario para registrar vuelos en la tabla VUELO.
 * Incluye validación JS en cliente y validación PHP en servidor.
 */
require_once 'db.php';
require_once 'funciones.php';

$mensaje = "";
$tipo    = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $origen    = trim($_POST['origen']    ?? '');
    $destino   = trim($_POST['destino']   ?? '');
    $fecha     = trim($_POST['fecha']     ?? '');
    $plazas    = (int) ($_POST['plazas']  ?? 0);
    $precio    = (float) ($_POST['precio'] ?? 0);

    // ── Validación PHP (servidor) ─────────────────────────────
    $errores = [];
    if ($origen  === '') $errores[] = "El origen es obligatorio.";
    if ($destino === '') $errores[] = "El destino es obligatorio.";
    if ($fecha   === '') $errores[] = "La fecha es obligatoria.";
    if ($plazas  <= 0)  $errores[] = "Las plazas deben ser mayores a 0.";
    if ($precio  <= 0)  $errores[] = "El precio debe ser mayor a 0.";

    if (empty($errores)) {
        try {
            $conn = obtenerConexion();
            // Consulta preparada: previene inyección SQL
            $stmt = $conn->prepare(
                "INSERT INTO vuelo (origen, destino, fecha, plazas_disponibles, precio)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssid", $origen, $destino, $fecha, $plazas, $precio);
            $stmt->execute();
            $mensaje = "Vuelo registrado correctamente (ID: {$conn->insert_id}).";
            $tipo    = "exito";
            $stmt->close();
            $conn->close();
        } catch (RuntimeException $e) {
            $mensaje = $e->getMessage();
            $tipo    = "error";
        }
    } else {
        $mensaje = implode(" ", $errores);
        $tipo    = "error";
    }
}

// ── Consulta simple: mostrar todos los vuelos ─────────────────
$vuelos = [];
try {
    $conn   = obtenerConexion();
    $result = $conn->query("SELECT * FROM vuelo ORDER BY fecha ASC");
    $vuelos = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
} catch (RuntimeException $e) {
    // silencioso en vista
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="styles.css"/>
  <title>Gestión de Vuelos — Agencia de Viajes</title>
</head>
<body>

<header class="hero">
  <div class="hero-content">
    <span class="hero-eyebrow">✈ Agencia de Viajes</span>
    <h1>Gestión de <em>Vuelos</em></h1>
  </div>
</header>

<main class="main-wrapper">

  <?php if ($mensaje !== ""): ?>
    <div class="notificacion <?php echo $tipo === 'exito' ? 'exito' : 'oferta'; ?>"
         role="alert">
      <?php echo htmlspecialchars($mensaje); ?>
    </div>
  <?php endif; ?>

  <!-- FORMULARIO DE REGISTRO DE VUELO -->
  <section class="search-section">
    <h2 class="section-title">Registrar nuevo vuelo</h2>
    <form id="formVuelo" action="vuelos.php" method="POST"
          class="search-container" novalidate>

      <div class="input-group">
        <label for="origen">🛫 Origen</label>
        <input type="text" id="origen" name="origen"
               placeholder="Ej: Santiago" autocomplete="off"/>
        <span class="campo-error" id="err-origen"></span>
      </div>

      <div class="input-group">
        <label for="destino">🛬 Destino</label>
        <input type="text" id="destino" name="destino"
               placeholder="Ej: Cancún" autocomplete="off"/>
        <span class="campo-error" id="err-destino"></span>
      </div>

      <div class="input-group">
        <label for="fecha">📅 Fecha del vuelo</label>
        <input type="date" id="fecha" name="fecha"/>
        <span class="campo-error" id="err-fecha"></span>
      </div>

      <div class="input-group">
        <label for="plazas">💺 Plazas disponibles</label>
        <input type="number" id="plazas" name="plazas" min="1" placeholder="Ej: 40"/>
        <span class="campo-error" id="err-plazas"></span>
      </div>

      <div class="input-group">
        <label for="precio">💲 Precio (USD)</label>
        <input type="number" id="precio" name="precio"
               min="1" step="0.01" placeholder="Ej: 1200"/>
        <span class="campo-error" id="err-precio"></span>
      </div>

      <button type="submit" class="btn-primary">Registrar vuelo</button>
    </form>
  </section>

  <!-- TABLA DE VUELOS REGISTRADOS -->
  <h2 class="section-title" style="margin-top:40px">Vuelos registrados</h2>
  <div class="tabla-wrapper">
    <table class="tabla-datos">
      <thead>
        <tr>
          <th>ID</th><th>Origen</th><th>Destino</th>
          <th>Fecha</th><th>Plazas</th><th>Precio (USD)</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($vuelos)): ?>
          <tr><td colspan="6" style="text-align:center">Sin vuelos registrados.</td></tr>
        <?php else: ?>
          <?php foreach ($vuelos as $v): ?>
            <tr>
              <td><?php echo $v['id_vuelo']; ?></td>
              <td><?php echo htmlspecialchars($v['origen']); ?></td>
              <td><?php echo htmlspecialchars($v['destino']); ?></td>
              <td><?php echo date('d/m/Y', strtotime($v['fecha'])); ?></td>
              <td><?php echo $v['plazas_disponibles']; ?></td>
              <td><?php echo number_format($v['precio'], 2); ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <p style="margin-top:24px">
    <a href="index.php" class="btn-secondary"
       style="text-decoration:none;display:inline-block;padding:11px 24px">
      ← Volver al inicio
    </a>
  </p>

</main>

<footer class="footer">
  <p>© 2025 Agencia de Viajes · Todos los derechos reservados</p>
</footer>

<!-- VALIDACIÓN JavaScript (cliente) -->
<script>
document.getElementById('formVuelo').addEventListener('submit', function(e) {
  let valido = true;

  // Limpia errores anteriores
  document.querySelectorAll('.campo-error').forEach(el => el.textContent = '');

  const origen  = document.getElementById('origen').value.trim();
  const destino = document.getElementById('destino').value.trim();
  const fecha   = document.getElementById('fecha').value;
  const plazas  = parseInt(document.getElementById('plazas').value);
  const precio  = parseFloat(document.getElementById('precio').value);

  if (origen === '') {
    document.getElementById('err-origen').textContent = 'El origen es obligatorio.';
    valido = false;
  }
  if (destino === '') {
    document.getElementById('err-destino').textContent = 'El destino es obligatorio.';
    valido = false;
  }
  if (fecha === '') {
    document.getElementById('err-fecha').textContent = 'La fecha es obligatoria.';
    valido = false;
  }
  if (isNaN(plazas) || plazas <= 0) {
    document.getElementById('err-plazas').textContent = 'Ingresa un número de plazas válido.';
    valido = false;
  }
  if (isNaN(precio) || precio <= 0) {
    document.getElementById('err-precio').textContent = 'Ingresa un precio válido.';
    valido = false;
  }

  if (!valido) e.preventDefault();
});
</script>

</body>
</html>