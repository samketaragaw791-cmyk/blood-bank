<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include'seekerheader.php';
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="400px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
    			    <div class="modal-header">
					
					<div class="modal-title"><h2 style="margin-left:0;margin-top:0px"> Change password</h2></div>
					<br><br>
				</div>
				
				<div class="modal-body">					
  
<form id="formID" class="formular" method="post" action="change_password.php" onsubmit="return validateForm(this);">
<table border="0" width="90%">
<tr>
<!--td><b>User name:</b></td>
<td>
<input type="text" name="un" id="un" style= "width: 74%;height:35px; margin-left:0px" value="<?php echo $_SESSION["sess_user"];?>" readonly required   /></th></tbody>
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
<input type="password"  name="new_pass" id="new_pass" style= "width: 74%;height:35px; margin-left:0px"  required />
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
<?php
 
include("connection/config.php");
	if(isset($_POST['change'])){
    //$username=$_POST['un'];
	 $oldPass=$_POST['old_pass'];
	$oldPassword= md5($oldPass);
    $newPass=$_POST['new_pass'];
	$newp = md5($newPass);
    $conPass=$_POST['con_pass'];
	$conp = md5($conPass);
    $username=$_SESSION['sess_user'];
	$act="Active";
    $sql=  mysql_query("SELECT `Password` FROM `account` WHERE `Username`='$username' && `action`='$act'");

    if($passData=  mysql_fetch_assoc($sql)){
        $prevPass=$passData['Password'];
    } 
    if($prevPass==$oldPassword){
	if($newPass==$conPass){
		 $run=  mysql_query("UPDATE `account` SET `Password`='$newp' WHERE `Username`='$username'") or die(mysql_error());
	echo "<script>alert('Password successfully changed!')</script>"; 
	 echo "<script>window.location='changepasswordseeker.php';</script>";
	 }else{
                echo "<script>alert('Password donot match!')</script>";
			echo "<script>window.location='changepasswordseeker.php';</script>";
	}
    }else{
        echo "<script>alert('Your old password is not correct or the account status is deactive!')</script>";
		echo "<script>window.location='changepasswordseeker.php';</script>";
    }
}

?>
</td>
</tr>
</table>							
<?php
include 'footer.php';
?>
<?php
}
?>