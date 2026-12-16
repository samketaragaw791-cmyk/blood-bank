<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>

<?php
include 'nurseheader.php';
?>	
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
			 
					
					<div class="modal-title"><h2 style="margin-left:12;margin-top:0px"> Change password</h2></div>
					<br><br>
 
				
				<div class="modal-body">					
  
<form id="formID" class="formular" method="post" action="change_password.php" onsubmit="return validateForm(this);">
<table border="0" width="90%">
<tr>
<!--td><b>User name:</b></td>
<td>
<input type="text" name="un" id="un" style= "width: 74%;height:35px; margin-left:0px" required  /></th></tbody>
</td>
</tr-->
<tr>
<td><b>Current Password:</b></td>
<td>
<input type="password"  name="old_pass" id="old_pass" style= "width: 74%;height:35px; margin-left:0px" required  /></th></tbody>
</td>
</tr>
<tr>
<td><b>New Password:</b> </td>
<td>
<input type="password"  name="new_pass" id="new_pass" style= "width: 74%;height:35px; margin-left:0px"  />
</td>
</tr>
<tr>  
<td><b>Confirm Password:</b></td>
<td> <input type="password"  name="con_pass" id="con_pass" style= "width: 74%;height:35px; margin-left:0px" required /></td>
</tr>
 
<tr>
<td> </td>
<td><input type="submit" name="change"value="Change" style="background-color:gray;width:50px ">
<input type="reset" value="Clear"style="margin-left:20px;background-color:gray;width:50px"> </td></tr>
 </table>
</form>           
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