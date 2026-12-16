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
	  <li><a href="#"title="Create Account" style="color:blue">View</a>
      <ul>
      <li><a href ="viewreport.php" style="height:35px">View report</a></li>
	  <li><a href ="viewbloodrequest.php" style="height:35px">View blood request</a></li>
	  <li><a href ="viewavailableblood.php" style="height:35px">View blood</a></li>
	   <li><a href ="viewcomment.php" style="height:35px">View comment</a></li>
	   </ul>
	  <li><a href="#" style="color:blue;">Response</a>
	  <ul>
      <li><a href ="response.php" style="height:35px">Give response to seeker</a></li></ul> </li>
	  <li><a href="sendfeedback.php" style="color:blue;">Feedback</a></li> 
	  <li><a href="index.php" style="color:blue;">Help</a></li> 	  
	 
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
	  <div style="width:625px;height: 600px;
border:solid 4px #dldbeg;
overflow: auto;">
<div id="contentcenter">
<fieldset style="border-radius: 25px;background-color: #e2e6fe;color:#147d98;height: auto;width: auto;">	
<div id="customers">
<?php
if(!isset($_POST['search']))
{
?>

<form action=" " method="post">
<table style="margin-top: 10px;width:600px;">
<tr><td><font size="5px">Select Your Time To View Blood Report</font></td></tr>
<tr><td><input type="submit" value="View" name="search" style="background-color: #badcdb;width: 100px;height: 35px;">
<font size="5px"><select name="selecttime" style="width: 250px;height: 45px;">
<option selected="selected" value="">Select Time</option>
<option value="Daily">Daily</option>
<option value="Year">Year</option>
<option value="month">Month</option></font>
</select></td></tr>
</table>	
</form>	
<?php
}
?>
<?php
include'connection/config.php';
if(isset($_POST['search']))
{
$selecttime=$_POST["selecttime"];
if($selecttime=='Daily')
{

$query2="select * from blood where Registration_date='".date("d")."'";
$recordfound1=mysql_query($query2);
if($recordfound1)
{   $total=0;
$count="select * from blood where Blood_status='Available' and Registration_date='".date("d")."'";

$querycount=mysql_query($count);
$Available = mysql_num_rows($querycount);
$count2="select * from blood where Blood_status='Expired' and Registration_date='".date("d")."'";
$querycount2=mysql_query($count2);
$Expaired = mysql_num_rows($querycount2);
$total=$Available+$Expaired;
?>
<br>
<table border="1"cellpadding="0"cellspacing="0" style="margin-left:0px;">
<tr><td colspan="5"><h3><center>The Report For the Day&nbsp;&nbsp;&nbsp;<?php echo date("d");?></center></h3></td></tr>
<tr><td>Pack number</td><td>Donor ID</td><td>Blood type</td><td>Rh type</td><td>Registered Date</td><td>Expired Date</td><td>Quantity</td><td>Status</td></tr>	

<?php
while($row2=mysql_fetch_assoc($recordfound1))
echo "<tr> <td>". $row2["Pack_no"]."</td><td>".$row2["DID"]."</td><td>".$row2["Blood_type"]."</td>
<td>". $row2["RH"]."</td><td>". $row2["Registration_date"]."</td><td>". $row2["Ex_date"]."</td><td>". 
$row2["Small_unit"]."</td><td>". $row2["Blood_status"]."</td></tr>";
?>	
<tr><td colspan="2">Available Blood=<?php echo $Available;?></td><td colspan="2">Expaired Blood=<?php echo $Expaired;?></td>
<td colspan="2">Total number of Blood=<?php echo $total;?></td></tr>	
</table>
<br>
<?php
include("Print.php");
?>
<?php
}
}	

else if($selecttime=='month')
	{
	$query2="select * from blood where month='".date("M")."'";
	$month1=mysql_query($query2);
	if($month1)
	{   $total=0;
	$count="select * from blood where Blood_status='Available' and month='".date("M")."'";
	$querycount=mysql_query($count);
	$Available = mysql_num_rows($querycount);
	$count2="select * from blood where Blood_status='Expired' and month='".date("M")."'";
	$querycount2=mysql_query($count2);
	$Expaired = mysql_num_rows($querycount2);
	$total=$Available+$Expaired;
	?>
	<br>
	<table border="1"cellpadding="0"cellspacing="0" style="margin-left:0px;">
	<tr><td colspan="5"><h3><center>The Report For the Month&nbsp;&nbsp;&nbsp;<?php echo date("M");?></center></h3></td></tr>
	<tr><td>Pack number</td><td>Donor ID</td><td>Blood type</td><td>Rh type</td><td>Registered Date</td><td>Expired Date</td><td>Quantity</td><td>Status</td></tr>	
	<?php
	while($row2=mysql_fetch_assoc($month1))
	echo "<tr> <td>". $row2["Pack_no"]."</td><td>".$row2["DID"]."</td><td>".$row2["Blood_type"]."</td>
<td>". $row2["RH"]."</td><td>". $row2["Registration_date"]."</td><td>". $row2["Ex_date"]."</td><td>". 
$row2["Small_unit"]."</td><td>". $row2["Blood_status"]."</td></tr>";
	?>	
	<tr><td colspan="2">Available Blood=<?php echo $Available;?></td><td colspan="2">Expired Blood=<?php echo $Expaired;?></td>
	<td colspan="2">Total number of Blood=<?php echo $total;?></td></tr>	
	</table>
	<br>
	<?php
	include("Print.php");
	?>
	<?php
	}
	}
else if($selecttime=='Year')
	{
	$query2="select * from blood where year='".date("Y")."'";
	$totalyear=mysql_query($query2);
	if($totalyear)
	{   
	$total=0;
	$count="select * from blood where Blood_status='Available' and year='".date("Y")."'";
	$querycount=mysql_query($count);
	$Available = mysql_num_rows($querycount);
	$count2="select * from blood where Blood_status='Expired' and year='".date("Y")."'";
	$querycount2=mysql_query($count2);
	$Expaired = mysql_num_rows($querycount2);
	$total=$Available+$Expaired;
	?>
	<br>
	<table border="1"cellpadding="0"cellspacing="0" style="margin-left:0px;">
<tr><td colspan="6"><h3><center>Blood Informations On The Year &nbsp;&nbsp;&nbsp;<?php echo date("Y");?></center></h3></td></tr>
	<tr><td>Pack number</td><td>Donor ID</td><td>Blood type</td><td>Rh type</td><td>Registered Date</td><td>Expired Date</td><td>Quantity</td><td>Status</td></tr>	
	<?php
	while($row2=mysql_fetch_assoc($month1))
	echo "<tr> <td>". $row2["Pack_no"]."</td><td>".$row2["DID"]."</td><td>".$row2["Blood_type"]."</td>
<td>". $row2["RH"]."</td><td>". $row2["Registration_date"]."</td><td>". $row2["Ex_date"]."</td><td>". 
$row2["Small_unit"]."</td><td>". $row2["Blood_status"]."</td></tr>";
	?>	
	<tr><td colspan="3">Available Blood=<?php echo $Available;?></td><td colspan="3">Expired Blood=<?php echo $Expaired;?></td>
	<td colspan="3">Total NO of Blood=<?php echo $total;?></td></tr>	
	</table>
	<?php
	include("Print.php");
	?>
	<br>
	<?php
	}
	}
else
{
echo"There is no Blood in Your Stock!!";
}
}	
?>
</div></fieldset></div></div>
</td>
 </td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>