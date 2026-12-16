<?php
include 'connection/config.php';

if(isset($_POST['login'])){
	$url=$_POST['urllogin'];
	$role=$_POST['role'];
    $username=$_POST['username'];
    $pass=$_POST['password'];
	$p = md5($pass);
    //$roletype=$_POST['role'];
    $run=  mysql_query("SELECT * FROM `account` WHERE `Username`='$username' AND `Password`='$pass' AND `AccountType`='$role' AND `action`='Active' ");
    if($count=  mysql_num_rows($run)>0){
       if($data=  mysql_fetch_assoc($run)){	   
           $roletype=$data['AccountType'];
           $user=$data['Username']; 
		   
		   session_start();
           $_SESSION['sess_user']=$user; 		   
           if($roletype=="admin"){
               header("Location: administratorpage.php");
           }
		   else if ($roletype=="nurse") {
                header("Location: nursepage.php");
           }
		   else if ($roletype=="lab") {
                header("Location: labtechnicianpage.php");
           }
		   else if ($roletype=="seeker") {
                header("Location: bloodseekerpage.php");
           }
		   else if ($roletype=="stock") {
                header("Location: stockmanagerpage.php");
           }
       }
    }
	else {
         echo "<script>alert('Incorrect username or password.try again !!!')</script>"; 
         echo "<script>windows: location='login.php'</script>"; 
      // header('Location:'.$url.'');
    }
} 
?>
