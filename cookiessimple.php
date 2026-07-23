<?php
    //set cookies
    setcookie("username","gov",time() + 3600, "/"); // Expires in 1 hour
    setcookie("msg","hello",time() + 86400, "/"); // Expires in 1 days
    setcookie("item","coke",time() + (86400) * 2, "/"); // Expires in 2 days 

    //Accessing cookies values
    echo "Username is " . $_COOKIE["username"];
    /*foreach($_COOKIE as $key => $value){
        echo "$key = $value" ."<br>";//echo "{$key} = {$value} <br>";
    }*/
    
    //Checking Whether a Cookie Is Set Or Not
    if (isset($_COOKIE["username"]))
    {
        echo "Username is " . $_COOKIE["username"];
    }
    else
    {
        echo "No User Found.";
    }

    //delete cookies
    //setcookie("username","gov",time() - 0, "/");
    //setcookie("msg","hello",time() - 86400, "/");

?>