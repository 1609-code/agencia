<?php
/**
 * seguridad_sesion.php
 * Funciones de seguridad y gestión de sesiones (Actividades 1 y 2).
 */

define('SESION_TIMEOUT_SEGUNDOS', 3600);
define('SESION_PING_INTERVALO',   300);

function iniciarSesionSegura(): void {
    ini_set('session.gc_maxlifetime', SESION_TIMEOUT_SEGUNDOS);
    session_set_cookie_params([
        'lifetime' => SESION_TIMEOUT_SEGUNDOS,
        'path'     => '/',
        'domain'   => '',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

function validarHuellaSesion(): void {
    $huella = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? 'desconocido');
    if (!isset($_SESSION['huella'])) {
        $_SESSION['huella'] = $huella;
    } elseif ($_SESSION['huella'] !== $huella) {
        session_unset();
        session_destroy();
        header('Location: index.php?error=sesion_invalida');
        exit;
    }
}

function verificarExpiracionPorInactividad(): void {
    $ahora = time();
    if (!isset($_SESSION['ultima_actividad'])) {
        $_SESSION['ultima_actividad'] = $ahora;
        return;
    }
    if (($ahora - $_SESSION['ultima_actividad']) > SESION_TIMEOUT_SEGUNDOS) {
        session_unset();
        session_destroy();
        header('Location: index.php?error=sesion_expirada');
        exit;
    }
    $_SESSION['ultima_actividad'] = $ahora;
}

function regenerarSesion(): void {
    session_regenerate_id(true);
}

function destruirSesionSegura(): void {
    session_unset();
    session_destroy();
    setcookie(session_name(), '', time() - 3600, '/');
}
?>