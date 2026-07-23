<?php

  include "db_connect.php"; 

  $sql = "INSERT INTO student (firstname, lastname, email) VALUES
  ('Ram', 'Nepal', 'rn@example.com'),
  ('Hari', 'Pk', 'hp@example.com'),
  ('Shyam', 'Kc', 'sk@example.com')";

  if ($conn->multi_query($sql) === TRUE) {
    echo "New records inserted successfully";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }

  $conn->close();
?>