<?php
session_start();
include 'connection/config.php';
$ctrl = $_REQUEST['key'];
$SQL = "DELETE FROM collectblood WHERE DID = '$ctrl'";
mysql_query($SQL);
mysql_close();

print "<script>location.href = 'viewregisteredblood.php'</script>";
?>