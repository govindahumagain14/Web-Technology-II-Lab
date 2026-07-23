<?php
  include "db_connect.php";

  $sql = "INSERT INTO student (firstname, lastname, email)
  VALUES ('Govinda', 'Humagain', 'gh@example.com')";

  if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }

  $conn->close();
?>
