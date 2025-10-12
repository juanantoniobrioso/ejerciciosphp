<?php
/*
○ Declare una variable llamada $nombre y asígnale tu nombre.
○ Imprima un saludo utilizando la función echo como: "Hola, mi nombre
es [tu nombre]".
○ Usa comentarios para explicar cada línea de tu código.
○ Define una constante llamada PI con el valor 3.1416 y muestra su valor en
pantalla.
○ Prueba con dos variables cuyos nombres solo difieran en mayúsculas y
demuestra que PHP es sensible a mayúsculas y minúsculas.
*/

//1 Declaramos la variable $nombre que contiene "Juan Antonio"
$nombre ="Juan Antonio";
//2 Mostramos en pantalla el mensaje "Hola mi nombre es" seguido de la variable $nombre
echo "Hola, mi nombre es $nombre";
//3 Declaramos la constante $pi que contiene el número 3.1416 y lo mostramos en pantalla
define("pi", 3.1416);
echo pi;
//4 Creamos 2 variables iguales pero con mayusculas y minusculas cada uno
$mayusculas = "PALABRA";
$minusculas = "palabra";
echo "$mayusculas $minusculas";
?>