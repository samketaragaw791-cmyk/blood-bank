<?php
session_start();
include 'connection/config.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  
  <head>
      <link rel="shortcut icon" HREF="image/bbbb.jpg" />
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <title>Debretabor blood bank</title>
	  
	  
	  <link href="css/style.css" rel="stylesheet" type="text/css"> 
      <link href="stylesheets/user_styles.css" rel="stylesheet" type="text/css" media="screen" />
      <link rel="Stylesheet" type="text/css" href="setting1.css"> 
    	  	    
   <link rel="stylesheet" type=" text/css"  href="css/nav.css">    
   </head>

   <body>
   
   <center>
    <table style="border:1px solid #F0FFFF;border-radius:5px;margin-top:10px;margin-bottom:10px " bgcolor="white" width="95%">
      <tr>
         <td id="hth" colspan="2" bgcolor="white" height="100px" style="border:0px solid black;border-radius:5px">
         <img style="border-radius:5px;background-color:green" width="15%" height="100px" src="image/bbbb.jpg">
         <img style="border-radius:5px" width="84.65%" height="100px" src="image/AAA.png"> 
         </td>
      </tr>
     
	  <tr bgcolor="white">
         <td colspan="2" height="60px">
         <p align="left">
               
	    <div id="Menu">	
	  
		   <table width="1200px" height="10px" id="tmen">
              <tr style="text-align:center" id="men">
                     
	<div id="wrap">
    <ul class="navbar" style="margin-left:20%" >
	  <li><a href="index.php" style="color:blue;">Home</a></li> 
	  <li><a href="#"title="Create Account" style="color:blue">Donor</a>
      <ul>
      <li><a href ="donorregister.php" style="height:35px">Register</a></li>
	  <li><a href =" donationrequest.php" style="height:35px">Send request</a></li>
	  <li><a href ="viewappointmentdonor.php" style="height:35px">View appointment</a></li>
 
	  </ul>
	  </li>
	  
	  <li><a href="sendfeedback.php" style="color:blue;">Feedback</a></li> 
	  <li><a href="help/donorusermanual.pdf" style="color:blue;">Help</a></li> 	  
	   <li><a href="#"title="Create Account" style="color:blue">Language</a>
      <ul>
	  <li><a href="donorregister.php" style="height:35px">English</a></li>
	  <li><a href="donorregisterA.php" style="height:35px">አማርኛ</a></li>
      </ul>
	  </li>
      <li><a href="login.php" style="color:blue;">Login</a></li> 
	  </ul> 	   
     </div> 
              </tr>
           </table>
   
    </div>
     
	</p>
 
    </td>
    </tr>
   
    <tr>
       <td valign="top" width="250px" bgcolor="white">
<img src="image\a.jpg"width="100%"height="100">
  <div class="mid-right" style=" width:275px; height:450px; border-bottom: 1px solid #483C32;		
	margin-left:0%;
		border:solid 1px #dldbeg;
		overflow:scroll;
		overflow-x:scroll; ">	
         <h1 align="center"><marquee behavior="alternate" direction="right"  bgcolor="white" scrollamount="1" width="300" height="36"> News</marquee></h1>
         <?php
          $newssql=  mysql_query("SELECT * FROM `news` ORDER BY `Date` DESC");
          while ($newsData=  mysql_fetch_assoc($newssql)){
              $date=$newsData['Date'];
              $Headline=$newsData['Headline'];
              $news=$newsData['News'];
         
         ?>
          <div style="margin-left: 20px;margin-top: 40px;width:100%">
          <h2 style="color:black;text-align:left;">  <?php echo $date?></h2> 
          <h4 style="color:black;text-decoration:underline;text-align:left"><?php echo $Headline?></h4> 
          <h5 style=" letter-spacing: 1px;word-spacing:3px;"><?php echo $news?> </h5>
          </div> 
          <?php
           }
          ?>
      </div>	
		<p style="margin-left:5px;"></p>		
       </td>
       <td  style="border:0px solid #3366CC;border-radius:5px;">
 
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
<?php
error_reporting(1);
include("connection/config.php");
if(isset($_POST['register'])){
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$sex=$_POST['sex'];
$age=$_POST['age'];
$occ=$_POST['occupation'];
$we=$_POST['weight'];
$phone=$_POST['phone'];
$email=$_POST['email'];
if($age>=18 && $age<=65 && $we>=45){
$reg ="INSERT INTO donor_registration (Fname,Lname,Sex,Age,Occupation,Bweight,Pnumber,Email)
VALUES ( '$fname','$lname','$sex','$age','$occ','$we','$phone','$email')";
/*$ac ="INSERT INTO account VALUES ('$id','$username','$password','$email','$role','Active')";
$cuu=mysql_query($cu) or die(mysql_error());*/
$rev=mysql_query($reg) or die(mysql_error());
if(!$rev){
	echo "Error happen ???";
}
	else{
	    
		$sel=mysql_query("select * from donor_registration where Fname='$fname' && Lname='$lname' && Email='$email'");
		$co=mysql_num_rows($sel);
		if($co>0)
		{
		$row=mysql_fetch_array($sel);	
		$did=$row['DID'];	
		echo "<script>alert('Donor registered successfully and your DID is {$did} !!!')</script>"; 
		}
		header("location:donorregister.php");
	}
}
else {
echo "<script>alert('Check your age and body weight! your age is in between 18 and 65 and body weight must be greater than 45 kg.')</script>";     
}
}
?>
         <div class="modal-content ">			
		    <div class="modal-header">		
			   <div class="modal-title"><h2 style="margin-left:80;margin-top:0px"> Donor registration</h2></div>	
			</div>

<div class="modal-body">					
			 <!--  wrapper -->
   <div id="wrapper">
      <div class="panel-heading">                      
         <form id="f1" name="f1" class="formular" method="post" action="" onsubmit="return validate();">
	     <table> 
	        <tr>
	           <th style="align:left">First name</th>
               <td> <input type="text" onkeypress="return ValidateAlpha(event)" pattern="[a-zA-Z]{3,10}"  
            name="fname" id="fname" style= "margin-left:100px;width:90%;height:35px" required></td>
	        </tr> 
	        <tr>
	        <th style="align:left">Last name</th>
            <td><input type="text" onkeypress="return ValidateAlpha(event)"  pattern="[a-zA-Z]{3,10}"  
	        name="lname" id="lname" style= "margin-left:100px;width:90%;height:35px" required></td>
	        </tr> 
	        <tr>
	           <th style="align:left">Sex</th>
	           <td> 
			      <select id="sex" name="sex" style= "margin-left:100px;width:91.5%;height:35px" required >
                     <option value="select"> </option>
				     <option value="Male">Male</option>
                     <option value="Female">Female</option> 
                  </select>
			   </td>
	        </tr> 
	        <tr>
	           <th style="align:left">Age </th>
               <td><input type="number" min="18" max="65" onkeypress="return isNumberKey(event)" 
	           name="age" id="age" style= "margin-left:100px;width:90%;height:35px" required ></td>
	  	    </tr> 
		    <tr>
		       <th style="align:left">Occupation </th>
               <td><input type="text" onkeypress="return ValidateAlpha(event)"  pattern="[a-zA-Z]{3,10}" 
	           name="occupation" id="occupation" style= "margin-left:100px;width:90%;height:35px"  required></td>
	        </tr>
		    <tr>
		       <th style="align:left">Weight </th>
               <td><input type="number" min="45" onkeypress="return isNumberKey(event)"  pattern="[0-9]{2,3}" 
	           name="weight" id="weight" style= "margin-left:100px;width:90%;height:35px"  required></td>
	        </tr>
            <tr>		  
	           <th>Phone number </th>
               <td> <input type="text" onkeypress="return isNumberKey(event)"  pattern="[0-9]{10}" 
	           name="phone" id="phone" style= "margin-left:100px;width:90%;align:left;height:35px"  required></td>
	  	    </tr> 
		    <tr>
	           <th>Email </th>
               <td> <input type="email"  name="email"id="email" style= "margin-left:100px;width:90%;height:35px;align:left;" required></td>
	     	  </tr>  
			  <tr></tr></table>
			  <div class="container" style="background-color:#f1f1f1">
			  <input type="submit" name="register" value="Register" id="btn" style="color:white;background-color:gray;margin-left:24.5%;width:55px" 
			  onsubmit="return validate();"/>
			  <input type="reset" name="reset" value="Clear" id="btn" style="color:white;background-color:gray;margin-left:13px"/> 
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
    if (charCode > 31 && (charCode < 48 || charCode > 57))
	{
	alert("only number is allowed!")
    return false;
    }  
    }
	  
    </script>
	</form>
	     </div> 
       </td>
    </tr>
</table>
<?php
include 'footer.php';
?>