<?php
/* Crea una funció que rebi com a paràmetres un array de paraules i un caràcter. La funció ens retorna true si totes les paraules de l’array tenen el caràcter passat com a segon paràmetre.

Per exemple:

Si tenim [“hola”, “Php”, “Html”] retornarà true si preguntem per “h” però fals si preguntem per “l”.
*/

function test($array, $char) {
    foreach ($array as $x) {
        $arr2 = str_split($x);
        if (in_array($char, $arr2)) {
            return true;
        } else {
            return false;
        }
    }
};

$testArray1 = array("hola", "Php", "Html");
$testChar1 = "h";
$testChar2 = "l";

var_dump(test($testArray1, $testChar1));
var_dump(test($testArray1, $testChar2));


// Primer paso: Pedir dos parametros, el array y el caracter "function ($array, $char) {}"
// Segundo paso: Para cada palabra, dividirla en caracteres (guardarlo en un array)
// Tercer paso: comprobar que el $char introducido coincide con uno de los caracteres de cada palabra (array)
// Cuarto paso: si $char esta en todos los arrays, dar true

