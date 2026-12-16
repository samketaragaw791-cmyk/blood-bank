<?php
session_start();
include 'connection/config.php';
if($log != "log"){
	header ("Location: deletecollectedblood.php");
}
$ctrl = $_REQUEST['key'];
$SQL = "DELETE FROM collectblood WHERE DID = '$ctrl'";
mysql_query($SQL);
mysql_close($db_handle);

print "<script>location.href = 'deletecollectedblood.php'</script>";
?>