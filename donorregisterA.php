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
      <link href="css/left_item.css" rel="stylesheet" type="text/css">
      <link href="css/hover_dropdown.css" rel="stylesheet" type="text/css" />
      <link href="css/Login-style.css" rel="stylesheet" type="text/css">
      <script src="js/jquery-1.12.1.min.js"></script>
      <script src="bootstrap-3.3.6-dist/bootstrap-3.3.6-dist/js/bootstrap.min.js"></script>

     <!--For the slide-->
      <link href="css/slide-style.css" rel="stylesheet" type="text/css" media="all" />
      <script src="js/jquery.min.js"></script>
      <script type="text/javascript" src="js/jquery.flexisel.js"></script>
      <link href="stylesheets/user_styles.css" rel="stylesheet" type="text/css" media="screen" />
  
      <script src="validation.js" type="text/javascript"></script>
      <link rel="Stylesheet" type="text/css" href="setting1.css"><body>
      <link href="style.css" rel="stylesheet" type="text/css" media="screen" />
	  	    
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
	  <li><a href="indexA.php" style="color:blue;">ዋና</a></li> 
	  <li><a href="#"title="Create Account" style="color:blue">ደም ለጋሽ</a>
      <ul>
      <li><a href ="donorregisterA.php" style="height:35px">ተመዝገብ</a></li>
	  <li><a href =" donationrequestA.php" style="height:35px">መጠይቅ ላክ</a></li>
	  <li><a href ="viewappointmentdonorA.php" style="height:35px">ቀጠሮ እይ</a></li>
	  <!--onclick="document.getElementById('id04').style.display='block'"-->
	  </ul>
	  </li>
	  <li><a href="sendfeedbackA.php" style="color:blue;">አስተያየት ስጥ</a>
	 
	   </li> 
	  <li><a href="help/donorusermanual.pdf" style="color:blue;">ርዳታ</a></li> 	  
	   <li><a href="#"title="Create Account" style="color:blue">ቋንቋ</a>
      <ul>
	  <li><a href="donorregister.php" style="height:35px">English</a></li>
	  <li><a href="donorregisterA.php" style="height:35px"> አማርኛ</a></li>
      </ul>
	  </li>
	  </ul> 	   
     </div> 
                  </tr>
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
          <h1 align="center"><marquee behavior="alternate" direction="right"  bgcolor="white" scrollamount="1" width="300" height="36"> አዳዳስ ማስታወቂያዎች</marquee></h1>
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
	    echo "<script>alert('ደም ለመለገስ በትክክል ተመዝግበዋል !')</script>"; 
		header("location:donorregister.php");
	}
}
else {
echo "<script>alert('ይቅርታ ደም ለመለገስ እድሜዎ ከ 18 እስከ 65 መሆንና ክብደትዎ ከ 45 ኪግ በላይ መሆን አለበት!')</script>";     
}
}
?>
         <div class="modal-content ">			
		    <div class="modal-header">		
			   <div class="modal-title"><h2 style="margin-left:80;margin-top:0px"> ደም ለጋሽ ምዝገባ</h2></div>	
			</div>

<div class="modal-body">					
			 <!--  wrapper -->
   <div id="wrapper">
      <div class="panel-heading">                      
         <form id="f1" name="f1" class="formular" method="post" action="" onsubmit="return validate();">
	     <table> 
	        <tr>
	           <th style="align:left">ስም</th>
               <td> <input type="text" name="fname" id="fname" style= "margin-left:100px;width:90%;height:35px" required></td>
	        </tr> 
	        <tr>
	        <th style="align:left">የአባት ስም</th>
            <td><input type="text" name="lname" id="lname" style= "margin-left:100px;width:90%;height:35px" required ></td>
	        </tr> 
	        <tr>
	           <th style="align:left">ጾታ</th>
	           <td> 
			      <select id="sex" name="sex" style= "margin-left:100px;width:91.5%;height:35px" >
                     <option value="select">ምረጥ</option>
				     <option value="Male">ወንድ</option>
                     <option value="Female">ሴት</option> 
                  </select>
			   </td>
	        </tr> 
	        <tr>
	           <th style="align:left">እድሜ </th>
               <td><input type="number" min="18" max="65" name="age" id="age" style= "margin-left:100px;width:90%;height:35px" required ></td>
	  	    </tr> 
		    <tr>
		       <th style="align:left">ስራ </th>
               <td><input type="text" name="occupation" id="occupation" style= "margin-left:100px;width:90%;height:35px" required ></td>
	        </tr>
		    <tr>
		       <th style="align:left">ክብደት </th>
               <td><input type="number" min="45" name="weight" id="weight" style= "margin-left:100px;width:90%;height:35px" required ></td>
	        </tr>
            <tr>		  
	           <th>ስልክ ቁጥር </th>
               <td> <input type="text" onkeypress="return isNumberKey(event)"  pattern="[0-9]{10}" 
	           name="phone" id="phone" style= "margin-left:100px;width:90%;align:left;height:35px" required ></td>
	  	    </tr> 
		    <tr>
	           <th>ኢሜል </th>
               <td> <input type="email"  name="email"id="email" style= "margin-left:100px;width:90%;height:35px;align:left;" ></td>
	     	  </tr>  
			  <tr></tr>
			  <tr> 
	          <td></td><td><input type="submit" name="register" value="መዝግብ" id="btn" style="color:white;background-color:gray;margin-left:100px" 
			  onsubmit="return validate();"/>
			  <input type="reset" name="reset" value="አፅዳ" id="btn" style="color:white;background-color:gray;margin-left:13px"/> 
			  </td></tr>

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
include 'footerA.php';
?>