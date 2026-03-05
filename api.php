<?php
define('API_URL', 'https://grupoctic.com/genesis/api/productos');

/**
 * Consume la API externa usando cURL.
 * Usa http_build_query para asegurar que los datos lleguen a $_POST en la API.
 */
function consumirAPI(string $url, string $metodo = 'GET', ?array $datos = null, bool $esFormData = false): ?array {
    $ch = curl_init($url);
    $metodo = strtoupper($metodo);

    $opcionesCurl = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_CUSTOMREQUEST  => $metodo
    ];

    if ($datos !== null) {
        if ($esFormData) {
            $opcionesCurl[CURLOPT_POSTFIELDS] = $datos;
        } else {
            // Enviamos como formulario tradicional para que la API lo reconozca.
            $opcionesCurl[CURLOPT_POSTFIELDS] = http_build_query($datos);
        }
    }

    curl_setopt_array($ch, $opcionesCurl);
    $respuesta = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode >= 400) {
        error_log("Error API ($url) - Código: $httpCode - Respuesta: $respuesta");
    }

    return json_decode($respuesta, true);
}
?>