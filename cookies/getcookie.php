<?php
    if (isset($_COOKIE["name"]) || isset($_COOKIE["age"]))
        echo "Cookie: name => " . $_COOKIE["name"]. "<br>";
        echo "Cookie: age => " . $_COOKIE["age"]. "<br>";
?>