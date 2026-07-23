<!--Lab 6 - Q1) PHP Program to demonstrate writing to file.
	(Write a PHP script to create a text file named "msg.txt" and write "Welcome to PHP Lab." in it. )-->
<?php
    $myfile = fopen("msg.txt", "w") or die("Unable to open file!");
    $txt = "Welcome to PHP Lab.";
    fwrite($myfile, $txt);
    fclose($myfile);
?>
