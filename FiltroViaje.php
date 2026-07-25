<?php
/**
 * FiltroViaje.php
 * ─────────────────────────────────────────────────────────────
 * Clase que representa los criterios de búsqueda definidos por
 * un turista para encontrar paquetes que se ajusten a su
 * intención de viaje: hotel, ciudad, país, fecha y duración.
 * ─────────────────────────────────────────────────────────────
 */

class FiltroViaje {
    private string $nombreHotel;
    private string $ciudad;
    private string $pais;
    private string $fechaViaje;     // formato "YYYY-MM-DD"
    private int    $duracionDias;

    public function __construct(
        string $nombreHotel  = "",
        string $ciudad       = "",
        string $pais         = "",
        string $fechaViaje   = "",
        int    $duracionDias = 0
    ) {
        $this->nombreHotel  = trim($nombreHotel);
        $this->ciudad       = trim($ciudad);
        $this->pais         = trim($pais);
        $this->fechaViaje   = $fechaViaje;
        $this->duracionDias = max(0, $duracionDias);
    }

    // ── Setters con validación ───────────────────────────────
    public function setNombreHotel(string $valor): void {
        $this->nombreHotel = trim($valor);
    }

    public function setCiudad(string $valor): void {
        $this->ciudad = trim($valor);
    }

    public function setPais(string $valor): void {
        $this->pais = trim($valor);
    }

    public function setFechaViaje(string $fecha): bool {
        $d = DateTime::createFromFormat('Y-m-d', $fecha);
        if ($d && $d->format('Y-m-d') === $fecha) {
            $this->fechaViaje = $fecha;
            return true;
        }
        return false;
    }

    public function setDuracionDias(int $dias): void {
        $this->duracionDias = max(0, $dias);
    }

    // ── Getters ───────────────────────────────────────────────
    public function getNombreHotel(): string { return $this->nombreHotel; }
    public function getCiudad(): string { return $this->ciudad; }
    public function getPais(): string { return $this->pais; }
    public function getFechaViaje(): string { return $this->fechaViaje; }
    public function getDuracionDias(): int { return $this->duracionDias; }

    /**
     * Evalúa si un paquete turístico (arreglo asociativo) coincide
     * con los criterios definidos en este filtro. Campos vacíos
     * o en cero se consideran "sin restricción" para ese campo.
     *
     * @param array $paquete Debe contener: hotel, ciudad, pais, fecha, duracion
     * @return bool
     */
    public function coincideCon(array $paquete): bool {
        $coincideHotel = $this->nombreHotel === "" ||
            stripos($paquete['hotel'], $this->nombreHotel) !== false;

        $coincideCiudad = $this->ciudad === "" ||
            strcasecmp($paquete['ciudad'], $this->ciudad) === 0;

        $coincidePais = $this->pais === "" ||
            strcasecmp($paquete['pais'], $this->pais) === 0;

        $coincideFecha = $this->fechaViaje === "" ||
            $paquete['fecha'] === $this->fechaViaje;

        $coincideDuracion = $this->duracionDias === 0 ||
            (int) $paquete['duracion'] === $this->duracionDias;

        return $coincideHotel && $coincideCiudad && $coincidePais
            && $coincideFecha && $coincideDuracion;
    }

    /**
     * Retorna un resumen legible de los criterios activos del filtro.
     */
    public function resumenCriterios(): string {
        $criterios = [];
        if ($this->nombreHotel !== "") $criterios[] = "Hotel: {$this->nombreHotel}";
        if ($this->ciudad !== "")      $criterios[] = "Ciudad: {$this->ciudad}";
        if ($this->pais !== "")        $criterios[] = "País: {$this->pais}";
        if ($this->fechaViaje !== "")  $criterios[] = "Fecha: {$this->fechaViaje}";
        if ($this->duracionDias > 0)   $criterios[] = "Duración: {$this->duracionDias} día(s)";

        return empty($criterios) ? "Sin filtros aplicados" : implode(" | ", $criterios);
    }

    /**
     * Indica si el filtro no tiene ningún criterio activo.
     * Útil para decidir si se muestra el catálogo completo.
     */
    public function estaVacio(): bool {
        return $this->nombreHotel === "" && $this->ciudad === "" &&
               $this->pais === "" && $this->fechaViaje === "" &&
               $this->duracionDias === 0;
    }
}
