<?php
/*
○ Utilice una estructura condicional if-else para verificar si un número es
positivo, negativo o cero.
○ Utilice un bucle for para imprimir los números del 1 al 10.
○ Utilice un bucle while que sume los números del 1 al 100 y muestre el
resultado.
○ Utilice switch para mostrar el día de la semana basado en un número (1-7).
○ Cree un array de nombres y use foreach para imprimir cada nombre.
*/

//1
echo "--------------------------Ejercicio 1--------------------------";
echo "</br></br>";
$num = 0;
if($num==0){
    echo "El número es 0";
}elseif($num>0){
    echo "El número es positivo";
}else{
    echo "El número es negativo";
}
echo "</br></br>";

//2
echo "--------------------------Ejercicio 2--------------------------";
echo "</br></br>";
for($i=1;$i<11;$i++){
    echo $i;
    echo "</br></br>";
}
//3
echo "--------------------------Ejercicio 3--------------------------";
echo "</br></br>";
//La suma de 1+2+3+4... hasta 100 se puede obtener con la fórmula (N[N+1])/2 donde N es el último número, siendo 100 en este caso
// Nos da que (100[100+1]/2) es igual a 5050
$num = 0;
$i = 1;
while($i<=100){
    $num = $num + $i;
    $i++;
}
echo $num;
//DA EL RESULTADO ESPERADO, PERO ALGO NO ME CUADRA, MIRARLO BIEN LUEGO O PREGUNTAR A XAVI

echo "</br></br>";

//4
echo "--------------------------Ejercicio 4--------------------------";
echo "</br></br>";
$dia = 3;

switch($dia){
    case 1:
        echo "Hoy es lunes";
        break;
    case 2:
        echo "Hoy es martes";
        break;
    case 3:
        echo "Hoy es miércoles";
        break;
    case 4:
        echo "Hoy es jueves";
        break;
    case 5:
        echo "Hoy es viernes";
        break;
    case 6:
        echo "Hoy es sábado";
        break;
    case 7:
        echo "Hoy es domingo";
        break;
    default:
        echo "No existe ese día";
}

echo "</br></br>";

//5
echo "--------------------------Ejercicio 5--------------------------";
echo "</br></br>";

$nombres = ["Juan", "Carlos", "Miguel"];
foreach($nombres as $nombre){
    echo $nombre;
    echo "</br></br>";
}
?>