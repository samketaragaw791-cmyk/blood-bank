<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include'nurseheader.php';
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="400px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
	  <br>  
    <h1 style=" height:100px;margin-top:0px"><font size=3 color=green>
   &nbsp;WELCOME TO NURSE PAGE</font></h1> 
   <p><img src="image/nurse.jpg" style="float:center;margin-top:10;margin-left:50 px;width:85%;height:50"></p>
</td>
</tr>
</table>							
<?php
include 'footer.php';
?>
<?php
}
?>