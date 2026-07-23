<!--Lab 4 - Q4) PHP Program to Find Factorial of a Number.-->
<?php
    $num = 5;
    $fact = 1;
    for($i = 1; $i <= $num; $i++){
    //for ($i = $num; $i >= 1; $i--){
        $fact *= $i; //$fact = $fact * $i;
    }
    echo "Factorial of $num ($num!) is: ".$fact;
?>