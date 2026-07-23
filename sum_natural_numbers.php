<!-- Lab 4 - Q3) PHP Program to Calculate the Sum of N Natural Numbers. -->

<?php
    $num = 10;
    $sum = 0;
    for($i = 0; $i <= $num; $i++){
        $sum += $i;//$sum = $sum + $i;
    }
    echo "The Sum of Natural Number is: ",$sum;
?>
