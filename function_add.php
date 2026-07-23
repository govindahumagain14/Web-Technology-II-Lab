<!-- Lab 4 - Q8) PHP Program to add two numbers using function. -->
<?php
    //function without parameter/argument
    function add(){
        $num1 = 5;
        $num2 = 10;
        $sum = $num1 + $num2;
        echo "Addition : $num1 + $num2 = $sum";
    }
    add();//function call

    echo "<br>";
    //function with parameter/argument
    function add1($num1, $num2){
        return $num1 + $num2;
    }
    $sum = add1(10, 5);//function call
    echo "Addition = $sum";

?>