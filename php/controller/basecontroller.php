<?php

class BaseController {
     public function __construct() {
        // ✅ INICIAR SESIÓN - Esto soluciona tu problema
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    /**
     * Envía una respuesta JSON al cliente.
     *
     * @param mixed $data Datos a enviar como respuesta.
     * @param int $status Código de estado HTTP.
     */
    protected function jsonResponse($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Envía un mensaje de error al cliente.
     *
     * @param string $message Mensaje de error.
     * @param int $status Código de estado HTTP.
     */
    protected function errorResponse($message, $status = 400) {
        $this->jsonResponse(['error' => $message], $status);
    }
    /**
     * Establece un valor en la sesión.
     *
     * @param string $key Clave a establecer.
     * @param mixed $value Valor a guardar.
     */
    protected function setSession($key, $value) {
        $_SESSION[$key] = $value;
    }
    /**
     * Obtiene un valor de la sesión.
     *
     * @param string $key Clave a obtener.
     * @param mixed $default Valor por defecto si no existe.
     */
    protected function getSession($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }
}
