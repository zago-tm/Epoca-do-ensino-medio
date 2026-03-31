<?php
$N1=$_POST['n1'];
$N2=$_POST['n2'];
$N3=$_POST['n3'];
$N4=$_POST['n4'];
$m=($N1+$N2+$N3+$N4)/4;

echo "A media é: $m <br>";

if($N1>$N2 && $N1>$N3 && $N1>$N4){
    echo "E o maior valor é: $N1";
}
else if($N2>$N1 && $N2>$N3 && $N2>$N4){
    echo "E o maior valor é: $N2";
}
else if($N3>$N1 && $N3>$N2 && $N3>$N4){
    echo "E o maior valor é: $N3";
}
else{
    echo "E o maior valor é: $N4";
} 
?>