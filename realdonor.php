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
	  <?php
error_reporting(1);
include("connection/config.php");
if (isset($_POST["collect"]))
{
$did = $_POST["did"];
$dc = $_POST["dc"];
$dt = $_POST["dt"];
$dd = $_POST["dd"];
$ded = $_POST["ded"];

$query="INSERT INTO realdonor(DID,Don_camp,Don_time,Don_date,Don_ex_date) 
VALUES('$did','$dc','$dt','$dd','$ded')";

$rs=mysql_query($query);
if (!($rs))
{
echo "data Insertion failed".mysql_error();            
}
else
{
echo' <pre> <p class="success"><font size="2">You registered donors successfully!</font></p></pre>';
echo' <meta content="20;realdonor.php" http-equiv="refresh" />'; 
}
}
mysql_close($conn);
?>	
 <h1 style=" height:1px;margin-top:0px"><font size=3 color=green>
  Register donor  </font></h1><br>
    <form id="f1" name="f1"   method="post" action="">
	  
	     <table style="margin-top:0px"> 
			<tr>
	           <th style="align:left">Donor ID</th>
			   <td><input type="text" name="did" style= "margin-left:100px;width:90%;height:45px"  required >
			    </td>
               <!--td> <input type="text" onkeypress="return isNumberKey(event)"  pattern="[0-9]{1,10}"  
               name="did" id="did" style= "margin-left:100px;width:90%;height:35px"  required ></td-->
	        </tr> 	        
			 
			<tr>
	           <th style="align:left">Donation camp </th>
               <td> <input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,10}"  
               name="dc" id="dc" style= "margin-left:100px;width:90%;height:35px"   required ></td>
	        </tr> 
	         
		    <tr>
		       <th style="align:left">Donation time </th>
               <td><input type="time"  name="dt" id="dt" style= "margin-left:100px;width:88.5%;height:35px"  required ></td>
	        </tr>  
			<tr>
		       <th style="align:left">Donation date </th>
               <td><input type="date"  name="dd" id="dd" style= "margin-left:100px;width:88.5%;height:35px" 
			   value="<?php echo date("Y-m-d")?>" readonly required="required"  ></td>
	        </tr>  
			<tr>
		       <th style="align:left">Donation ex_date </th>
               <td><input type="date"  name="ded" id="ded" style= "margin-left:100px;width:88.5%;height:35px" 
			   value="<?php echo date("Y-m-d", strtotime('+90 days'));?>" readonly required="required"  ></td>
	        </tr>  
             <tr></tr>
			 <tr></tr>
			 <tr></tr>
			 <tr>
	         <td></td><td> <input type="submit" name="collect" value="Register" id="collect" 
			 style="color:white;background-color:gray;width:80px;margin-left:100px" onclick="return valid(this.form);"  /> 
            <input type="reset" name="clear" id="clear" style="background-color:gray;margin-left:10px;width:80px" value="Clear" ></td></tr>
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

</td>
</tr>
</table>							
<?php
include 'footer.php';
?>
<?php
}
?>