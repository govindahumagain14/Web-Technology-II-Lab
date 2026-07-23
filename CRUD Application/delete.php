<?php
    require_once "db_connect.php";

    $id = $_GET["id"];
    
    $sql = "DELETE FROM users where id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    }
    
?>