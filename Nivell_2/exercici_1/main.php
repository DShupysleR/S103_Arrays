<?php
/* Imagina que tens dues llistes de convidats(representats/es únicament per noms). Fes un programa que et retorni:

    La llista de convidats en comú entre les dues llistes.
    La mescla de la llista de convidats(sense repeticions).
    La llista de convidats exclusius de la primera llista.
    La llista de convidats exclusius de la segona llista.
*/

$list1 = ["David", "Dani", "Fanny", "Victoria", "Andrés"];
$list2 = ["David", "Júlia", "Ander", "Daniel", "Charo"];

$listCommon = [];
foreach ($list1 as $x) {
    if (in_array($x, $list2)) {
        array_push($listCommon, $x);
    }
}

var_dump($listCommon);

$listUnique = $list1;

foreach ($list2 as $x) {
    if (!in_array($x, $listUnique)) {
        array_push($listUnique, $x);
    }
}

var_dump($listUnique);

$listExcl1 = [];

foreach ($list1 as $x) {
    if (!in_array($x, $list2)) {
        array_push($listExcl1, $x);
    }
}

var_dump($listExcl1);

$listExcl2 = [];

foreach ($list2 as $x) {
    if (!in_array($x, $list1)) {
        array_push($listExcl2, $x);
    }
}

var_dump($listExcl2);
