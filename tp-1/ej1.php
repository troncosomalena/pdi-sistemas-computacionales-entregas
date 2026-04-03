<?php

function sumarRecursos(int $a, int $b): int {
    return $a + $b;
}

function tieneMasRecursos(int $a, int $b): bool {
    return $a > $b;
}

function lineaMayor(int $a, int $b): int {
    if (tieneMasRecursos($a, $b)) {
        return $a;
    } else {
        return $b;
    }
}

function existeLineaConRecursos(array $lineasDeProduccion, int $cantidad): bool {
    foreach ($lineasDeProduccion as $linea) {
        if ($linea == $cantidad) {
            return true;
        }
    }
    return false;
}

function lineaMaxima(array $lineasDeProduccion): int {
    $max = $lineasDeProduccion[0];

    foreach ($lineasDeProduccion as $linea) {
        $max = lineaMayor($max, $linea);
    }

    return $max;
}

function totalDeRecursos(array $lineasDeProduccion): int {
    $total = 0;

    foreach ($lineasDeProduccion as $linea) {
        $total = sumarRecursos($total, $linea);
    }

    return $total;
}

function produccionEnParalelo(int $cantidad, int $lineasDeProduccion): int {
    $resultado = 0;

    for ($i = 0; $i < $lineasDeProduccion; $i++) {
        $resultado = sumarRecursos($resultado, $cantidad);
    }

    return $resultado;
}

function produccionReplicada(int $base, int $nivel): int {
    $resultado = 1;

    for ($i = 0; $i < $nivel; $i++) {
        $resultado = produccionEnParalelo($resultado, $base);
    }

    return $resultado;
}

function lineasEnCrecimiento(array $lineasDeProduccion): array {
    $resultado = [];
    $resultado[] = $lineasDeProduccion[0];

    for ($i = 1; $i < count($lineasDeProduccion); $i++) {
        if ($lineasDeProduccion[$i] > $lineasDeProduccion[$i - 1]) {
            $resultado[] = $lineasDeProduccion[$i];
        }
    }

    return $resultado;
}

?>