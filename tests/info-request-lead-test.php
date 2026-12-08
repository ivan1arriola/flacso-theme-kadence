<?php
/** La frase del formulario no promete costos sin preinscripción abierta ni datos que no existen. */
declare(strict_types=1);

define('ABSPATH', dirname(__DIR__) . '/');
require dirname(__DIR__) . '/inc/academic-public-model.php';

$cases = [
    [[true, 'la Maestría en Género', true, true, true], 'Te enviamos a tu correo los costos, las formas de pago, el plan de estudios y las fechas de la Maestría en Género.'],
    [[true, 'el Diploma en Género', true, false, false], 'Te enviamos a tu correo los costos y las formas de pago del Diploma en Género.'],
    [[true, '«Otro»', false, false, false], 'Te enviamos a tu correo la información de «Otro».'],
    [[false, 'el Diploma en Género', true, true, true], 'Las preinscripciones no están abiertas por el momento. Podés dejarnos tus datos.'],
];
foreach ($cases as [$args, $expected]) {
    $actual = flacso_theme_info_request_lead(...$args);
    if ($actual !== $expected) {
        fwrite(STDERR, "FAIL frase del formulario: {$actual}\n");
        exit(1);
    }
}
echo "OK info request lead\n";
