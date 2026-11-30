<?php
header('Content-Type: application/json; charset=UTF-8');

function responderApi($codigo, $ok, $mensaje, $extra = [])
{
    http_response_code($codigo);
    echo json_encode(array_merge(['ok' => $ok, 'mensaje' => $mensaje], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderApi(405, false, 'Método no permitido.');
}

$clienteLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$conexionSegura = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!$clienteLocal && !$conexionSegura) {
    responderApi(403, false, 'La configuración remota requiere una conexión HTTPS.');
}

$claveApi = bin2hex(random_bytes(32));
$contenidoApi = "<?php\n"
    . "// Clave de acceso para la API de municipios (encabezado X-API-Key).\n"
    . "// Generada desde el panel de configuración; no la compartas públicamente.\n"
    . "return [\n"
    . "    'clave' => '" . $claveApi . "'\n"
    . "];\n";

if (file_put_contents(__DIR__ . '/api_config.php', $contenidoApi, LOCK_EX) === false) {
    responderApi(500, false, 'No se pudo guardar la clave de API.');
}

responderApi(200, true, 'Nueva clave generada. Cópiala ahora; no se volverá a mostrar.', ['clave' => $claveApi]);
