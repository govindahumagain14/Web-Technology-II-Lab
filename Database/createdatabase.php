<?php

    include "connect.php";

    // Create database
    $sql = "CREATE DATABASE kitdb";
    if ($conn->query($sql) === TRUE) {
        echo "Database created successfully";
    } else {
        echo "Error creating database: " . $conn->error;
    }

    // Close connection
    $conn->close();
?>