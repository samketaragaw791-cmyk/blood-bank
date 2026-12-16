 
<?php
include 'connection/config.php';
   if(isset($_POST['save']))
		{
			$emailaddress = $_POST['email'];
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
			
            $update_query = mysql_query("update account,user set account.Password='$New_password',user.Password where account.EmailAddress='$emailaddress' 
			and user.EmailAddress='$emailaddress'");
            //$retval = mysql_query($update_query);
			//if($update_query ) {
    //==========================================================
	//            Sent email when the password is reset 
    //==========================================================


     //$mailto=$emailaddress;
    $mailSub="Your new password is".$New_password;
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
	   echo '<script type="text/javascript">alert("New password is sent to your Email! ");window.location=\'login.php\';</script>';
	}
		}
	
         
		 ?>