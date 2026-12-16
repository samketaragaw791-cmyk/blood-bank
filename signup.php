<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include 'administratorpageheader.php';
?>
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
<tr>
<td align="center" >
 
					<div class="modal-title"><h2 style="margin-left:20%;margin-top:0%;margin-bottom:10px"> Create account </h2></div>
					 
				<div class="modal-body">					
						 <!--  wrapper -->
<div id="wrapper">
<div class="panel-heading">

<?php
include 'connection/config.php';
if(isset($_POST['signup'])){
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$sex=$_POST['sex'];
$age=$_POST['age'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$country=$_POST['country'];
$city=$_POST['city'];
$role=$_POST['role'];
$username=$_POST['username'];
$password=$_POST['password'];
$pass = md5($password);
$confirm=$_POST['cpassword'];
$cpass = md5($confirm);
//$roletype="Customer";
if($password==$confirm){
$query="INSERT INTO `user` (`Fname`, `Lname`, `Gender`,`Age`, `EmailAddress`,`PhoneNumber` , `Country`, `City`, `AccountType`,`Username`, `Password`)
        VALUES ('$fname','$lname','$sex','$age','$email','$phone','$country','$city','$role','$username','$pass')";
$ac ="INSERT INTO `account` (`Username`, `Password`, `EmailAddress`, `AccountType`, `action`)
      VALUES ('$username','$pass','$email','$role','Active')";
$exQuery=  mysql_query($query);
$exQuery1= mysql_query($ac);
if(!$exQuery and !$exQuery1){
echo "<script>alert('Fail To Register. Something You miss Try Again!')</script>";
}
else{
echo "<script>alert('Registered Successfully! ')</script>";
}
}  
else {
echo "<script>alert('Password Do not match!!')</script>";     
}
mysql_close();
}
?>                      
<form id="formID" class="formular" method="post" action="" onsubmit="return validateForm(this);">
<table border="0" width="90%">
<tr>
<td><b>First name:</b></td>
<td>
<input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,20}"  
name="fname" id="fname" style= "width: 74%;height:35px; margin-left:0px" required /></th></tbody>
</td>
</tr>
<tr>
<td><b>Last name:</b></td>
<td>
<input type="text" onkeypress="return ValidateAlpha(event)"  pattern="[a-zA-Z]{3,20}"  
name="lname" id="lname" style= "width: 74%;height:35px; margin-left:0px" required /></th></tbody>
</td>
</tr>
<tr>
<td><b>Sex:</b></td>
<td>
<select id="sex" name="sex" style= "width: 74%;height:40px; margin-left:0px" required  >
                           <option> </option>
                           <option value="Male">Male</option>
						   <option value="Female">Female</option>
                        </select></th></tbody>
</td>
</tr>
<tr>
<td><b>Age:</b></td>
<td>
<input type="text" onkeypress="return isNumberKey(event)" name="age" id="age" style= "width: 74%;height:35px; margin-left:0px"
 required  style= "width: 74%;height:35px; margin-left:0px"/></th></tbody>
</td>
</tr>

<tr>
<td><b>Email:</b> </td>
<td>
<input type="email"  name="email" id="email" style= "width: 74%;height:35px; margin-left:0px" required  />
</td>
</tr>
<tr>
<td><b>Phone:</b></td>
<td>
<input type="text" input type="text" onkeypress="return isNumberKey(event)" pattern="[0-9]{10}" name="phone" id="phone" 
style= "width: 74%;height:35px; margin-left:0px" required  /></th></tbody>
</td>
</tr>
<tr>
<td><b>Country:</b></td>
<td>
<input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,20}" name="country" id="country" 
style= "width: 74%;height:35px; margin-left:0px" required /></th></tbody>
</td>
</tr>
<tr>
<td><b>City:</b></td>
<td>
<input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,20}" name="city" id="city" 
style= "width: 74%;height:35px; margin-left:0px" required /></th></tbody>
</td>
</tr>
<tr>
<td><b>Acount type:</b></td>
<td>
<select id="role" name="role" style= "width: 74%;height:40px; margin-left:0px" required >
                            <option value="select"> </option>
							<option value="admin">admin</option>
                           <option value="nurse">nurse</option>
                           <option value="lab">lab</option>
                           <option value="seeker">seeker</option>
	                       <option value="stock">stock</option>
	                    </select></th></tbody>
</td>
</tr>
<tr>
<td><b>User name:</b></td>
<td>
<input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,10}"  
name="username" id="username" style= "width: 74%;height:35px; margin-left:0px" required /></th></tbody>
</td>
</tr>
<tr>
<td><b>Password:</b></td>
<td>
<input type="password"   name="password" id="password" style= "width: 74%;height:35px; margin-left:0px" required /></th></tbody>
</td>
</tr>
<tr>
<td><b>Confirm password:</b></td>
<td>
<input type="password"   name="cpassword" id="cpassword" style= "width: 74%;height:35px; margin-left:0px" required /></th></tbody>
</td>
</tr>
<tr>
<td> </td>
<td><input type="submit" name="signup"value="Sign up" style="background-color:gray;width:80px;height:25px ">
<input type="reset"name="reset" value="Cancel "style="background-color:gray;margin-left:15px;width:80px;height:25px  "> </td></tr>
 </table>
 <script type='text/javascript'>
            function ValidateAlpha(evt)
            {
            var keyCode = (evt.which) ? evt.which : evt.keyCode
            if ((keyCode < 65 || keyCode > 90) && (keyCode < 97 || keyCode > 123) && keyCode != 32 &&  keyCode != 8  &&  keyCode != 9)
			{
			alert("only letters are allowed! ")
            return false;
			}
			}
            function isNumberKey(evt)
            {
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57)){
		    alert("only number is allowed!")
            return false;
            }        
            }  
	        </script>
</form>           
</div>	
</div>
</div>	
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