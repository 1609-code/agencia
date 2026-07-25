<?php
/**
 * procesar_filtro.php
 * ─────────────────────────────────────────────────────────────
 * ACTIVIDAD 4 — Recuperación de datos y paso de variables
 * Recibe los datos del formulario de intención de viaje
 * (enviados por POST), instancia un FiltroViaje y filtra
 * el catálogo de paquetes turísticos.
 * ─────────────────────────────────────────────────────────────
 */

header('Content-Type: text/html; charset=UTF-8');
require_once 'FiltroViaje.php';
require_once 'funciones.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="styles.css" />
  <title>Resultados de búsqueda — Agencia de Viajes</title>
</head>
<body>

  <header class="hero">
    <div class="hero-content">
      <span class="hero-eyebrow">✈ Agencia de Viajes</span>
      <h1>Resultados de tu búsqueda</h1>
    </div>
  </header>

  <main class="main-wrapper">

    <?php
    // Solo procesa si el formulario fue efectivamente enviado por POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // ── Paso de variables: recuperación desde $_POST ──────────
        $nombreHotel  = recuperarPost('nombreHotel');
        $ciudad       = recuperarPost('ciudad');
        $pais         = recuperarPost('pais');
        $fechaViaje   = recuperarPost('fechaViaje');
        $duracionRaw  = filter_var($_POST['duracionDias'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
        $duracionDias = (int) $duracionRaw;

        // ── Instanciación del objeto FiltroViaje (Actividad 2) ────
        $filtro = new FiltroViaje($nombreHotel, $ciudad, $pais, $fechaViaje, $duracionDias);

        // ── Filtrado del catálogo usando el objeto como predicado ──
        $catalogo   = obtenerCatalogoPaquetes();
        $resultados = array_filter(
            $catalogo,
            fn($paquete) => $filtro->coincideCon($paquete)
        );

        echo "<h2 class='section-title'>" . $filtro->resumenCriterios() . "</h2>";

        echo "<section class='results-grid'>";
        if (empty($resultados)) {
            echo "<div class='sin-resultados'>
                    <span>🔍</span>
                    <strong>Sin resultados</strong>
                    <p>No se encontraron paquetes con esos criterios. Intenta ajustar tu búsqueda.</p>
                  </div>";
        } else {
            foreach ($resultados as $paquete) {
                echo renderizarTarjetaPaquete($paquete);
            }
        }
        echo "</section>";

    } else {
        // Acceso directo sin enviar el formulario
        echo "<p>No se recibieron datos. Por favor completa el formulario de búsqueda.</p>";
    }
    ?>

    <p style="margin-top:24px;">
      <a href="index.php" class="btn-secondary" style="text-decoration:none; display:inline-block; padding:11px 24px;">
        ← Volver a buscar
      </a>
    </p>

  </main>

  <footer class="footer">
    <p>© 2025 Agencia de Viajes · Todos los derechos reservados</p>
  </footer>

</body>
</html>
