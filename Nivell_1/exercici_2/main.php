<?php
/* Fes un programa que tingui un array indexat de 6 elements i després:

    Mostri per pantalla la mida de l’array anterior.
    Elimini un element de l’array anterior. Comprova que els índexs/claus de l'array estiguin normalitzats(s’han de reorganitzar els seus índexs perquè no hi hagin salts entre índexs).
    Mostri per última vegada la mida de l’array i el seu contingut.
*/

$diskworld = array("Wizards", "Witches", "Guards", "Death", "Moist", "Independents");
    echo "The size of the array is " . count($diskworld) . PHP_EOL;
array_pop($diskworld);
    echo "Pop!" . PHP_EOL;
    echo "The new size of the array is " . count($diskworld) . PHP_EOL;
    print_r($diskworld) . PHP_EOL;