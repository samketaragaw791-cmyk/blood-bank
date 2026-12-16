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
	  <li><a href="#"title="Create Account" style="color:blue">Manage blood</a>
      <ul>
      <li><a href ="screenblood.php" style="height:35px">Screen blood</a></li>
	  <li><a href ="viewAccount.php" style="height:35px">View available blood</a></li>
	  <li><a href ="viewAccount.php" style="height:35px">View expired blood</a></li>
	   <li><a href ="viewAccount.php" style="height:35px">Distribute blood</a></li> 	
	  </ul>
	  <li><a href="#" style="color:blue;">Report</a>
	  <ul>
      <li><a href ="#" style="height:35px">Send report</a></li>
	  </ul>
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

   <div id="contentcenter">
<div class="loginBoxx">input
 
<form action="" method="post">
<table border="0px" bgcolor="#fff9f9" width="500px">
<tr><td colspan="2"><h2 style="font-size:25px;text-align: center;">Register Blood Details </h2></td></tr>
<tr><td>Pack number:</td><td><input type="text" name="bid"   maxlength="10" required onblur="IdError()"></td></tr>
<tr><td>Donor ID:</td><td>< type="text" name="bdid"   maxlength="10" required onblur="fnameError()"></td></tr>
<tr><td>Blood type:</td><td>  <select id="btype" name="btype" style= "margin-left:0px;width:70%;height:45px" 
				  required >
                      <option>select</option>
			          <option>A+</option>
			          <option>A-</option>
			          <option>B+</option>
			          <option>B-</option>
			          <option>AB+</option>
			          <option>AB-</option>
					  <option>O+</option>
			          <option>O-</option>
			      </select></td></td></tr>
<tr><td>RH:</td><td><input type="text" name="rhtype"   required ></td></tr>
<tr><td>PackNo:</td><td><input type="text" name="packno"  required onblur="occperror()"></td></tr>
<tr><td>Reg.Date:</td><td><input type="text" name="rdate" value="<?php echo date('d-m-Y');?>" readonly></td></tr>
<tr><td>Exp.Date:</td><td><input type="text" name="edate" value="<?php echo date('d-m-Y', strtotime('+35 days'));?>" readonly></td></tr>
 	 
<tr><td>Quantity:</td><td><input type="text" name="bqty"   required></td></tr>
<tr><td>Status:</td><td><select name="bstatus" required><option>Selectstatus</option><option>Available</option><option>Expaired</option></select></td></tr>
<tr><td>&nbsp;</td><td><input type="submit" value="Register" name="Register"onclick="validate()"id="id">&nbsp;&nbsp;&nbsp;
<input type="reset" value="Reset" id="id" onclick="validate()"></td></tr>
</table></form> </div>
<?php
include 'connection/config.php';
$tod=date("Y-m-d");
$sql2="select * from blood";
$recordfound=mysql_query($sql2);
while($row=mysql_fetch_array($recordfound))
{
$bdate=$row['edate'];
if($tod==$bdate)
{
$sql1="Update blood set blood_status='Expired'where ex_date='$bdate'";
$updated=mysql_query($sql1);
}
}

if(isset($_POST['Register'])){	
$bid=($_POST["bid"]);
$bdid=$_POST['bdid'];
$bg=$_POST['bg'];
$packno=$_POST['packno'];
$rhtype=$_POST['rhtype'];
$rdate=$_POST['rdate'];
$edate=$_POST['edate'];
$bqty=$_POST['bqty'];
$bstatus=$_POST['bstatus'];
$status="YES";
$Today=date("d-m-Y");
$NewDate=date("d-m-Y", strtotime("+35 days"));

		$date=date("d");
		$month=date('M');
		$year=date('Y');

if($con)
{
$sql="Insert into Blood values('$bid','$bdid','$bg','$packno','$packno','$Today','$NewDate','$bqty','$date','$month','$year','$bstatus','$status')";
$inserted=mysql_query($sql);
if($inserted)
echo "<div id=Success><img src='Images/success.jpg' height='20px'width='50px'/>You have Register the Blood Successfully!!</div>";
else	
echo "<div id=error><img src=' Images/err.png' height='20px'width='30px'/>You haven't register the Blood!!</div>".mysql_error();
}
else
die("Connection Failed:".mysql);
}
?>
</div>
</td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>