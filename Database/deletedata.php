<?php

  include "db_connect.php";
  // SQL to delete a record
  $sql = "DELETE FROM student WHERE id=3";

  if ($conn->query($sql) === TRUE) {
    echo "Record deleted successfully";
  } else {
    echo "Error deleting record: " . $conn->error;
  }

  $conn->close();
?>