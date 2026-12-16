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
			
<!--------------------------------------Login Modal--------------------------------------->
  
<div  class="modal fade" id="id03"  role="dialog">
   <div class="modal-dialog" style="width: 390px;">
      <div class="modal-content">
         
		 <div class="modal-header"> 
            <button type="button" class="close" data-dismiss="modal">&times;</button>
               <h4 class="modal-title">Sign In</h4>
         </div>
		 
         <div class="login">
             <form action="Login_modal.php" method="post">
                <input type="hidden" name="urllogin" value="<?php echo $_SERVER['PHP_SELF'];?>"/>
			    <label>Account type</label><br/>
                <select id="role" name="role" style="margin-left:0px;width:85%" required>
	               <option>select</option>
	               <option>admin</option>
                   <option>nurse</option>
                   <option>lab</option>
                   <option>seeker</option>
	               <option>stock </option>			   
				</select><br/>      
   		        <label>Username:</label><br/>
                <input type="text" name="username" required="required"/><br/>
                <label>Password:</label><br/>
                <input type="password" name="password" required="required"/><br/>
                <label><a href="#" data-toggle="modal" data-target="#ForgetPassword">Forgot Password</a></label>            
          </div>
		 
          <div class="modal-footer">
             <input type="submit" name="login" value="Login" class="btn btn-primary" />
             <button type="button" class="btn btn-default" bgcolor="red" data-dismiss="modal">Cancel</button>
             </form>
          </div>
       </div>
    </div>
 </div>
<!---------------------------------------------->
<!----------------------------------------------------->
<div  class="modal fade" id="ForgetPassword" role="dialog" >
   <div class="modal-dialog">
   
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Reset Password</h4>
         </div>
         <div class="modal-body">
            <div class="form-box">
               <div class="box-header with-border">
                  <h4 class="box-title">Enter your Email on the space provided</h4><br>
		       </div>
               
			   <!-- /.box-header -->
               <div class="box-body">
                  <div class="schedule-form">
                     <form action="resetPassword.php" method="post">
                        <input type="hidden" name="urlc" value="<?php echo $_SERVER['PHP_SELF'];?>"/>
                        <input type="text" name="email" required="required"/><br/>     				 
                  </div>
               </div> 
            </div>
         </div>
         <div class="modal-footer">
            <input type="submit" name="save" value="Reset" class="btn btn-primary" />
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </form>
         </div>
      </div>
   </div>
</div>
<!----------------------------------------------------------->
</ul>
</div>
</p>
</td>
</tr>

<td valign="top" width="250px" bgcolor="#E0FFFF">
<div id="sideleft"  style="background-color:#E0FFFF;text-align: center;" ><br>
<img src="image\a.jpg"width="100%"height="100">
<div class="dropdown" style="float:left;font-family:Nyala;margin-left:10px">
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
<?php
error_reporting(1);
include("connection/config.php");
if(isset($_POST['signup'])){
$photo=$_POST['photo'];
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$sex=$_POST['sex'];
$age=$_POST['age'];
$id=$_POST['id'];
$role=$_POST['role'];
$username=$_POST['username'];
$pas=$_POST['password'];
$password=base64_encode($pas);
$phone=$_POST['phone'];
$email=$_POST['email'];
$sel=mysql_query("select * from user");
$row=mysql_fetch_array($sel);
$em=mysql_num_rows($sel);
$usernam=mysql_num_rows($sel);
$pho=mysql_num_rows($sel);
$opassword=$row['email'];					
$ophone=$row['phone'];					
$ousername=$row['username'];
$cu ="INSERT INTO user VALUES ('$photo','$fname','$lname','$sex','$age','$role','$username','$password','$phone','$email')";
$ac ="INSERT INTO account VALUES ('$id','$username','$password','$email','$role','Active')";
$cuu=mysql_query($cu) or die(mysql_error());
$rev=mysql_query($ac) or die(mysql_error());
if(!$cuu){
	echo "Error happen ???";
}
	else{
		header("location:administratorpage.php");
	}
}
mysql_close($conn);
?>
				 
					
					<div class="modal-title"><h2 style="margin-left:50;margin-top:0px"> Create account here</h2></div>
				</div>	
				<div class="modal-body">					
						 <!--  wrapper -->
<div id="wrapper">
<div class="panel-heading">                      
<form id="formID" class="formular" method="post" action="" onsubmit="return validateForm(this);">
<table border="0" width="90%">
 
<tr>
<td><b>Last name:</b></td>
<td>
<input type="text" onkeypress="return ValidateAlpha(event)"  pattern="[a-zA-Z]{3,10}"  
name="lname" id="lname" style= "width: 74%;height:35px; margin-left:0px" required x-moz-errormessage="Please fill out your first name."/></th></tbody>
</td>
</tr>
<tr>
<td><b>Sex:</b></td>
<td>
<select id="sex" name="sex" style= "width: 74%;height:40px; margin-left:0px" required x-moz-errormessage="Please select your gender" >
                           <option value="select">Select</option>
                           <option value="Male">Male</option>
						   <option value="Female">Female</option>
                        </select></th></tbody>
</td>
</tr>
<tr>
<td><b>Age:</b></td>
<td>
<input type="text" onkeypress="return isNumberKey(event)" name="age" id="age" style= "width: 74%;height:35px; margin-left:0px"
 required x-moz-errormessage="Please fill age" style= "width: 74%;height:35px; margin-left:0px"/></th></tbody>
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
		    alert("only number is allwed!")
            return false;
            }        
            }  
	        </script>
</form>           
</div>	
</div>
</div>	
</div>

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
				<p ><p><a href="about.php" style="text-decoration:none;color:black ">About Us</a></p><br>
				<p ><a href="contact.php "style="text-decoration:none;color:black " > Contact Us</a></p></p>
					
			</ul></td></tr>
				<div class="clearfix"> </div>
		</div>
		</td>
		</tr>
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