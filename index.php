<?php
/**
 * index.php
 * ─────────────────────────────────────────────────────────────
 * Página principal de la agencia de viajes (versión PHP).
 * Muestra notificaciones de ofertas (Actividad 1) y el
 * formulario de intención de viaje (Actividad 3).
 * ─────────────────────────────────────────────────────────────
 */

header('Content-Type: text/html; charset=UTF-8');
require_once 'funciones.php';

$ofertas = obtenerOfertas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="styles.css" />
  <title>Agencia de Viajes — PHP</title>
</head>
<body>

  <header class="hero">
    <div class="hero-content">
      <span class="hero-eyebrow">✈ Agencia de Viajes</span>
      <h1>Tu próximo destino<br><em>te está esperando</em></h1>
      <p class="hero-sub">Busca y reserva vuelos, hoteles y paquetes turísticos.</p>
    </div>
  </header>

  <!-- ACTIVIDAD 1: Notificaciones generadas en el servidor con PHP -->
  <div id="notificaciones-container" aria-live="polite">
    <?php echo generarPanelNotificaciones($ofertas); ?>
  </div>

  <main class="main-wrapper">

    <!-- ACTIVIDAD 3: Formulario basado en las propiedades de FiltroViaje -->
    <section class="search-section">
      <h2 class="section-title">Define tu intención de viaje</h2>

      <form action="procesar_filtro.php" method="POST" class="search-container">

        <div class="input-group">
          <label for="nombreHotel">🏨 Nombre del hotel</label>
          <input type="text" id="nombreHotel" name="nombreHotel"
                 placeholder="Ej: Hotel Plaza Real" autocomplete="off" />
        </div>

        <div class="input-group">
          <label for="ciudad">🌆 Ciudad</label>
          <input type="text" id="ciudad" name="ciudad"
                 placeholder="Ej: Cancún" autocomplete="off" />
        </div>

        <div class="input-group">
          <label for="pais">🌍 País</label>
          <input type="text" id="pais" name="pais"
                 placeholder="Ej: México" autocomplete="off" />
        </div>

        <div class="input-group">
          <label for="fechaViaje">📅 Fecha de viaje</label>
          <input type="date" id="fechaViaje" name="fechaViaje" />
        </div>

        <div class="input-group">
          <label for="duracionDias">🕓 Duración (días)</label>
          <input type="number" id="duracionDias" name="duracionDias"
                 min="1" max="60" placeholder="Ej: 7" />
        </div>

        <button type="submit" class="btn-primary">Buscar paquetes</button>
      </form>
    </section>

    <!-- Catálogo completo visible al cargar la página -->
    <h2 class="section-title">Todos los paquetes disponibles</h2>
    <section class="results-grid">
      <?php
      $catalogo = obtenerCatalogoPaquetes();
      foreach ($catalogo as $paquete) {
          echo renderizarTarjetaPaquete($paquete);
      }
      ?>
    </section>

  </main>

  <footer class="footer">
    <p>© 2026 Agencia de Viajes · Todos los derechos reservados</p>
  </footer>

</body>
</html>
