<?php
/**
 * funciones.php
 * ─────────────────────────────────────────────────────────────
 * Funciones reutilizables de la aplicación:
 * · Generación de notificaciones de ofertas (Actividad 1)
 * · Catálogo de paquetes turísticos compartido entre páginas
 * · Actualizado: campos 'id' y 'emoji' en cada paquete
 * ─────────────────────────────────────────────────────────────
 */

/**
 * Genera el HTML de una notificación de oferta especial.
 * Función pura: no modifica estado global, solo transforma datos en HTML.
 *
 * @param array $oferta Arreglo asociativo con: destino, descuento, mensaje, vigente
 * @return string HTML de la notificación o cadena vacía si no está vigente
 */
function generarNotificacionOferta(array $oferta): string {
    if (!$oferta['vigente']) {
        return "";
    }

    $destino   = htmlspecialchars($oferta['destino'], ENT_QUOTES, 'UTF-8');
    $descuento = (int) $oferta['descuento'];
    $mensaje   = htmlspecialchars($oferta['mensaje'], ENT_QUOTES, 'UTF-8');

    return <<<HTML
    <div class="notificacion oferta" role="alert">
        🔥 <strong>{$destino}</strong>: {$mensaje} — {$descuento}% OFF
    </div>
    HTML;
}

/**
 * Filtra y genera todas las notificaciones vigentes a partir
 * de un arreglo de ofertas.
 *
 * @param array $ofertas Lista de arreglos de ofertas
 * @return string HTML concatenado de todas las notificaciones vigentes
 */
function generarPanelNotificaciones(array $ofertas): string {
    $vigentes = array_filter($ofertas, fn($o) => $o['vigente']);
    $html = "";
    foreach ($vigentes as $oferta) {
        $html .= generarNotificacionOferta($oferta);
    }
    return $html;
}

/**
 * Recupera de forma segura un valor desde $_POST.
 * Evita warnings de índice indefinido y sanitiza la entrada.
 *
 * @param string $clave   Nombre del campo en el formulario
 * @param string $default Valor por defecto si no existe
 * @return string
 */
function recuperarPost(string $clave, string $default = ""): string {
    return isset($_POST[$clave])
        ? htmlspecialchars(trim($_POST[$clave]), ENT_QUOTES, 'UTF-8')
        : $default;
}

/**
 * Construye una tarjeta HTML para un paquete turístico.
 * Usada en index.php y procesar_filtro.php.
 *
 * @param array $paquete
 * @return string
 */
function renderizarTarjetaPaquete(array $paquete): string {
    $hotel    = htmlspecialchars($paquete['hotel']);
    $ciudad   = htmlspecialchars($paquete['ciudad']);
    $pais     = htmlspecialchars($paquete['pais']);
    $duracion = (int) $paquete['duracion'];
    $precio   = (float) $paquete['precio'];

    $fechaFormateada = date("d/m/Y", strtotime($paquete['fecha']));

    return <<<HTML
    <article class="tarjeta">
        <div class="tarjeta-banner"></div>
        <div class="tarjeta-body">
            <div class="tarjeta-destino">🏨 {$hotel}</div>
            <div class="tarjeta-fecha">📍 {$ciudad}, {$pais}</div>
            <div class="tarjeta-fecha">📅 {$fechaFormateada} · {$duracion} día(s)</div>
            <div class="tarjeta-precio-wrap">
                <span class="tarjeta-precio">USD {$precio}</span>
            </div>
        </div>
    </article>
    HTML;
}

/**
 * Catálogo de paquetes turísticos.
 * ACTUALIZADO: se agregan campos 'id' y 'emoji' requeridos
 * por carrito.php para identificar y mostrar cada paquete
 * dentro de la sesión del carrito de compras.
 *
 * @return array
 */
function obtenerCatalogoPaquetes(): array {
    return [
        [
            'id'       => 1,
            'emoji'    => '🏖️',
            'hotel'    => 'Hotel Riu Cancún',
            'ciudad'   => 'Cancún',
            'pais'     => 'México',
            'fecha'    => '2025-07-20',
            'duracion' => 5,
            'precio'   => 1200
        ],
        [
            'id'       => 2,
            'emoji'    => '🥩',
            'hotel'    => 'Plaza Real Aires',
            'ciudad'   => 'Buenos Aires',
            'pais'     => 'Argentina',
            'fecha'    => '2025-07-05',
            'duracion' => 4,
            'precio'   => 650
        ],
        [
            'id'       => 3,
            'emoji'    => '⛩️',
            'hotel'    => 'Tokyo Bay Suites',
            'ciudad'   => 'Tokio',
            'pais'     => 'Japón',
            'fecha'    => '2025-09-10',
            'duracion' => 8,
            'precio'   => 2800
        ],
        [
            'id'       => 4,
            'emoji'    => '🏛️',
            'hotel'    => 'Roma Centro Hotel',
            'ciudad'   => 'Roma',
            'pais'     => 'Italia',
            'fecha'    => '2025-09-22',
            'duracion' => 6,
            'precio'   => 1750
        ],
        [
            'id'       => 5,
            'emoji'    => '🌴',
            'hotel'    => 'Copacabana Suites',
            'ciudad'   => 'Río de Janeiro',
            'pais'     => 'Brasil',
            'fecha'    => '2025-08-03',
            'duracion' => 5,
            'precio'   => 980
        ],
        [
            'id'       => 6,
            'emoji'    => '🗽',
            'hotel'    => 'Manhattan View Hotel',
            'ciudad'   => 'Nueva York',
            'pais'     => 'EE.UU.',
            'fecha'    => '2025-10-01',
            'duracion' => 6,
            'precio'   => 2100
        ],
    ];
}

/**
 * Ofertas especiales para el panel de notificaciones.
 *
 * @return array
 */
function obtenerOfertas(): array {
    return [
        [
            'destino'   => 'Cancún, México',
            'descuento' => 15,
            'mensaje'   => 'Últimos 3 cupos',
            'vigente'   => true
        ],
        [
            'destino'   => 'Buenos Aires, Argentina',
            'descuento' => 20,
            'mensaje'   => 'Solo esta semana',
            'vigente'   => true
        ],
        [
            'destino'   => 'Río de Janeiro, Brasil',
            'descuento' => 10,
            'mensaje'   => 'Paquete todo incluido',
            'vigente'   => true
        ],
        [
            'destino'   => 'Tokio, Japón',
            'descuento' => 10,
            'mensaje'   => 'Promo cerrada',
            'vigente'   => false
        ],
    ];
}