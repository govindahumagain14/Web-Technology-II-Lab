<!--Lab 2 - Q5) PHP Program to Demonstrate Variables and Datatypes.-->
<!DOCTYPE html>
<html>
<body>
    <?php
        $x = 5;
        $y = 6;
        $z = "Gov";
        echo $x;
        echo "<br>";
        echo $z;
        echo "<br>";
        echo $x+$y;
        $txt = "Cricket";
        echo "<br>I love $txt!<br>";
        //Use var_dump() to return the datatype of variable
        var_dump(5);
        var_dump("Gov");
        var_dump(3.14);
        var_dump(true);
        var_dump([2, 3, 56]);
        var_dump(NULL);
    ?>
</body>
</html>