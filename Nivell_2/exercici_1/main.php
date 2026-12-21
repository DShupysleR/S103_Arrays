<?php
/* Imagina que tens dues llistes de convidats(representats/es únicament per noms). Fes un programa que et retorni:

    La llista de convidats en comú entre les dues llistes.
    La mescla de la llista de convidats(sense repeticions).
    La llista de convidats exclusius de la primera llista.
    La llista de convidats exclusius de la segona llista.
*/

$list1 = ["David", "Dani", "Fanny", "Victoria", "Andrés"];
$list2 = ["David", "Júlia", "Ander", "Daniel", "Charo"];

/*  1 La llista de convidats en comú entre les dues llistes.
    Paso 0: Crear lista Comun
    Paso 1: Recorrer lista 1
    Paso 2: Para cada elemento de la lista 1, mirar si esta dentro de la lista 2 (in_array)
    Paso 3: Si true, meter ese elemento en lista comun
*/

$listCommon = [];
foreach ($list1 as $x) {
    if (in_array($x, $list2)) {
        array_push($listCommon, $x);
    }
}

var_dump($listCommon);


/*  2 La mescla de la llista de convidats(sense repeticions).
    Paso 1: Crear lista unica = lista 1
    Paso 2: Meter toda la lista 1 en lista unica
    Paso 3: Recorrer lista 2
    Paso 4: Para cada elemento, comprobar si esta en lista unica.
    Paso 5: Si false, meter en lista unica.
*/

$listUnique = $list1;

foreach ($list2 as $x) {
    if (!in_array($x, $listUnique)) {
        array_push($listUnique, $x);
    }
}

var_dump($listUnique);

// 3 La llista de convidats exclusius de la primera llista.

$listExcl1 = [];

foreach ($list1 as $x) {
    if (!in_array($x, $list2)) {
        array_push($listExcl1, $x);
    }
}

var_dump($listExcl1);

// 4

$listExcl2 = [];

foreach ($list2 as $x) {
    if (!in_array($x, $list1)) {
        array_push($listExcl2, $x);
    }
}

var_dump($listExcl2);
