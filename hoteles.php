<?php
/**
 * hoteles.php
 * Formulario para registrar hoteles en la tabla HOTEL.
 */
require_once 'db.php';
require_once 'funciones.php';

$mensaje = "";
$tipo    = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre       = trim($_POST['nombre']       ?? '');
    $ubicacion    = trim($_POST['ubicacion']    ?? '');
    $habitaciones = (int)   ($_POST['habitaciones'] ?? 0);
    $tarifa       = (float) ($_POST['tarifa']   ?? 0);

    $errores = [];
    if ($nombre       === '') $errores[] = "El nombre es obligatorio.";
    if ($ubicacion    === '') $errores[] = "La ubicación es obligatoria.";
    if ($habitaciones <= 0)  $errores[] = "Las habitaciones deben ser mayores a 0.";
    if ($tarifa       <= 0)  $errores[] = "La tarifa debe ser mayor a 0.";

    if (empty($errores)) {
        try {
            $conn = obtenerConexion();
            $stmt = $conn->prepare(
                "INSERT INTO hotel (nombre, ubicacion, habitaciones_disponibles, tarifa_noche)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssid", $nombre, $ubicacion, $habitaciones, $tarifa);
            $stmt->execute();
            $mensaje = "Hotel registrado correctamente (ID: {$conn->insert_id}).";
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

$hoteles = [];
try {
    $conn   = obtenerConexion();
    $result = $conn->query("SELECT * FROM hotel ORDER BY nombre ASC");
    $hoteles = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
} catch (RuntimeException $e) {}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="styles.css"/>
  <title>Gestión de Hoteles — Agencia de Viajes</title>
</head>
<body>

<header class="hero">
  <div class="hero-content">
    <span class="hero-eyebrow">✈ Agencia de Viajes</span>
    <h1>Gestión de <em>Hoteles</em></h1>
  </div>
</header>

<main class="main-wrapper">

  <?php if ($mensaje !== ""): ?>
    <div class="notificacion <?php echo $tipo === 'exito' ? 'exito' : 'oferta'; ?>"
         role="alert">
      <?php echo htmlspecialchars($mensaje); ?>
    </div>
  <?php endif; ?>

  <section class="search-section">
    <h2 class="section-title">Registrar nuevo hotel</h2>
    <form id="formHotel" action="hoteles.php" method="POST"
          class="search-container" novalidate>

      <div class="input-group">
        <label for="nombre">🏨 Nombre del hotel</label>
        <input type="text" id="nombre" name="nombre"
               placeholder="Ej: Hotel Riu Cancún" autocomplete="off"/>
        <span class="campo-error" id="err-nombre"></span>
      </div>

      <div class="input-group">
        <label for="ubicacion">📍 Ubicación</label>
        <input type="text" id="ubicacion" name="ubicacion"
               placeholder="Ej: Cancún, México" autocomplete="off"/>
        <span class="campo-error" id="err-ubicacion"></span>
      </div>

      <div class="input-group">
        <label for="habitaciones">🛏 Habitaciones disponibles</label>
        <input type="number" id="habitaciones" name="habitaciones"
               min="1" placeholder="Ej: 30"/>
        <span class="campo-error" id="err-habitaciones"></span>
      </div>

      <div class="input-group">
        <label for="tarifa">💲 Tarifa por noche (USD)</label>
        <input type="number" id="tarifa" name="tarifa"
               min="1" step="0.01" placeholder="Ej: 180"/>
        <span class="campo-error" id="err-tarifa"></span>
      </div>

      <button type="submit" class="btn-primary">Registrar hotel</button>
    </form>
  </section>

  <h2 class="section-title" style="margin-top:40px">Hoteles registrados</h2>
  <div class="tabla-wrapper">
    <table class="tabla-datos">
      <thead>
        <tr>
          <th>ID</th><th>Nombre</th><th>Ubicación</th>
          <th>Habitaciones</th><th>Tarifa/noche (USD)</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($hoteles)): ?>
          <tr><td colspan="5" style="text-align:center">Sin hoteles registrados.</td></tr>
        <?php else: ?>
          <?php foreach ($hoteles as $h): ?>
            <tr>
              <td><?php echo $h['id_hotel']; ?></td>
              <td><?php echo htmlspecialchars($h['nombre']); ?></td>
              <td><?php echo htmlspecialchars($h['ubicacion']); ?></td>
              <td><?php echo $h['habitaciones_disponibles']; ?></td>
              <td><?php echo number_format($h['tarifa_noche'], 2); ?></td>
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

<script>
document.getElementById('formHotel').addEventListener('submit', function(e) {
  let valido = true;
  document.querySelectorAll('.campo-error').forEach(el => el.textContent = '');

  const nombre       = document.getElementById('nombre').value.trim();
  const ubicacion    = document.getElementById('ubicacion').value.trim();
  const habitaciones = parseInt(document.getElementById('habitaciones').value);
  const tarifa       = parseFloat(document.getElementById('tarifa').value);

  if (nombre === '') {
    document.getElementById('err-nombre').textContent = 'El nombre es obligatorio.';
    valido = false;
  }
  if (ubicacion === '') {
    document.getElementById('err-ubicacion').textContent = 'La ubicación es obligatoria.';
    valido = false;
  }
  if (isNaN(habitaciones) || habitaciones <= 0) {
    document.getElementById('err-habitaciones').textContent = 'Ingresa un número válido.';
    valido = false;
  }
  if (isNaN(tarifa) || tarifa <= 0) {
    document.getElementById('err-tarifa').textContent = 'Ingresa una tarifa válida.';
    valido = false;
  }

  if (!valido) e.preventDefault();
});
</script>

</body>
</html>