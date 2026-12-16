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
     <form id="form1" name="abc" method="post" action="editcollectblood_collect.php" onSubmit="return validateForm1()">

<div style="float:center;"><strong>Update collected Blood </strong></div><br/>
 
 
 </div>
  <table width="368" align="center">
	 
  <tr>
  <td>
<?php
   if (isset($_GET['DID']))
	{
	
 echo '<form action="editcollectblood_collect.php" method="post" name="abc" onsubmit="return validateForm1()">';
  
			include 'connection/config.php';
			$regno=$_GET['DID'];
			$result = mysql_query("SELECT * FROM collectblood WHERE DID = $regno");

			while($row = mysql_fetch_array($result))
  			{
				echo '<tr>';
			echo '<td><font size="3">DID:</td>'.'<td><input type="text" name="DID" value="'. $row['DID'] .'">
			</font></td>'; 
			echo '</tr>';
			echo '<tr>';
  			echo '<td><font size="3">Blood_type:</td>'.'<td><input type="text" name="Blood_type" value="'
			. $row['Blood_type'] .'">
			</font></td>'; 
			echo '</tr>';
			echo '<tr>';
			echo '<td><font size="3">Small_unit:</td>'.'
			<td><input type="text" name="Small_unit" value="'. $row['Small_unit'] .'"></font></td>';
			echo '</tr>';
			echo '<tr>';
			   echo '<td><font size="3">Collected_by: </td>'.'
			  <td> <input type="text" name="Collected_by" value="'. $row['Collected_by'] .'"></font></td>'; 
			echo '</tr>';
			echo '<tr>';
			  echo '<td><font size="3">Coll_date:</td>'.'
			  <td><input type="text" name="Coll_date" value="'. $row['Coll_date'] .'"></font></td>';
			 echo '</tr>';

			 echo '<tr>';
 
             echo '<td>';	
             echo '</td>';			 
			  echo '<td><input name="" type="submit" value="Update" /></td>';
			  //echo '<input name="" type="reset" value="Clear" />';
			  	echo '</tr>';
  			}
	echo '</form>';
			}
			?>
			</td></tr></table></form>
</td>
</tr>
</table>							
<?php
include 'footer.php';
?>
<?php
}
?>