<?php
/* Crea una funció que rebi com a paràmetres un array de words i un caràcter. La funció ens retorna true si totes les words de l’array tenen el caràcter passat com a segon paràmetre.

Per exemple:

Si tenim [“hola”, “Php”, “Html”] retornarà true si preguntem per “h” però fals si preguntem per “l”.
*/

// Primer paso: Pedir dos parametros, el array y el caracter "function ($array, $char) {}"
// Segundo paso: Para cada palabra, dividirla en caracteres (guardarlo en un array)
// Tercer paso: comprobar que el $char introducido coincide con uno de los caracteres de cada palabra (array)
// Cuarto paso: si $char esta en todos los arrays, dar true

function charCheck(array $words, string $char): bool
{
    foreach ($words as $word) {
        if (mb_stripos($word, $char) === false) {
            return false;
        }
    }
    return true;
}

$test = ["hola", "Php", "Html"];

var_dump(charCheck($test, "h"));
var_dump(charCheck($test, "l"));