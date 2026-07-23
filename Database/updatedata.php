<?php

include "db_connect.php";

// SQL to update a record
$sql = "UPDATE student SET lastname='Dc' WHERE id=2";

if ($conn->query($sql) === TRUE) {
  echo "Record updated successfully";
} else {
  echo "Error updating record: " . $conn->error;
}

$conn->close();
?>