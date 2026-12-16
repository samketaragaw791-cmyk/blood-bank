<?php
include 'connection/config.php';
 if(isset($_POST['save'])or die(mysql_error())){
  // $url=$_POST['urlc'];
   $email=$_POST['email'];
 
   $resetSql=  mysql_query("SELECT * FROM `account` WHERE `EmailAddress`='$email'");
   
   $count=  mysql_num_rows($resetSql);
   if($count>0){
       $newpassword=  rand(100000, 999999);
	   $newpass=md5($newpassword);
       $from="bloodbank@gmail.com";
       
       if($resetData=  mysql_fetch_assoc($resetSql)){
           $to=$resetData['EmailAddress'];
       }
       $subject="Password Reset Request";
       $message="Your new password is ".$newpassword;
       $headers="From: ".$from;
       mail($to,$subject,$message,$headers);
       mysql_query("UPDATE `account` SET `Password`='$newpass' WHERE `EmailAddress`='$email'");
//       ------------------------------------
	   // header('Location:'.$url.'');
		require 'PHPMailer/PHPMailerAutoload.php';
   $mail = new PHPMailer();
   $mail ->IsSmtp();
   $mail ->SMTPDebug = 0;
   $mail ->SMTPAuth = true;
   $mail ->SMTPSecure = 'ssl';
   $mail ->Host = "smtp.gmail.com";
   $mail ->Port = 465; // or 587
   $mail ->IsHTML(true);
   $mail ->Username = "rede401@gmail.com";
   $mail ->Password = "0929385921";
   $mail ->SetFrom("rede401@gmail.com");
   $mail ->Subject = $subject;
   $mail ->Body = $message;
   $mail ->AddAddress($to);

   if(!$mail->Send())
   {
	   echo "<script>alert('Your new password was not sent !')</script>";
	   echo"".$mail->ErrorInfo;
   }
   else
   {
       echo "<script>alert('Your new password was sent by this email address! open yor gmail account and recover it !')</script>";
       echo "<script>window.location='login.php';</script>"; 
   }
		
   }  else {
       echo "<script>alert('There is no an account with the Email you provided!')</script>";
       echo "<script>window.location='login.php';</script>"; 
   }
  
        
}
?>
