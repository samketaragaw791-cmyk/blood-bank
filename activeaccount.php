<?php
include 'connection/config.php';

if(isset($_POST['activate'])){
	//$url=$_POST['urllogin'];
	$role=$_POST['role'];
    $username=$_POST['username'];
    $pass=$_POST['password'];
	$pa = md5($pass);
	$ac= "Active";
	$sql = "UPDATE account SET action = '$ac'  WHERE AccountType = '$role' and Username='$username' and Password='$pass' and action=" Deactive"" ;
    $retval = mysql_query( $sql);       
    if(! $retval ) 
	{
    die('Could not be active : ' . mysql_error()); 
	}
    //header("location: changePassword1.html");
    echo "account successfully activated!";
    }
    ?>