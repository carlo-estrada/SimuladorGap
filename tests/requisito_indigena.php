<?php

$_SERVER['REQUEST_METHOD'] = 'GET';
require_once __DIR__ . '/../comprobar.php';

$cuotas = require __DIR__ . '/../db/cuotas_indigenas_municipales.php';
if (count($cuotas) !== 84) {
    fwrite(STDERR, 'El catálogo de cuotas no contiene 84 municipios.' . PHP_EOL);
    exit(1);
}

foreach ($cuotas as $municipio => $cuota) {
    $resultado = calcularRequisitoIndigenaMunicipal($municipio);
    $estadoEsperado = $cuota > 0 ? 'Disponible' : 'Sin_Obligacion';
    if ($resultado['formulas_minimas'] !== $cuota || $resultado['estado'] !== $estadoEsperado) {
        fwrite(STDERR, 'Cuota incorrecta para ' . $municipio . ': '
            . json_encode($resultado, JSON_UNESCAPED_UNICODE) . PHP_EOL);
        exit(1);
    }
}

$resultadoNormalizado = calcularRequisitoIndigenaMunicipal('San Bartolo Tutotepec');
if ($resultadoNormalizado['formulas_minimas'] !== $cuotas['SANBARTOLOTUTOTEPEC']) {
    fwrite(STDERR, "No se normalizó correctamente el nombre municipal.\n");
    exit(1);
}

$resultadoSinCuota = calcularRequisitoIndigenaMunicipal('Municipio inexistente');
if ($resultadoSinCuota['formulas_minimas'] !== null || $resultadoSinCuota['estado'] !== 'Pendiente') {
    fwrite(STDERR, "Una cuota no registrada no debe producir una fórmula ni una obligación ficticia.\n");
    exit(1);
}

echo count($cuotas) . " cuotas correctas.\n";
