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
// El entero es un número que no tiene decimales, el flotante es un número con decimales
// La cadena son una serie de caracteres uno detrás de otro y el booleano es un valor true o false
// Con el var_dump de cada variable nos mostrará en pantalla la variable y su tipo, coincidiendo con el tipo que deberían ser
$entero = 2;
$flotante = 4.5;
$cadena = "Hola";
$booleano = true;
var_dump($entero);
var_dump($flotante);
var_dump($cadena);
var_dump($booleano);

echo "</br></br>";
//2
// Un array asociativo contiene una clave con un valor asociado, siendo en este ejemplo nombre la clave y Juan el valor de esa clave
$persona = ["Nombre" => "Juan", "Edad" => 19, "Ciudad" => "Sevilla"];
//3
// Una constante es una variable que no cambia nunca, en este caso cada vez que mostremos NOMBRE_CURSO, se mostrará su valor "Programación PHP"
define("NOMBRE_CURSO", "Programación PHP");
echo NOMBRE_CURSO;

echo "</br></br>";
//4 
// Usamos un foreach para sumar los números del array
// no hace falta pasarlos a números porque como no hemos puesto comillas, php asume que son números enteros
$numeros = [1, 2, 3];
$suma = 0;
// La variable suma es una variable auxiliar que acumula los numeros sumados
foreach($numeros as $numero){
    $suma += $numero;
}
echo $suma;

echo "</br></br>";
//5
// Cuando un valor es null, normalmente está vacío. Para comprobarlo mostraremos en pantalla si esta variable es nula
// Con la función is_null(), si es nulo mostrará 1 y si no, no mostrará nada
$nulo = null;

echo is_null($nulo);
//Nos muestra en pantalla 1, lo que significa que sí es nulo
?>