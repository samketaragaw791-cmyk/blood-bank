<?php
include 'connection/config.php';

if(isset($_POST['save'])){
    
    $headline=$_POST['headline'];
    $date=$_POST['date'];
  $news=$_POST['detail'];
  
  $Query="INSERT INTO `news`(`Headline`,`News`, `Date`) VALUES ('$headline','$news','$date')";  
  $ExQuery=  mysql_query($Query) or die('Unable to add news!'.mysql_error());
  echo "<script>window.location='addnews.php';</script>"; 
}

?>
