<?php

function procesarEnCadena(int $x, int $ciclos, callable $proceso, int $valorInicial): int {
    $resultado = $valorInicial;

    for ($i = 0; $i < $ciclos; $i++) {
        $resultado = $proceso($resultado, $x);
    }

    return $resultado;
}

function produccionEnParaleloHOF(int $cantidad, int $lineasDeProduccion): int {
    return procesarEnCadena($cantidad, $lineasDeProduccion, "sumarRecursos", 0);
}

function produccionReplicadaHOF(int $base, int $nivel): int {
    return procesarEnCadena($base, $nivel, "produccionEnParalelo", 1);
}

?>