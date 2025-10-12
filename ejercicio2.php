<?php
/*
○ Define variables de distintos tipos: un entero, un flotante, una cadena y un
booleano. Luego imprime el valor y tipo de cada variable utilizando la función
var_dump().
○ Crea un array asociativo que contenga información de una persona (nombre,
edad, ciudad).
○ Define una constante llamada NOMBRE_CURSO con el valor "Programación
PHP" y muestra su valor en pantalla.
○ Crea una función que reciba un array de números y devuelva la suma de
todos sus elementos. Llámala con un array de ejemplo y muestra el
resultado.
○ Declara una variable con el valor null y utiliza la función is_null() para
verificar si la variable tiene valor null.
*/

//1
$entero = 2;
$flotante = 4.5;
$cadena = "Hola";
$booleano = true;
var_dump($entero);
var_dump($flotante);
var_dump($cadena);
var_dump($booleano);
//2
$persona = ["Nombre" => "Juan", "Edad" => 19, "Ciudad" => "Sevilla"];
//3
define("NOMBRE_CURSO", "Programación PHP");
echo NOMBRE_CURSO;
//4 Usamos un foreach para sumar 
$numeros = [1, 2, 3];
$suma = 0;

foreach($numeros as $numero){
    $suma += $numero;
}
echo $suma;
//5
$nulo = null;

echo is_null($nulo);
//Nos muestra en pantalla 1, lo que significa que sí es nulo
?>