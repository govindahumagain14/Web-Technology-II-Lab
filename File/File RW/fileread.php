<!--Lab 6 - Q2) PHP Program to demonstrate reading from file.
	(Write a PHP script to read "msg.txt" file to display file content, and file size.)-->
<?php
$myfile = fopen("msg.txt", "r") or die("Unable to open file!");
echo "File Content: ".fread($myfile,filesize("msg.txt"));
echo "<br>";
echo "File Size: ".filesize("msg.txt")." bytes";
echo "<br>";
fclose($myfile);
?>



