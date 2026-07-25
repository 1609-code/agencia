<?php
/**
 * db.php
 * ─────────────────────────────────────────────────────────────
 * Establece la conexión segura con MySQL usando MySQLi OOP.
 * ─────────────────────────────────────────────────────────────
 */

define('DB_HOST',    'localhost');
define('DB_USER',    'root');       // cambiar por tu usuario MySQL
define('DB_PASS',    '');           // cambiar por tu contraseña MySQL
define('DB_NAME',    'agencia');
define('DB_CHARSET', 'utf8mb4');

/**
 * Retorna una instancia de conexión MySQLi configurada.
 *
 * @return mysqli
 * @throws RuntimeException
 */
function obtenerConexion(): mysqli {
    // Suprime el error nativo de MySQLi para manejarlo manualmente
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset(DB_CHARSET);
        return $conn;
    } catch (mysqli_sql_exception $e) {
        // En producción: loggear el error, no mostrarlo
        throw new RuntimeException(
            'Error de conexión con la base de datos. Contacte al administrador.'
        );
    }
}
?>