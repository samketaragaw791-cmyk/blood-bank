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
$bt = $_POST["btype"];
$su = $_POST["su"];
$cb = $_POST["cb"];
$cd = $_POST["cd"];

$query="INSERT INTO collectblood(DID,Blood_type,Small_unit,Collected_by,Coll_date) 
VALUES('$did','$bt','$su','$cb','$cd')";

$rs=mysql_query($query);
if (!($rs))
{
echo "data Insertion failed".mysql_error();            
}
else
{
echo' <pre> <p class="success"><font size="2">You registered the collected blood successfully!</font></p></pre>';
echo' <meta content="20;realdonor.php" http-equiv="refresh" />'; 
}
}
mysql_close($conn);
?>	
        <h1 style=" height:1px;margin-top:0px"><font size=3 color=green>
  Blood collection </font></h1><br>
    <form id="f1" name="f1" class="formular" method="post" action="" >
	  
	     <table style="margin-top:0px"> 
	        <tr>
	           <th style="align:left">Donor ID</th>
			   <td><input type="text" name="did" style= "margin-left:100px;width:90%;height:45px"  required >
			    </td>
               <!--td> <input type="text" onkeypress="return isNumberKey(event)"  pattern="[0-9]{1,10}"  
               name="did" id="did" style= "margin-left:100px;width:90%;height:35px"  required ></td-->
	        </tr> 	  
            <tr>
	           <th style="align:left">Blood type</th>
	           <td> 
			      <select id="btype" name="btype" style= "margin-left:100px;width:90%;height:45px" 
				  required >
                      <option>select</option>
			          <option>A+</option>
			          <option>A-</option>
			          <option>B+</option>
			          <option>B-</option>
			          <option>AB+</option>
			          <option>AB-</option>
					  <option>O+</option>
			          <option>O-</option>
			      </select>
			   </td>
	        </tr> 	        
			<tr>
	           <th style="align:left">Small unit</th>
	           <td> 
			      <select id="su" name="su" style= "margin-left:100px;width:90%;height:45px" required  >
                     <option value="select">Select</option>
				     <option value="350">350</option>
                     <option value="450">450</option> 
                  </select>
			   </td>
	        </tr> 
			<tr>
	           <th style="align:left">Collected by </th>
               <td> <input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,10}"  
               name="cb" id="cb" style= "margin-left:100px;width:90%;height:35px" 
			   value="<?php
			   $user=$_SESSION['sess_user'];
			   /*$query=mysql_query("select * from user where Username=$user");
			   while($row=mysql_fetch_array($query)){
				   $di=$row['Username'];
			   echo "<option>$di</option>";
			   }*/
			   echo "$user";
			   ?>" readonly required  ></td>
	        </tr> 
	         
		    <tr>
		       <th style="align:left">collection date </th>
               <td><input type="date"  name="cd" id="cd" style= "margin-left:100px;width:88.5%;height:35px" value="<?php echo date("Y-m-d")?>" readonly required="required" ></td>
	        </tr>  
             <tr></tr>
			 <tr></tr>
			 <tr></tr>
			 <tr>
	         <td></td><td> <input type="submit" name="collect" value="Collect" id="collect" 
			 style="color:white;background-color:gray;width:80px;margin-left:100px" onsubmit="return validateForm(this);"/> 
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