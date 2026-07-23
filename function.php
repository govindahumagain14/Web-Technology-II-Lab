<!--Lab 4 - Q7) PHP Program to create and call a function to echo "Hello PHP Programmer".-->
<?php
    //function without parameter/argument
    function greet(){
        echo "Hello PHP Programmer";
    }

    greet(); //function call

    echo "<br>";

    //function with parameter/argument
    function greet1($msg){
        echo $msg;
    }

    greet1("Hello PHP Programmer"); //function call
?>