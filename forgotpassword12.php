 
<?php
include 'connection/config.php';
   if(isset($_POST['save']))
		{
			$emailaddress = $_POST['email'];
			$query = mysql_query("select * from account where EmailAddress='$emailaddress'");
			if(!$query ) {
				echo '<script type="text/javascript">alert("Sorry! Your selected email does not exist! ");window.location=\'login.php\';</script>';	
		}
				else
		{
		
		function generateRandomString($length = 3) 
			{
				$characters = '0123456789';
				$charactersLength = strlen($characters);
				$randomString = '';
				for ($i = 0; $i < $length; $i++) {
					$randomString .= $characters[rand(0, $charactersLength - 1)];
					$randomString = $randomString.$characters[rand(0, $charactersLength - 1)];
				}
				return $randomString;
			}

			$New_password = generateRandomString();
			 
    //==========================================================
	//            Sent email when the password is reset 
    //==========================================================

    $mailSub="Your new password is" .$New_password;
	$emailBody="Password reset";
   require 'PHPMailer-master/PHPMailerAutoload.php';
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
   $mail ->Subject = $emailBody;
   $mail ->Body = $mailSub;
   $mail ->AddAddress($emailaddress);
   if(!$mail->Send())
   {
       
	   echo '<script type="text/javascript">alert("Mail Not Sent! ");window.location=\'login.php\';</script>';
   }
   else
   {  
           $new=md5($New_password);
			
            $update_query = mysql_query("update account set Password='$new' where EmailAddress='$emailaddress'");
			if($update_query ) {
	   echo '<script type="text/javascript">alert("New password is sent to your Email! ");window.location=\'login.php\';</script>';
	}
	
		}
	
		}
		}
		 ?>