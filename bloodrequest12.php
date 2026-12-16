<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
   <link rel="shortcut icon" HREF="image/bbbb.jpg" />
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link href="css/stylesheet.css" rel="stylesheet" type="text/css" media="screen" />
   <link href="stylesheets/user_styles.css" rel="stylesheet" type="text/css" media="screen" />
   <link href="formstyle.css" rel="stylesheet" type="text/css" media="screen" />
   <link href="style.css" rel="stylesheet" type="text/css" media="screen" />
   <link href="stylesheet.css" rel="stylesheet" type="text/css" media="screen" />
   <link rel="stylesheet" href="css/sty.css" type="text/css">
   <script src="validation.js" type="text/javascript"></script>
   <link rel="Stylesheet" type="text/css" href="setting1.css"><body>
   <title>Debretabor blood bank</title>
   
   <link rel="stylesheet" type=" text/css"  href="css/nav.css">
</head>

<body>
   <center>
      <table style="border:1px solid #F0FFFF;border-radius:5px;margin-top:10px;margin-bottom:10px " bgcolor="white" width="1100px">
         <tr>
            <td id="hth" colspan="2" bgcolor="white" height="100px" style="border:0px solid black;border-radius:5px ">
               <img style="border-radius:5px;background-color:green" width="250px" height="100px" src="image/bbbb.jpg">
               <a href="index.php"><img style="border-radius:5px" width="945px" height="100px" src="image/AAA.png"></a>
            </td>
         </tr>
         <tr bgcolor="white">
            <td colspan="2" height="60px">
               <p align="left">
      <div id="Menu">		
      <table width="1200px" height="10px" id="tmen">
         <tr style="text-align:center" id="men">
		 
		 
	<div id="wrap">
    <ul class="navbar" >
	  <li><a href="index.php" style="color:blue;">Home</a></li> 
	  <li><a href="#"title="Create Account" style="color:blue">Blood request</a>
      <ul>
      <li><a href ="bloodrequest.php" style="height:35px">Send blood request</a></li>
	  <li><a href="news.php" style="color:blue;">News</a>
	  </li> 
	  <li><a href="sendfeedback.php" style="color:blue;">Feedback</a></li> 
	  <li><a href="index.php" style="color:blue;">Help</a></li> 	  
	  </li>
   	  <li><a href="logout_modal.php"title="Create Account" style="color:blue">Logout</a>
	  </li> 
	  </ul>  
     </div>         
	   </tr>
      </table> 
       
  </div>
</p>
</td>
<tr>
   <td valign="top" width="250px" bgcolor="#E0FFFF">
      <div id="sideleft"  style="background-color:#E0FFFF;text-align: center;" ><br>
         <img src="image\a.jpg"width="100%"height="100">
      <div class="dropdown" style="float:left;font-family:Nyala;;margin-left:10px">
	     <div class="dropdown-content" style="down:0;">
	        <a href="aboutblood.php">About blood</a><br><hr>
	        <a href="whoneedblood.php">Who need blood </a><br><hr>
	        <a href="bloodbank.php">Blood bank</a><br><hr>  
	        <a href="blooddonation.php">Blood donation </a><hr> 
            <a href="donationprocess.php">Donation process</a> <br>
	     </div><br><br>
		 <p style="margin-left:5px;"></p>
	  </div>
   </td>
<td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >   
<?php
if(isset($_SESSION['Username'])&&isset($_SESSION['Password']))
{
//$photo=$_SESSION['Photo'];
$uid=$_SESSION['Id'];
$uname=$_SESSION['Username'];
$role=$_SESSION['AccountType'];
}
?>
 
	<?php	
	if(!empty($_SERVER["HTTP_CLIENT_IP"]))
	$ipaddress=$http_client_ip;
	elseif(!empty($_SERVER["HTTP_X_FORWARDED_FOR"]))
	$ipaddress=$http_x_forwarded_for;	
	else
	$ipaddress=$_SERVER['REMOTE_ADDR'];
	// some variable declaration
	$start_time = date("d M Y @ h:i:s");
	$work_date=date('Y-m-d');
	$activity_type="Request";
	//$username=$_SESSION['Username'];
	//$role=$_SESSION['AccountType'];
	//$login_time=$_SESSION['login_time'];
	$logout_time="empty";
	?>	
 
<?php
//$bt=$_GET["Blood_type"];
$sql=mysql_query("select*from blood where Blood_type='$bt'");
while($row=mysql_fetch_array($sql))
{
$bg=$row["Blood_type"];	
$quantity=$row["bqty"];	
//$bid=$row["bid"];
}

?>
<form action="" method="post">
<table border="0px" bgcolor="#fff9f9" width="500px">
<tr><td colspan="2"><h2 style="font-size:22px;text-align: center;">Send Blood Request 
<div style="float:right; margin-left:40px;"><a href="SeekerPage.php" title="Close"><img src="Images/close.jpg"></a></div></h2></td></tr>
<tr><td>Seeker_ID:</td><td><input type="text" name="uid" value="<?php echo $uid;?>" readonly/></td></tr>
<!--tr><td></td><td><input type="hidden" name="bid" value="<?php// echo $bid;?>" readonly/></td></tr-->
<tr><td>User_Name:</td><td><input type="text" name="uname" value="<?php echo $uname;?>" readonly/></td></tr>
<tr><td>Hosp_Name:</td><td><input type="text" name="Hname" placeholder="hosname" required/></td></tr>
<tr><td>Email:</td><td><input type="text" name="Hemail"required placeholder="email"/></td></tr>
<tr><td>Blood_Group:</td><td><input type="text" name="bg" value="<?php echo $bg;?>" readonly ></td></tr>
<tr><td>Quantity:</td><td><input type="text" name="bqty" value="<?php echo $quantity;?>" readonly></td></tr>
<tr><td>Request Date:</td><td><input type="text" name="Rqdate" value="<?php echo date('d-M-Y');?>" readonly> </td></tr>
<tr><td>&nbsp;</td><td><input type="submit" value="Send"name="register" onclick="validate()"id="id">&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" value="Reset" id="id" onclick="validate()"></td></tr>
</table></form></fieldset>
<?php
if(isset($_POST['register'])){
$uid=$_POST['uid'];	
$uname=$_POST['uname'];
$role=$_SESSION['role'];
$login_time=$_SESSION['login_time'];
$start_time = date("d M Y @ h:i:s");
$activity_type="Request";
$logout_time="empty";
$Hname=$_POST['Hname'];
$Hemail=$_POST['Hemail'];
$bg=$_POST['bg'];
$bqty=$_POST['bqty'];
$bid=$_POST['bid'];
$Rqdate=$_POST['Rqdate'];
$Today=date("d-M-Y");
$unread="no";
$Status="";
if($con)
{

$activity="Seeker Hospitals Send Requuest To BBManager [RequestNO:' ',Seeker ID:$uid,User Name:$uname,Hospital Name:$Hname,
Blood Type:$bg,Quantity:$bqty,Request Date:$Rqdate]";	
$logsql="insert into logfile values(' ','$uid','$uname','$role','$login_time','$logout_time','$start_time',
'$activity_type','$activity','$ipaddress','$work_date')";	
	
$sql="Insert into request values(' ','$uid','$uname','$Hname','$Hemail','$bid','$bg','$bqty','$Rqdate','$unread','$Status')";
$inserted=mysql_query($sql)or die(mysql_error());
$inserted1=mysql_query($logsql);
if($inserted && $inserted1)
echo "<div id='Success'> <img src='Images/success.jpg'width='30'height='20'>Your Requst have been Sent Successfully!!</div>";
else	
echo "<div id=error>You haven't Sent the Request!!!:".mysql_error();
}
else
die("Connection Failed:".mysql);
}
?>
</td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>