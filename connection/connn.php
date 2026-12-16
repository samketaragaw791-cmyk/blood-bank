<?php
$host='localhost';
$user='root';
$pass='';
$conn=mysql_connect($host,$user,$pass);
if(!$conn){
die('could not connect:'.mysql_error());
}
mysql_select_db('hotel');
?>