<?php
/**
 * carrito.php
 * Prototipo funcional de carrito de compras con sesiones PHP.
 * Gestiona agregar, quitar y vaciar paquetes turísticos.
 */

require_once 'seguridad_sesion.php';
require_once 'funciones.php';

iniciarSesionSegura();
validarHuellaSesion();
verificarExpiracionPorInactividad();

// MEDIDA 3 Actividad 2: responder ping para mantener sesión activa
if (isset($_GET['ping']) && $_GET['ping'] === '1') {
    $_SESSION['ultima_actividad'] = time();
    header('Content-Type: application/json');
    echo json_encode(['estado' => 'activo', 'timestamp' => time()]);
    exit;
}

// Inicializa el carrito en sesión si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// ── Procesamiento de acciones POST ────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion     = $_POST['accion']    ?? '';
    $paqueteId  = (int) ($_POST['paquete_id'] ?? 0);
    $catalogo   = obtenerCatalogoPaquetes();

    // Verifica que el ID exista en el catálogo
    $paqueteValido = array_filter($catalogo, fn($p) => $p['id'] === $paqueteId);

    switch ($accion) {

        case 'agregar':
            if (!empty($paqueteValido)) {
                if (isset($_SESSION['carrito'][$paqueteId])) {
                    $_SESSION['carrito'][$paqueteId]++;
                } else {
                    $_SESSION['carrito'][$paqueteId] = 1;
                }
                // MEDIDA 1 Actividad 1: regenera ID al modificar carrito
                regenerarSesion();
            }
            break;

        case 'quitar':
            if (isset($_SESSION['carrito'][$paqueteId])) {
                $_SESSION['carrito'][$paqueteId]--;
                if ($_SESSION['carrito'][$paqueteId] <= 0) {
                    unset($_SESSION['carrito'][$paqueteId]);
                }
                regenerarSesion();
            }
            break;

            // Eliminar paqueteid
        case 'eliminar':
            unset($_SESSION['carrito'][$paqueteId]);
            regenerarSesion();
            break;

        case 'vaciar':
            $_SESSION['carrito'] = [];
            regenerarSesion();
            break;
    }

    header('Location: carrito.php');
    exit;
}

// ── Construye la vista del carrito ────────────────────────────
$catalogo      = obtenerCatalogoPaquetes();
$catalogoPorId = [];
foreach ($catalogo as $p) {
    $catalogoPorId[$p['id']] = $p;
}

$totalCarrito = 0;
$itemsCarrito = [];
foreach ($_SESSION['carrito'] as $id => $cantidad) {
    if (isset($catalogoPorId[$id])) {
        $paquete  = $catalogoPorId[$id];
        $subtotal = $paquete['precio'] * $cantidad;
        $totalCarrito += $subtotal;
        $itemsCarrito[] = [
            'paquete'  => $paquete,
            'cantidad' => $cantidad,
            'subtotal' => $subtotal
        ];
    }
}

$ofertas = obtenerOfertas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="styles.css"/>
  <title>Carrito de Compras — Agencia de Viajes</title>
</head>
<body>

<header class="hero">
  <div class="hero-content">
    <span class="hero-eyebrow">✈ Agencia de Viajes</span>
    <h1>Carrito de <em>Compras</em></h1>
    <p class="hero-sub">Gestiona los paquetes turísticos seleccionados.</p>
  </div>
</header>

<!-- Notificaciones de ofertas generadas en servidor -->
<div id="notificaciones-container" aria-live="polite">
  <?php echo generarPanelNotificaciones($ofertas); ?>
</div>

<main class="main-wrapper">

  <?php if (!empty($_GET['error'])): ?>
    <div class="notificacion oferta" role="alert">
      ⚠️ <?php echo $_GET['error'] === 'sesion_expirada'
          ? 'Tu sesión expiró por inactividad. Por favor vuelve a navegar.'
          : 'Sesión inválida detectada. Por seguridad se cerró la sesión.'; ?>
    </div>
  <?php endif; ?>

  <div class="carrito-layout">

    <!-- ── COLUMNA IZQUIERDA: Catálogo ── -->
    <section>
      <h2 class="section-title">Paquetes disponibles</h2>
      <div class="results-grid">
        <?php foreach ($catalogo as $paquete): ?>
          <article class="tarjeta">
            <div class="tarjeta-banner"></div>
            <div class="tarjeta-body">
              <div class="tarjeta-destino">
                <?php echo htmlspecialchars($paquete['emoji']); ?>
                <?php echo htmlspecialchars($paquete['hotel']); ?>
              </div>
              <div class="tarjeta-fecha">
                📍 <?php echo htmlspecialchars($paquete['ciudad']); ?>,
                   <?php echo htmlspecialchars($paquete['pais']); ?>
              </div>
              <div class="tarjeta-fecha">
                📅 <?php echo date("d/m/Y", strtotime($paquete['fecha'])); ?>
                · <?php echo (int)$paquete['duracion']; ?> día(s)
              </div>
              <div class="tarjeta-precio-wrap">
                <span class="tarjeta-precio">
                  USD <?php echo number_format($paquete['precio'], 0, ',', '.'); ?>
                </span>
              </div>
            </div>
            <div class="tarjeta-footer">
              <form method="POST" action="carrito.php">
                <input type="hidden" name="accion"     value="agregar"/>
                <input type="hidden" name="paquete_id" value="<?php echo $paquete['id']; ?>"/>
                <button type="submit" class="btn-reservar">
                  🛒 Agregar al carrito
                </button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- ── COLUMNA DERECHA: Carrito ── -->
    <section>
      <h2 class="section-title">
        🛒 Mi carrito
        <span class="carrito-badge">
          <?php echo array_sum($_SESSION['carrito']); ?> ítem(s)
        </span>
      </h2>

      <?php if (empty($itemsCarrito)): ?>
        <div class="carrito-vacio">
          <span>🧳</span>
          <p>Tu carrito está vacío.<br>Agrega paquetes desde el catálogo.</p>
        </div>
      <?php else: ?>

        <div class="carrito-items">
          <?php foreach ($itemsCarrito as $item): ?>
            <div class="carrito-item">
              <div class="carrito-item-info">
                <strong>
                  <?php echo htmlspecialchars($item['paquete']['emoji']); ?>
                  <?php echo htmlspecialchars($item['paquete']['hotel']); ?>
                </strong>
                <span>
                  <?php echo htmlspecialchars($item['paquete']['ciudad']); ?>,
                  <?php echo htmlspecialchars($item['paquete']['pais']); ?>
                </span>
              </div>

              <div class="carrito-item-controles">
                <!-- Quitar uno -->
                <form method="POST" action="carrito.php" style="display:inline">
                  <input type="hidden" name="accion"     value="quitar"/>
                  <input type="hidden" name="paquete_id" value="<?php echo $item['paquete']['id']; ?>"/>
                  <button type="submit" class="btn-ctrl">−</button>
                </form>

                <span class="carrito-cantidad"><?php echo $item['cantidad']; ?></span>

                <!-- Agregar uno -->
                <form method="POST" action="carrito.php" style="display:inline">
                  <input type="hidden" name="accion"     value="agregar"/>
                  <input type="hidden" name="paquete_id" value="<?php echo $item['paquete']['id']; ?>"/>
                  <button type="submit" class="btn-ctrl">+</button>
                </form>

                <!-- Eliminar ítem -->
                <form method="POST" action="carrito.php" style="display:inline">
                  <input type="hidden" name="accion"     value="eliminar"/>
                  <input type="hidden" name="paquete_id" value="<?php echo $item['paquete']['id']; ?>"/>
                  <button type="submit" class="btn-ctrl btn-ctrl-eliminar">✕</button>
                </form>
              </div>

              <div class="carrito-item-precio">
                USD <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Total y acciones -->
        <div class="carrito-total">
          <strong>Total: USD <?php echo number_format($totalCarrito, 0, ',', '.'); ?></strong>
        </div>

        <div class="carrito-acciones">
          <form method="POST" action="carrito.php">
            <input type="hidden" name="accion" value="vaciar"/>
            <button type="submit" class="btn-secondary">🗑 Vaciar carrito</button>
          </form>
          <a href="index.php" class="btn-primary" style="text-decoration:none; display:inline-block; padding:11px 24px;">
            Confirmar reserva →
          </a>
        </div>

      <?php endif; ?>

      <!-- Info de sesión (útil para pruebas) -->
      <div class="sesion-info">
        🔐 ID de sesión: <code><?php echo substr(session_id(), 0, 12); ?>...</code><br>
        ⏱ Última actividad: <code><?php echo date('H:i:s', $_SESSION['ultima_actividad']); ?></code>
      </div>

    </section>
  </div>

  <p style="margin-top:24px;">
    <a href="index.php" class="btn-secondary"
       style="text-decoration:none; display:inline-block; padding:11px 24px;">
      ← Volver al inicio
    </a>
  </p>

</main>

<footer class="footer">
  <p>© 2026 Agencia de Viajes · Todos los derechos reservados</p>
</footer>

<!-- MEDIDA 3 Actividad 2: ping periódico para mantener sesión activa -->
<script>
  setInterval(function() {
    fetch('carrito.php?ping=1')
      .then(r => r.json())
      .then(data => console.log('Sesión activa:', new Date(data.timestamp * 1000).toLocaleTimeString()));
  }, <?php echo SESION_PING_INTERVALO * 1000; ?>);
</script>

</body>
</html>