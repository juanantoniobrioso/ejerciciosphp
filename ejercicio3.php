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
// En el primer punto declaramos la variable y hacemos un condicional donde si la variable es 0,
//  se muestre que el número es 0. Si no es 0, comprobará si es mayor que 0 y mostrará que es positivo,
//  si no cumple ninguna de esas 2 condiciones, entonces el número es menor que 0 y mostrará que es negativo
echo "--------------------------Punto 1--------------------------";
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
// Usando la función for() donde primero se declara la variable, luego se pone hasta donde puede llegar y 
// por último cuanto incrementa, siendo en este caso 1. El bucle hará que imprima la variable y cada vez que la imprima
// se sumará 1, hasta que llegue al límite que es 10, que es donde parará el bucle
echo "--------------------------Punto 2--------------------------";
echo "</br></br>";
for($i=1;$i<11;$i++){
    echo $i;
    echo "</br></br>";
}
//3
echo "--------------------------Punto 3--------------------------";
echo "</br></br>";
//La suma de 1+2+3+4... hasta 100 se puede obtener con la fórmula (N[N+1])/2 realizada por Gauss donde N es el último número, siendo 100 en este caso
// Nos da que (100[100+1]/2) es igual a 5050
$num = 0;
$i = 1;
//Aquí usaremos un número normal y el número auxiliar, donde el número se sumará al auxiliar y este se incrementará en cada bucle.
//Así conseguirémos el número 5050
while($i<=100){
    $num = $num + $i;
    $i++;
}
echo $num;
echo "</br></br>";

//4 Creamos una variable con un número del 1 al 7 y una función switch() donde cada número es un día de la semana.
// Si se pone un número que no sea el 1, 2, 3, 4, 5, 6 o 7; o se pone un carácter no numérico, se indicará que no existe
echo "--------------------------Punto 4--------------------------";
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
// Creamos un array con 3 nombres, y gracias a la función foreach() creamos la variable $nombre en base a la variable $nombres
// Así podemos mostrar por pantalla cada nombre del array individualmente
echo "--------------------------Punto 5--------------------------";
echo "</br></br>";

$nombres = ["Juan", "Carlos", "Miguel"];
foreach($nombres as $nombre){
    echo $nombre;
    echo "</br></br>";
}
?>