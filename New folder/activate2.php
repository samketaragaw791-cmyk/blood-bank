
<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>


 
<script type = "text/javascript" >
 function preventBack()
 {
 window.history.forward();
 } 
 setTimeout("preventBack()", 0); 
 window.onunload=function(){null};
  </script>


<?php
//include('connection.php');
?>
<script type = "text/javascript" >
 function preventBack()
 {
 window.history.forward();
 } 
 setTimeout("preventBack()", 0); 
 window.onunload=function(){null};
  </script>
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
<head>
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
	  <li><a href="#" style="color:blue;">Report</a>
	  <ul>
      <li><a href ="#" style="height:35px">View report</a></li>
	  </ul>
	  </li> 
	  <li><a href="#" style="color:blue;">News</a>
	  <ul>
      <li><a href ="#" style="height:35px">Add news</a></li>
	  <li><a href ="#" style="height:35px">View news</a></li>
	   </ul>
	  </li> 
	  <li><a href="sendfeedback.php" style="color:blue;">Feedback</a></li> 
	  <li><a href="index.php" style="color:blue;">Help</a></li> 	  
	   <li><a href="#"title="Create Account" style="color:blue">Language</a>
      <ul>
	  <li><a href="viewdonationrequest.php" style="height:35px">English</a></li>
	  <li><a href="giveappointment.php" style="height:35px">Amharic</a></li>
      </ul>
	  </li>
		
		<li><a href="#"title="Create Account" style="color:blue">Account</a>
      <ul>
      <li><a href ="signup.php" style="height:35px">Create</a></li>
	  <li><a href ="deactiveaccount1.php" style="height:35px">Deactivate</a></li>
	  <li><a href ="activeaccount1.php" style="height:35px">Activate</a></li>
	  <!--onclick="document.getElementById('id04').style.display='block'"-->
	  </ul>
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
 <div id="display"> 
<div id="content">
<p style="line-height: 2;font-family: times new roman">

<?php 
include('connection/config.php');

$select=mysql_query("select * from account ");
	echo "<h2>Select users to activate and deactivate</h2><table border=4 cellpadding=1 width=700 height=300  bgcolor=#fcfffb><tr>
	<th bgcolor=#9dd2d2> ID</th>
	<th bgcolor=#9ad2d6>username</th>
	<th bgcolor=#9dd2d2>Password</th>
	<th bgcolor=#9dd2d2>Email address</th>
    <th bgcolor=#9dd2d2>Account type</th>
    <th bgcolor=#9dd2d2>Action</th>
    </tr>";
while($row=mysql_fetch_array($select))
{

	echo "<tr>
	<td bgcolor=#8cbbdd>".$row['Id']."</td>
	<td bgcolor=#8cbbdd>".$row['Username']."</td>
	<td bgcolor=#8cbbdd>".$row['Password']."</td>
	<td bgcolor=#8cbbdd>".$row['EmailAddress']."</td>
	<td bgcolor=#8cbbdd>".$row['AccountType']."</td>
	<td bgcolor=#8cbbdd>".$row['action']."</td>	";
$id=$row['Username'];
$data4=$row['AccountType'];
$data7=$row['Password'];
$data9=$row['EmailAddress'];
$data2=$row['Id'];
$data3=$row['action'];
//$data1=$row['first_name'];
//$data=$row['father_name'];
?>
<?php
if(($data3)=='Deactive')
{
?>
<td><a href="act.php?status=<?php echo $row['Id'];?>" 
 class="act" onclick="return confirm('Active <?php echo $data2?>');"> DE-Active </a></td>
<?php
}
if(($data3)=='Active')
{
?>
<td><a href="act.php?status=<?php echo $row['Id'];?>" 
 class="deact" onclick="return confirm('De-active <?php echo $data2?>');"> Active</a></td>
 <?php
}
?>
<?php 
}
?> 

</div>



</div>
</td>
</tr>
</table>	
							
<table align="right" width="250px" height="500px" bgcolor="#E0FFFF">
   <tr>
      <td><div class="money" style="margin-top:0px;margin-left:12px;height:50;margin-bottom:150px">
	     	<?php
   include 'time.php';
   include 'date.php';
   ?>
<tr><td>
<p><p><a href="about.php" style="text-decoration:none;color:black ">About Us</a></p><br>
<p><a href="contact.php "style="text-decoration:none;color:black " > Contact Us</a></p></p>					
</ul></td></tr>
<div class="clearfix"> </div>
</div>
</td></tr>
</table>
<tr>
<td align="center" height="30px" style="border:0px solid #3366CC; background-color:black;border-radius:5px" colspan="2">
<font color="white" face="arial" size="3px">Debretabor blood bank &copy; 2019 Copy Right. All Rights Reserved</font></td>
</tr>
</table>
</center>
</body>
</html>
<?php
}
?>