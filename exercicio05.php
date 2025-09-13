<?php

function quadrado($n){
    return $n * $n;
}

function mostrarQuadrado($n){
    $resultado = quadrado($n);
    echo "O resultado da raiz quadrada de $n é $resultado";

}

mostrarQuadrado(4);
?>