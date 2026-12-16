<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include'stockheader.php';
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
	<p style="color:#ffffff;margin-right:1px;font-weight: bolder;">User: <?php echo $uname;?> <br>You Login As:<?php echo $role;?></p>
	<h1 style=" height:100px;margin-top:0px"><font size=7 color=green>
   &nbsp;WELCOME  TO <br> STOCK MANAGER PAGE</font></h1>
   <p><img src="image/stock.png" style="float:center;margin-top:20px;margin-left:10px;width:60%;height:320"></p>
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