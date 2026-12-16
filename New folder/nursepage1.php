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
   <?php
   include("nurseheader.php");
   ?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="400px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
    <h1 style=" height:100px;margin-top:0px"><font size=7 color=green>
   &nbsp;WELCOME  TO   NURSE <br> PAGE</font></h1><br>
   <p><img src="image/nurse.jpg" style="float:center;margin-top:80;margin-left:50 px;width:85%;height:50"></p>
</td>
</tr>
</table>							
<table align="right" width="250px" height="550px" bgcolor="#E0FFFF">
   <tr>
      <td><div class="money" style="margin-top:0px;margin-left:12px;height:150;margin-bottom:150px">
	     	<?php
   include 'time.php';
   include 'date.php';
   ?>
<tr><td>
<p> <p><a href="about.php" style="text-decoration:none;color:black ">About Us</a></p><br>
<p><a href="contact.php "style="text-decoration:none;color:black " >Contact Us</a></p><br>
<a href="design.php "style="text-decoration:none;color:black;margin-left:85px" >Designed By</a></p></p>					
</ul></td></tr>
<div class="clearfix"> </div>
</div>
</td></tr>
</table></td>
<tr>
<td align="center" height="30px" style="border:0px solid #3366CC; background-color:black;border-radius:5px" colspan="2">
<font color="white" face="arial" size="3px">Debretabor blood bank &copy; 2019 Copy Right. All Rights Reserved</font></td>
</tr></div>
</table>

</center>
</body>
</html>
<?php
}
?>