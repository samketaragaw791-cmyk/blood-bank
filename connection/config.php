<?php
$host="localhost";
$user="root";
$pass="";
$db_name="bloodbank";
mysql_connect($host,$user,$pass) or die("Connection error!".  mysql_error());
mysql_select_db($db_name) or die("Cann't find Database!". mysql_error());
?>

 