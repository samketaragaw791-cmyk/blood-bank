<?php
session_start();
include 'connection/config.php';
if($log != "log"){
	header ("Location: viewdonor_registration.php");
}
$did = $_REQUEST['key'];
$SQL = "DELETE FROM donor_registration WHERE DID = '$d'";
mysql_query($SQL);
mysql_close($db_handle);

print "<script>location.href = 'viewdonor_registration.php'</script>";
?>