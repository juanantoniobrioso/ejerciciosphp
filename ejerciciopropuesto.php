<?php
/*
1. Crea un array de 5 elementos (puede ser de frutas, nombres o números).
2. Recorre el array con un bucle foreach y muestra cada valor.
3. Modifica uno de los elementos del array y vuelve a mostrar el array.
4. Cuenta el número de elementos en el array.
5. Crea un segundo array con otros 3 elementos y únelos al primero.
6. Elimina un elemento del array combinado.
7. Convierte el array final en una cadena de texto usando implode() y muéstralo en
pantalla.
*/

//1
$numeros = [54, 89, 24, 67, 41];
//2
echo "---------------------Ejercicio 1 y 2---------------------";
echo "</br></br>";
foreach($numeros as $numero){
    echo $numero;
    echo "</br></br>";
}
//3
echo "---------------------Ejercicio 3---------------------";
echo "</br></br>";
$numeros[1]=99;
foreach($numeros as $numero){
    echo $numero;
    echo "</br></br>";
}
//4
echo "---------------------Ejercicio 4---------------------";
echo "</br></br>";
echo count($numeros);
echo "</br></br>"; 
//5
echo "---------------------Ejercicio 5---------------------";
echo "</br></br>";
$letras = ["a", "b", "z"];
$letrasnumeros = array_merge($numeros, $letras);
print_r($letrasnumeros);
echo "</br></br>";
//6
echo "---------------------Ejercicio 6---------------------";
echo "</br></br>";
unset($letrasnumeros[3]);
print_r($letrasnumeros);
echo "</br></br>";
//7
echo "---------------------Ejercicio 7---------------------";
echo "</br></br>";
$letrasnumerosString = implode(",", $letrasnumeros);
echo $letrasnumerosString; 
?>
