<?php

include 'connection/config.php';
$DID=$_POST['DID'];
$bt=$_POST['Blood_type'];
$su=$_POST['Small_unit'];
$cb=$_POST['Collected_by'];
$cd=$_POST['Coll_date'];

$query=(mysql_query("UPDATE collectblood SET  DID='$DID',Blood_type='$bt', 
Small_unit='$su',Collected_by='$cb',Coll_date='$cd' WHERE DID='$DID' "));
 
 if (!($query)){
echo "The collected blood updated successfully";
 }
else
echo "error update news"."".mysql_error();
?> 
 
  