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

   <h1 style=" height:100px;margin-top:0px"><font size=3 color=green>
   &nbsp;WELCOME TO ADMINISTRATOR PAGE</font></h1>
   <p><img src="image/Adminstrator.png" style="float:center;margin-top:80;margin-left:145px;width:50%;height:350"></p>
</td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>