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
   <link rel="shortcut icon" HREF="image/bbb.jpg" />
   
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
	   
	  <li><a href="#"title="Create Account" style="color:blue">Donor</a>
      <ul>
	  <li><a href="viewdonationrequest.php">View donation request</a></li>
	  <li><a href="giveappointment.php">Give appointment</a></li>
      <li><a href="realdonor.php" style="height:35px">Register donor</a></li>
	  <li><a href="allupdaterealdonor.php">Update registered donor</a></li>
	  <li><a href="searchrealdonor.php">Search registered donor</a></li>
	  </ul>
	  </li>
		
		<li><a href="#"title="Create Account" style="color:blue">Blood</a>
      <ul>
      <li><a href="collectblood.php" style="height:35px">Register blood</a></li>
	  <li><a href="allupdatecollectblood.php">Update registered blood</a></li>
	  <li><a href="deletecollectedblood.php">Delete registered blood</a></li>
	  <li><a href="searchcollectedblood.php">Search registered blood</a></li>
	  </ul>
	  </li>
	  
	   <li><a href="#"title="Create Account" style="color:blue" >Report</a>
      <ul>
      <li><a href="report1.php" style="height:35px">Generate report</a></li>
	  </ul>
	  </li>
	  <li><a href="index.php" style="color:blue;">News</a></li> 
	  <li><a href="sendfeedback.php" style="color:blue;">Feedback</a></li> 
	  <li><a href="index.php" style="color:blue;">Help</a></li> 	  
	   <li><a href="logout_modal.php"title="Create Account" style="color:blue">Logout</a>
	  </li> 
	  </ul>  
</div>
         </tr>
      </table>  
</p>
</td>
<tr>
   <td valign="top" width="250px" bgcolor="#E0FFFF">
      <div id="sideleft"  style="background-color:#E0FFFF;text-align: center;" ><br>
         <img src="image\a.jpg"width="100%"height="120">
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
<table align="left" width="650px" height="400px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
	  
	  <div class="box-body">
          <div class="schedule-form">
              <?php
			  include 'connection/config.php';
                   $data_title=$_GET['DID'];
                $run=  mysql_query("SELECT * FROM `collectblood` WHERE `DID`='$data_title'") or die("error".  mysql_error());
                if ($mov_data=  mysql_fetch_assoc($run)){
                    $DID=$mov_data['DID'];
                    $type=$mov_data['Blood_type'];
                    $su=$mov_data['Small_unit'];
                    $cb=$mov_data['Collected_by'];
					$cd=$mov_data['Coll_date'];
                    
                }
               ?>
              <form name="add" action="edit_movie_modal.php" method="get">
                  <input type="hidden" name="orgTitle" value="<?php echo $data_title?>"/>
               <label>Donor ID  :</label><br/>
               <input type="text" name="DID" readonly="" value="<?php echo $_GET['DID'] ?>" required="required"/><br/>           
               <label>Blood type:</label><br/>
               <select name="btype">
                <option><?php echo $type ?></option>
                <option>select</option>
			          <option>A+</option>
			          <option>A-</option>
			          <option>B+</option>
			          <option>B-</option>
			          <option>AB+</option>
			          <option>AB-</option>
					  <option>O+</option>
			          <option>O-</option>
           </select><br/>
           <label>Small unit:</label><br/>
           <input type="text" name="su" value="<?php echo $su ?>" required="required"/><br/>
               <label>Collected by:</label><br/>
               <input type="text" name="mov-length" value="<?php echo $cb ?>" required="required"/><br/>
               <label>Collect date:</label><br/>
               <input type="date" name="cd" value="<?php echo $cd ?>" required="required"/><br/><br/>     
          <input type="submit" name="save" value="Save" class="btn btn-primary" /> 
          <a href="add_movies.php" class="btn btn-default">Cancel</a></div>
</form>
          </div> 
	  
     
</td>
</tr>
</table>							
<table align="right" width="250px" height="550px" bgcolor="#E0FFFF">
   <tr>
      <td><div class="money" style="margin-top:0px;margin-left:12px;height:150;margin-bottom:150px">
	    	<?php
   include 'time.php';
   include 'date.php';
   ?>
<tr><td>
<p> <p><a href="about.php" style="text-decoration:none;color:black ">About Us</a></p><br>
<p><a href="contact.php "style="text-decoration:none;color:black " >Contact Us</a></p><br>
<a href="design.php "style="text-decoration:none;color:black;margin-left:85px" >Designed By</a></p></p>					
</ul></td></tr>
<div class="clearfix"> </div>
</div>
</td></tr>
</table></td>
<tr>
<td align="center" height="30px" style="border:0px solid #3366CC; background-color:black;border-radius:5px" colspan="2">
<font color="white" face="arial" size="3px">Debretabor blood bank &copy; 2019 Copy Right. All Rights Reserved</font></td>
</tr></div>
</table>

</center>
</body>
</html>
<?php
}
?>