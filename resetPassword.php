<?php
include 'connection/config.php';
if(isset($_POST['save'])or die(mysql_error())){
   $url=$_POST['urlc'];
   $un=$_POST['email'];
 
   $resetSql=  mysql_query("SELECT * FROM `user` WHERE `Username`='$un'");
   
   $count=  mysql_num_rows($resetSql);
   if($count>0){
       $newpassword=  rand(100000, 999999);
	   $newpass=md5($newpassword);
       $from="yeshambelasmare665@gmail.com";
       
       if($resetData=  mysql_fetch_assoc($resetSql)){
           $to=$resetData['Username'];
       }
       $subject="Password Reset Request";
       $message="Your new password is ".$newpassword;
       $headers="From: ".$from;
       mail($to,$subject,$message,$headers);
       mysql_query("UPDATE `user` SET `Password`='$newpass' WHERE `Username`='$un'");
	   mysql_query("UPDATE `account` SET `Password`='$newpass' WHERE `Username`='$un'");
//       ------------------------------------
       $handle=  fopen("Forgoten password/".$to.".txt", "w");
       fwrite($handle, "To: ".$to."\n");
       fwrite($handle, "Subject: ".$subject."\n");
       fwrite($handle, "Message: ".$message."\n");
       fwrite($handle, "From: ".$from."\n");
       fwrite($handle, "Header: ".$headers."\n");
	    header('Location:'.$url.'');
		
   }  else {
       echo "<script>alert('There is no an account with the id you provided!')</script>";
       echo "<script>window.location='index.php';</script>"; 
   }
  
        
}
?>
