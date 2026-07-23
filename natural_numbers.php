<!-- Lab 4 - Q1) PHP Program To Print N Natural Numbers using for loop, while loop and do-while loop.-->
 <?php
    $num = 10;
    echo "Naural Numbers using for Loop - ";
    for($i=0; $i<=$num; $i++){
        echo $i." ";
    }
    echo "<br>";

    echo "Naural Numbers using while Loop - ";
    $i = 0;
    while($i<=$num){
        echo $i." ";
        $i++;
    }
    echo "<br>";
    echo "Naural Numbers using do-while Loop - ";
    $i = 0;
    do{
        echo $i." ";
        $i++;
    }while($i<=$num)
 ?>