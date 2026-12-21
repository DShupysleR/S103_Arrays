<?php

/* Crea un programa que llisti les notes dels/les alumnes d’una classe. Per això haurem d’utilitzar un array associatiu on la clau serà el nom de cada alumne. Cada alumne tindrà 5 notes (valorades del 0 al 10).

A més, crea una funció que, donades les notes de tots els/les alumnes, ens mostri tant la mitjana de la nota de cada alumne, com la nota mitjana de la classe sencera.
*/

// Estructura -> $grades = ["Nom (key)" => (arrayNotes)[1, 2, 3, 4, 5]]
$studentGradesArray = [
    "David" => [10, 10, 10, 10, 10], 
    "Dani" => [9, 8, 9, 7.5, 9], 
    "Andrés" => [5, 6, 7, 5, 6.5], 
    "Fanny" => [6.5, 7, 8, 7, 9.5], 
    "Victoria" => [10, 3.5, 0, 7, 8]
    ];

print_r($studentGradesArray);

function averages($studentGrades) {
    $averageClassArray = [];
    foreach ($studentGrades as $studentName=>$studentGrade) {
        $averagePerStudent = array_sum($studentGrade) / count($studentGrade);

        echo "La mitjana de l'estudiant $studentName és de $averagePerStudent" . PHP_EOL;
        array_push($averageClassArray, $averagePerStudent);
        
    }
    $averageClass = array_sum($averageClassArray) / count ($averageClassArray) . PHP_EOL;
    echo "La mitjana de la classe és de $averageClass" . PHP_EOL;
}

averages($studentGradesArray) . PHP_EOL;



