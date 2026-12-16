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
	  <li><a href ="activate.php" style="height:35px">Activate</a></li>
	  <!--onclick="document.getElementById('id04').style.display='block'"-->
	  </ul>
	  </li>
	  <li><a href="logout_modal.php"title="Create Account" style="color:blue">Logout</a>
	  </li> 
	  </ul>  
     </div>         
	   </tr>
      </table> 
	          <!-- Modal Add News-->
    <div class="modal fade" id="addNews" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">New News</h4>
        </div>
        <div class="modal-body">
                  <div class="form-box">
          <div class="box-header with-border">
            <h4 class="box-title">Fill The Required Fields</h4>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
          <div class="schedule-form">
              <form action="add_news_modal.php" method="post"> 
               <label>Date:</label><br/>
               <input type="date" name="date" value="<?php echo date("Y-m-d")?>" readonly required="required"/><br/>
               <label>Headline:</label><br/>
               <input type="text" name="headline" placeholder="Headline" required="required"/><br/>           
               <label>Detail:</label><br/>
               <textarea cols="59" rows="5" placeholder="Detailed news........." name="detail"></textarea><br/><br/> 
          </div>
          </div> 
         </div>
        </div>
        <div class="modal-footer">
          <input type="submit" name="save" value="Post" class="btn btn-primary" /> 
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </form>  
        </div>
      </div>
    </div>
  </div>
            <div id="id01" class="modal">
         <form class="modal-content animate" action="" method="POST" >
	        <div class="imgcontainer">
               <span onclick="document.getElementById('id01').style.display='none'" class="close" title="Close Modal">&times;</span>
               <h2 color="blue" id="loginform"> Deactivate account Here</h2>
            </div>
			<?php
include 'connection/config.php';

if(isset($_POST['deactivate'])){
	//$url=$_POST['urllogin'];
	$role=$_POST['role'];
    $username=$_POST['username'];
    $pass=$_POST['password'];
	$pa = md5($pass);
	$ac="Deactive";
	$acc="Active";
	$sql = "UPDATE account SET action ='$ac'  WHERE AccountType = '$role' and Username='$username' and Password='$pa' and action='$acc'" ;
    $retval = mysql_query( $sql);       
    if(! $retval ) 
	{
    die('Could not be deactivated! ' . mysql_error()); 
	}
    //header("location: changePassword1.html");
    echo "account successfully deactivated!";
    }
    ?>
            <div class="container">
	           <table border="0" align="center">
				  <tr>
				     <th>Account type</th>
                     <!--<td ><input id="role" type="text"   name="role"  style="margin-left:100px;width:100%" required></td>-->
                     <td><select id="role" name="role" style="margin-left:100px;width:100%" required>
	                    <option>select</option>
                        <option>nurse</option>
                        <option>lab</option>
                        <option>seeker</option>
	                    <option>stock </option</select>
	                 </td> </tr>  
                  <tr>
				     <th>User name</th>
                     <td ><input id="username" type="text"   name="username"  style="margin-left:100px;width:100%" required></td></tr>  
                  <tr>
				     <th>Password</th>
                     <td><input id="password" type="password"   name="password" style="margin-left:100px;width:100%" required></td></tr>	  
	           </table>	      
            </div>
            <div class="container" style="background-color:#f1f1f1">
	           <input type="submit" name="deactivate" value="deactive" id="deactivate" style="width:50%;color:white;background-color:green;height:45px"/>
     	       <button type="button" onclick="document.getElementById('id01').style.display='none'" 
		       class="cancelbtn" id="btn" style="background-color:red;">Cancel</button><br> 
	           <br><br>	  
            </div>
         </form>
      </div>
	  <div id="id04" class="modal">
         <form class="modal-content animate" action="" method="POST">
	        <div class="imgcontainer">
               <span onclick="document.getElementById('id04').style.display='none'" class="close" title="Close Modal">&times;</span>
               <h2 color="blue" id="loginform"> Activate account Here</h2>
            </div>
			<?php
include 'connection/config.php';

if(isset($_POST['activate'])){
	//$url=$_POST['urllogin'];
	$role=$_POST['role'];
    $username=$_POST['username'];
    $pass=$_POST['password'];
	$pa = md5($pass);
	$ac="Deactive";
	$acc="Active";
	$sql = "UPDATE account SET action ='$acc'  WHERE AccountType = '$role' and Username='$username' and Password='$pa' and action='$ac'" ;
    $retval = mysql_query( $sql);       
    if(! $retval ) 
	{
    die('Could not be activated : ' . mysql_error()); 
	}
    //header("location: changePassword1.html");
    echo "account successfully activated!";
    }
    ?>
            <div class="container">
	           <table border="0" align="center">
				  <tr>
				     <th>Account type</th>
                     <td><select id="role" name="role" style="margin-left:100px;width:100%" required>
	                    <option>select</option>
                        <option>nurse</option>
                        <option>lab</option>
                        <option>seeker</option>
	                    <option>stock </option</select>
	                 </td> </tr>  
                  <tr>
				     <th>User name</th>
                     <td ><input id="username" type="text"   name="username"  style="margin-left:100px;width:100%" required></td></tr>  
                  <tr>
				     <th>Password</th>
                     <td><input id="password" type="password"   name="password" style="margin-left:100px;width:100%" required></td></tr>	  
	           </table>	      
            </div>
            <div class="container" style="background-color:#f1f1f1">
	           <input type="submit" name="activate" value="active" id="activate" style="width:50%;color:white;background-color:green;height:45px"/>
     	       <button type="button" onclick="document.getElementById('id04').style.display='none'" 
		       class="cancelbtn" id="btn" style="background-color:red;">Cancel</button><br> 
	           <br><br>	  
            </div>
         </form>
      </div>
      <div id="id02" class="modal"> 
         <form class="modal-content animate" action="" method="POST" name="f1" onsubmit="return validateForm(this);">
            <div class="imgcontainer">
               <span onclick="document.getElementById('id02').style.display='none'" class="close" title="Close Modal">&times;</span>
               <h2 color="blue" id="accountform"> Create Account</h2>
            </div>
            
			<div class="container">
	           <table>
	              <tr>
	                 <th>First name</th>
                     <td> <input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,10}"  
                     name="fname" id="fname" style= "margin-left:100px" required x-moz-errormessage="Please fill your first name."></td>
	              </tr> 
	              <tr>
	                 <th>Last name</th>
                     <td><input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,10}"  
	                 name="lname" id="lname" style= "margin-left:100px" required x-moz-errormessage="Please fill your lastname."></td>
	              </tr> 
	              <tr>
	                 <th>Sex</th>
	                 <td> 
					    <select id="sex" name="sex" style= "margin-left:100px" required x-moz-errormessage="Please select your gender" >
                           <option value="Male">Male</option>
                           <option value="Female">Female</option>
						   <option value="Female">Other</option>
                        </select></td>
	              </tr> 
	              <tr>
	                 <th>Age </th>
                     <td><input type="text" onkeypress="return isNumberKey(event)" 
	                 name="age" id="age" style= "margin-left:100px" required x-moz-errormessage="Please fill age"></td>
	  	          </tr> 
	              <tr>
	                 <th>Email </th>
                     <td> <input type="email"  name="email"id="email" style= "margin-left:100px" required x-moz-errormessage="Please fill out your email"></td>
	  	          </tr> 
		          <tr>		  
	                 <th>Phone  </th>
                     <td> <input type="text" onkeypress="return isNumberKey(event)" pattern="[0-9]{10}" 
	                 name="phone" id="phone" style= "margin-left:100px" required x-moz-errormessage="Please fill out your phone number"></td>
	  	          </tr>  
                  <tr>
		             <th>Country:</th> 
                     <td> <input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,10}"  
                     name="country" id="country" style= "margin-left:100px" required x-moz-errormessage="Please fill out your country name."/></td></tr> 
                  <tr>
				     <th>City:</th>
		             <td><input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,10}"  
                     name="city" id="city" style= "margin-left:100px" required x-moz-errormessage="Please fill out your city name." /></td>  
    	          </tr>		   
		          <tr>
	                 <th>Account type</th>
	                 <td> 
					    <select id="role" name="role" style= "margin-left:100px" required x-moz-errormessage="Please select your gender" >
                           <option value="admin">admin</option>
                           <option value="nurse">nurse</option>
                           <option value="lab">lab</option>
                           <option value="seeker">seeker</option>
	                       <option value="stock">stock</option>
	                    </select>
					 </td>
	              </tr> 
	              <tr>
	                 <th>Username </th>
                     <td><input type="text"onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,10}" 
	                 name="username" id="usermane" style= "margin-left:100px" required x-moz-errormessage="Please fill out your username"></td>
	              </tr> 
	              <tr>
                     <th>Password</th>
                     <td><input type="password"   name="password" id="password" style= "margin-left:100px" required x-moz-errormessage=
					 "Please fill out your password"></td>
	  	          </tr> 
 		             <th>Confirm password</th>
                     <td><input type="password"   name="cpassword" id="cpassword" style= "margin-left:100px" required 
	                 x-moz-errormessage="Please fill out your password"></td></tr>   		  
               </table>
	        </div>	
            <div class="container" style="background-color:#f1f1f1">
	           <input type="submit" name="signup" value="Sign Up" id="btn" style="color:white"/>
               <button type="button" onclick="document.getElementById('id02').style.display='none'" 
	           class="cancelbtn" id="btn" style="background-color:red;">Cancel</button>
            </div>
			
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
<div class="mid">
	<a href="index.php"><h1><u>Back  to home</u></h1></a>
    <div class="mid-right" style="width: 1215px;  border-bottom: 3px solid #483C32; ">
          <h1>News</h1>
		 
         <?php
          $newssql=  mysql_query("SELECT * FROM `news` ORDER BY `Date` DESC");
          while ($newsData=  mysql_fetch_assoc($newssql)){
              $date=$newsData['Date'];
              $Headline=$newsData['Headline'];
              $news=$newsData['News'];
         
         ?>
          <div style="margin-left: 20px;margin-top: 40px;">
          <h2>Date: <?php echo $date?></h2>
          <h4>Headline: <?php echo $Headline?></h4>
          <h4>News: <?php echo $news?> </h4>
          </div> 
          <?php
           }
          ?>
      </div>
    </div>
   <h1 style=" height:100px;margin-top:0px"><font size=7 color=green>
   &nbsp;WELCOME  TO <br>  ADMINISTRATOR PAGE</font></h1>
   <p><img src="image/Adminstrator.png" style="float:center;margin-top:80;margin-left:145px;width:50%;height:350"></p>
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