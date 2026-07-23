<!--Lab 4 - Q5) PHP Program to Create and loop through indexed array.-->
<?php
    $arr = array(10, 12, 15, 20, 22);
    //$arr = array("Gov", "Hum", "Abc", "Xyz");
    //$arr = array("Gov", 35, "Hum", 25, "Xyz");
    echo"Loop Through using for loop - ";
    for($i = 0; $i < count($arr); $i++){
        echo $arr[$i]." ";
    }
    echo "<br>";
    echo "Loop Through using foreach loop - ";
    foreach($arr as $x){
        echo $x." ";
    }
?>