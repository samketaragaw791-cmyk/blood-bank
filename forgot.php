<?php
     include('userheader.html');
	 include('config.php');
?>
<html>
    <head>
      <meta charset = "utf-8">
	  <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
     <link rel="stylesheet" type="text/css" href="style.css" >
	 
    <!-- Basic Page Needs
    ================================================== -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <title>Airline Ticket Reservation</title>

    <!-- Mobile Specific Metas
    ================================================== -->
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- CSS
    ================================================== -->       
    <!-- Bootstrap css file-->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- preloader -->
    <link rel="stylesheet" href="css/queryLoader.css" type="text/css" />
    <!-- Main structure css file -->
    <link href="css/style.css" rel="stylesheet">	
	  <script language="javascript">
  function check()
  {
   if(document.getElementById("flightnumber").value == "")
   {
    alert("please Enter Flight number !!");
    document.getElementById("flightnumber").focus();
    return false;
   }
        else if(document.getElementById("date").value =="")
   {
    alert('Please Enter the date !!');
    document.getElementById("date").focus();
    return false;
   }
   else{
	 alert('Deleted data successfully !!');  
   }
   return true;
   }
   </script>
  </head>

	 <div class="well well-sm"><h2 style="margin-left:30%;">Reset password</h2></div>
   <body class ="body">
       <div class="col-sm-offset-2 col-sm-9">	
       <form class="form-horizontal" method="POST" role="form">
		  <div class="form-group">
		    <label class="control-label col-sm-2" for="email">Email Address</label>
			<div class="col-sm-3">
			  <input type="email" class="form-control" name="emailaddress" value="" id="emailaddress" placeholder="Enter your Email" required>
			</div>
			 <div class="col-sm-2" style="margin-left:1%">
			  <button type="submit" name="reset" class="btn " >&nbsp; &nbsp; Reset &nbsp; &nbsp;</button>
		  </div>
			</div>
		</form>
	   </div>



<?php
   if(isset($_POST['reset']))
		{
			$emailaddress = $_POST['emailaddress'];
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
			
            $update_query = mysql_query("update create_account set password='$New_password' where email='$emailaddress'");
            $retval = mysql_query( $update_query, $conn );
			if($retval ) {
    //==========================================================
	//            Sent email when the password is reset 
    //==========================================================


     $mailto=$emailaddress;
    $mailSub="Your new password";
	 //@$mailto=$_REQUEST['key']; 
    //$mailto = $_POST['Email'];
	//$b=sizeof($mailto);
	//$i1=0;$i2=0;
	//for($i1;$i1<$b; $i1++){
		//for($i2;$i2<$b;$i2++){
        //if($i2<$i1){
        // continue;
         // }	  
	define("PROJECT_HOME","http://localhost/plane/index");
	$emailBody = "<div>" .$mailto . ",<br><br>
	<p>new password is=".$New_password."</p>
	<a href='" . PROJECT_HOME . "/ManageWalkin.php?name=" . $mailto . "'>" . 
	PROJECT_HOME . "ManageWalkin.php?name=" .$mailto . "</a><br><br></p>Regards,<br> Admin.</div>";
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
   $mail ->Subject = $mailSub;
   $mail ->Body = $emailBody;
   $mail ->AddAddress($mailto);
   if(!$mail->Send())
   {
       
	   echo '<script type="text/javascript">alert("Mail Not Sent! ");window.location=\'forgot.php\';</script>';
   }
   else
   {
       
	   echo '<script type="text/javascript">alert("New password is sent to your Email! ");window.location=\'forgot.php\';</script>';
	}
   
   echo $emailaddress;
		}
	}
         ?>
	 </body>
</html>