<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include 'seekerheader.php';
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
<?php
include 'connection/config.php';
if (isset($_POST["Send"]))
{
$pno = $_POST["HIC"];
$hic = $_POST["HIN"];
$pn = $_POST["pn"];
$sex = $_POST["sex"];
$bp = $_POST["bt"];
$b = $_POST["rbt"];
$bc = $_POST["su"];
$cc = $_POST["rt"];
//$prio= $_POST["pr"];
//HI stands for health institution
$stat='yes';
$unread='yes';
$p1='0';
$query="INSERT INTO bloodrequest(HIC,HIN,Patient_name,Sex,Pat_blood_type,Required_blood_type,No_Units_Needed,Request_type,
Request_date,Status,Unread)VALUES('$pno','$hic','$pn','$sex','$bp','$b','$bc','$cc','$stat','$unread','$p1')";
 
$bb=mysql_query($query);

if (!($bb))
{
echo "data Inserted failed".mysql_error();
}
else
{
echo'  <pre> <p class="success">                    <font size="3">You sent blood request successfully <br> We will send blood that meet your request immediately to the HI workers!</font></p></pre>';
         echo' <meta content="20;bloodrequest.php" http-equiv="refresh" />'; 
		}
 }

//mysql_close();
?>
    <form name="accountform"  action=" bloodrequest.php" method="post"  onSubmit="return validate()">
 
                    <h1 align="center" style="color:black">Health institution Blood Request Form</h1>
 
                    <table align="center" width="517" height="257">
   
	  <tr>
        <td width="152" height="24"><b>
        
			
						 <tr>
                        <td><strong>HI Code:</strong></td>
                        <td><input type="text" name ="HIC"  class="Health Institution Code" required ></td>
                        
                      </tr>
                      <tr>
                        <td width="172"><br><strong>HI name:</strong></td>
                        <td width="346"><input type="text" name ="HIN" class="Health Institution Name"onKeyPress="return ValidateAlpha(event)"required ></td>
                      </tr>
                     
                      <tr>
                        <td><label class="contact"><strong>Patient Name:</strong></label></td>
                        <td><input type="text" name ="pn"  onKeyPress="return ValidateAlpha(event)"required></td>
                      </tr>
                       
					   <tr>                  
                    <td><strong>Sex:</strong></td> 
               <td><select size="1" name="sex"  required>
                 <option> </option>
                 <option value="male">male</option>
                    <option value="female">female</option>
                 </select></td>
				  <tr>
                        <td><strong>patient blood type:</strong> </td>
                        <td><select name="bt" size="1" required>
                      <option> </option>
			          <option>A+</option>
			          <option>A-</option>
			          <option>B+</option>
			          <option>B-</option>
			          <option>AB+</option>
			          <option>AB-</option>
					  <option>O+</option>
			          <option>O-</option>
                      </select></td>
                       </tr>
 
						<tr>
	           <td> <strong>required blood type :</strong></td>
			   <td><select name="rbt" style= "margin-left:0px;width:70%;height:45px"  required >
			   <option></option>
			   <?php
			   $query=mysql_query("select * from blood where Blood_status='Available'");
			   while($row=mysql_fetch_array($query)){
				   $bt=$row[Blood_type];
				   echo "<option>$bt</option>";
			   }
			   ?>
			   </select></td>
	        </tr> 
                      <tr>
                   <td height="24"><br>
                   <label class="contact"></label>
                   <strong>Small unit :</strong></b></td>
                   <td><input type="text" name ="su" id="su" onKeyPress="return isNumberKey(event)"required ></td>
                   </tr>
                      <tr>
                        <td> 
                          <strong>Request type:</strong></td> 
		                <td><select name="rt" size="1" required>
                          <option value="select"> </option>
						  <option value="Pregenanet women">Pregenanet women</option>
                          <option value="Accidents">Accidents</option>
						  <option value="Cancer">Cancer</option>
						  <option value="sickle cell">sickle cell</option>
                          <option value="Surgery">Surgery</option>
                        </select></td>
	               </tr>  
 
               <tr>
               		<td><strong>Request date:</strong></td>
                  <td><input type="text" name ="Request Date"  class="Request date" required ></td>
               </tr>
                    
					   <tr>
            </tr><tr></tr><tr><td></td><td><input name="Send" type="submit" value="send" style="margin-top:10px;width:75px">  
			<input name="reset" type="reset" value="reset" style="margin-top:10px;margin-left:25px;width:75px"> </td>
					</tr>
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