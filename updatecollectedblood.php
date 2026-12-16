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
   <link rel="shortcut icon" HREF="image/bbb.jpg" />
   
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
	   
	  <li><a href="#"title="Create Account" style="color:blue">Donor</a>
      <ul>
	  <li><a href="viewdonationrequest.php">View donation request</a></li>
	  <li><a href="giveappointment.php">Give appointment</a></li>
      <li><a href="realdonor.php" style="height:35px">Register donor</a></li>
	  <li><a href="allupdaterealdonor.php">Update registered donor</a></li>
	  <li><a href="searchrealdonor.php">Search registered donor</a></li>
	  </ul>
	  </li>
		
		<li><a href="#"title="Create Account" style="color:blue">Blood</a>
      <ul>
      <li><a href="collectblood.php" style="height:35px">Register blood</a></li>
	  <li><a href="allupdatecollectblood.php">Update registered blood</a></li>
	  <li><a href="deletecollectedblood.php">Delete registered blood</a></li>
	  <li><a href="searchcollectedblood.php">Search registered blood</a></li>
	  </ul>
	  </li>
	  
	   <li><a href="#"title="Create Account" style="color:blue" >Report</a>
      <ul>
      <li><a href="report1.php" style="height:35px">Generate report</a></li>
	  </ul>
	  </li> 
	  <li><a href="sendfeedback.php" style="color:blue;">Feedback</a></li> 
	  <li><a href="index.php" style="color:blue;">Help</a></li> 	  
	   <li><a href="logout_modal.php"title="Create Account" style="color:blue">Logout</a>
	  </li> 
	  </ul>  
</div>
         </tr>
      </table>  
</p>
</td>
<tr>
   <td valign="top" width="250px" bgcolor="#E0FFFF">
      <div id="sideleft"  style="background-color:#E0FFFF;text-align: center;" ><br>
         <img src="image\a.jpg"width="100%"height="120">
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
<table align="left" width="650px" height="400px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
		  <p style=" height:25px;margin-top:0px"><font size=4 color=green>
   <b>&nbsp;Donors who sent donation request</b></font></p>
   <p>
<table align='center' border="2" style="border-radius:5px" width="300px">
<tr style="background-color:white">

<th style='height:30px;	color:#000;	font-weight:bold;background-color:gray;border:0'><font color='black' size='2'>Appointment_No</th>
<th style='height:30px;	color:#000;	font-weight:bold;background-color:gray;border:0'><font color='black' size='2'>DID</th>
<th style='height:30px;	color:#000;	font-weight:bold;background-color:gray;border:0'><font color='black' size='2'>Region</th>
<th style='height:30px;	color:#000;	font-weight:bold;background-color:gray;border:0'><font color='black' size='2'>Zone</th>
<th style='height:30px;	color:#000;	font-weight:bold;background-color:gray;border:0'><font color='black' size='2'>Woreda</th>
<th style='height:30px;	color:#000;	font-weight:bold;background-color:gray;border:0'><font color='black' size='2'>Kebele</th>
<!--th style='height:30px;	color:#000;	font-weight:bold;background-color:gray;'><font color='black' size='2'>Body weight</th-->
<th style='height:30px;	color:#000;	font-weight:bold;background-color:gray;border:0'><font color='black' size='2'>Request_Date</th>
<th style='height:50px;	color:#000;	font-weight:bold;background-color:gray;'><font color='black' size='2'>Pnumber</th>
<th style='height:50px;	color:#000;	font-weight:bold;background-color:gray;border:0'><font color='black' size='2'>Email</th>

</tr>  
	<?php
$result = mysql_query("SELECT * FROM donation_request");
while($row = mysql_fetch_array($result))
  {
$an=$row['Appointment_No'];
$did=$row['DID'];
$re=$row['Region'];
$zo=$row['Zone'];
$wo=$row['Woreda'];
$ke=$row['Kebele'];
$rd=$row['Request_Date'];
$pn=$row['Pnumber'];
$em=$row['Email'];
?>
<tr>
<td><?php echo $an;?></td>
<td><?php echo $did;?></td>
<td><?php echo $re;?></td>
<td><?php echo $zo;?></td>
<td><?php echo $wo;?></td>
<!--td><?php /*echo $occ;*/?></td-->	
<td><?php echo $ke;?></td>
<td><?php echo $rd;?></td>
<td><?php echo $pn;?></td>
<td><?php echo $em;?></td>
<?php
/*print("<td style='height:30px;' align = 'center' width = '0'><a href = 'deletedonor1.php?key=".$did."'>
<img width='35px' height='25px' src = 'images/wrong.png' title='Delete' onclick='isdelete();'></img></a></td>
		");*/?>


		</tr>
<?php
  }
print( "</table>");

?>



</p>
</td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>