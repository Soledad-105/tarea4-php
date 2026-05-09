<?php

echo "<h3>1. Números del 1 al 100</h3>";

for ($i=1; $i < 101 ; $i++) {
  echo $i . "<br>";
}

echo "<br>";
echo "<h3>2. Números del 100 al 1</h3>";

for($i = 101; $i >= 1; $i--){
  echo $i . "<br>";
}

echo "<br>";

echo "<h3>3. Números pares del 1 al 100</h3>";

$i = 2;
while ($i < 101) {
 echo $i . "<br>";
  $i = $i+2;
}
echo "<br>";

echo "<h3>4. Números impares del 1 al 100</h3>";

$i = 1;
while ($i < 101) {
  echo $i . "<br>";
  $i = $i+2;

}

echo "<br>";

echo "<h3>5. Suma de los números del 1 al 20</h3>";

$suma = 0;

for($i = 1; $i < 20; $i++){
    $suma = $suma + $i;
}
echo "La suma es: " . $suma;

echo "<br>";

echo "<h3>6. Suma de números pares del 1 al 20</h3>";

$i = 1;
$sumaPares = 0;

while($i <= 20){

    if($i % 2 == 0){
        $sumaPares = $sumaPares + $i;
    }

    $i++;
}

echo "La suma de pares es: " . $sumaPares;




 ?>
