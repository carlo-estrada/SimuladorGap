<?php

$_SERVER['REQUEST_METHOD'] = 'GET';
require_once __DIR__ . '/../comprobar.php';

$esperadas = [
    'Municipio indígena' => [
        'Acaxochitlán', 'Alfajayucan', 'Atlapexco', 'Calnali', 'Cardonal',
        'Chilcuautla', 'Huautla', 'Huazalingo', 'Huehuetla', 'Huejutla de Reyes',
        'Ixmiquilpan', 'Jaltocán', 'Lolotla', 'Nicolás Flores', 'San Bartolo Tutotepec',
        'San Felipe Orizatlán', 'San Salvador', 'Santiago de Anaya', 'Tasquillo',
        'Tecozautla', 'Tenango de Doria', 'Tepehuacán de Guerrero', 'Tianguistengo',
        'Tlanchinol', 'Xochiatipan', 'Yahualica', 'Zimapán'
    ],
    'Con representación indígena' => [
        'Agua Blanca de Iturbide', 'Atotonilco el Grande', 'Chapulhuacán', 'El Arenal',
        'Emiliano Zapata', 'Huasca de Ocampo', 'Huichapan', 'Juárez Hidalgo', 'Metepec',
        'Metztitlán', 'Mixquiahuala de Juárez', 'Molango de Escamilla', 'Pacula',
        'Pachuca de Soto', 'Progreso de Obregón', 'Singuilucan', 'Tepeapulco',
        'Tepeji del Río de Ocampo', 'Tepetitlán', 'Tula de Allende',
        'Tulancingo de Bravo', 'Xochicoatlán', 'Zacualtipán de Ángeles'
    ],
    'Sin representación indígena' => [
        'Acatlán', 'Actopan', 'Ajacuba', 'Almoloya', 'Apan', 'Atitalaquia',
        'Atotonilco de Tula', 'Cuautepec de Hinojosa', 'Chapantongo', 'Eloxochitlán',
        'Epazoyucan', 'Francisco I. Madero', 'Jacala de Ledezma', 'La Misión',
        'Mineral del Chico', 'Mineral del Monte', 'Mineral de la Reforma',
        'Nopala de Villagrán', 'Omitlán de Juárez', 'Pisaflores',
        'San Agustín Metzquititlán', 'San Agustín Tlaxiaca',
        'Santiago Tulantepec de Lugo Guerrero', 'Tetepango', 'Tezontepec de Aldama',
        'Tizayuca', 'Tlahuelilpan', 'Tlahuiltepa', 'Tlanalapa', 'Tlaxcoapan',
        'Tolcayuca', 'Villa de Tezontepec', 'Zapotlán de Juárez', 'Zempoala'
    ]
];

$actuales = obtenerClasificacionesIndigenasMunicipales();
$vistos = [];
foreach ($esperadas as $categoria => $municipios) {
    foreach ($municipios as $municipio) {
        $clave = normalizarNombreMunicipio($municipio);
        if (isset($vistos[$clave]) || ($actuales[$clave] ?? null) !== $categoria) {
            fwrite(STDERR, 'Clasificación incorrecta o duplicada: ' . $municipio . PHP_EOL);
            exit(1);
        }
        $vistos[$clave] = true;
    }
}
if (count($vistos) !== 84 || count($actuales) !== 84) {
    fwrite(STDERR, "El catálogo no contiene exactamente 84 clasificaciones.\n");
    exit(1);
}
echo "84 clasificaciones correctas.\n";
