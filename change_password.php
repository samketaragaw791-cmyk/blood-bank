<?php
session_start();
include("connection/config.php");
	if(isset($_POST['change'])){
    $username=$_POST['un'];
	 $oldPass=$_POST['old_pass'];
	$oldPassword= md5($oldPass);
    $newPass=$_POST['new_pass'];
	$newp = md5($newPass);
    $conPass=$_POST['con_pass'];
	$conp = md5($conPass);
    $username=$_SESSION['sess_user'];
	$act="Active";
    $sql=  mysql_query("SELECT `Password` FROM `account` WHERE `Username`='$username' && `action`='$act'");

    if($passData=  mysql_fetch_assoc($sql)){
        $prevPass=$passData['Password'];
    } 
    if($prevPass==$oldPassword){
	if($newPass==$conPass){
		 $run=  mysql_query("UPDATE `account` SET `Password`='$newp' WHERE `Username`='$username'") or die(mysql_error());
	echo "<script>alert('Password successfully changed!')</script>"; 
	 echo "<script>window.location='changepassword.php';</script>";
	 }else{
                echo "<script>alert('Password donot match!')</script>";
			echo "<script>window.location='changepassword.php';</script>";
	}
    }else{
        echo "<script>alert('Your old password is not correct or the account status is deactive!')</script>";
		echo "<script>window.location='changepassword.php';</script>";
    }
}

?>

