<!--Lab 4 - Q6) PHP Program to Create and loop through associative array.-->
<?php
    $car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);
    echo "Loop Through using foreach loop <br> ";
    foreach ($car as $x => $y) {
        //echo "$x: $y <br>";
        echo "car[" . $x . "] => " . $y . "<br>";
    }
?>
