<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include 'seekerheader.php';
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >

   <h1 style=" height:100px;margin-top:0px"><font size=3 color=green>
   &nbsp;WELCOME  TO BLOOD SEEKER PAGE</font></h1>
   <p><img src="image/Z.jpg" style="float:center;margin-top:20px;margin-left:10px;width:40%;height:220"></p>
</td>
</tr>
</table>	
							
<?php
include 'footer.php';
?>
<?php
}
?>