<?php 
session_start();
if(!isset($_SESSION['userid'])){header("Location:../index.php");exit;}
require_once('../../connection/db.php');

$userID = $_SESSION['userid'];
$updatedatetime = date('Y-m-d h:i:s');

$record = $_GET['record'];
$type = $_GET['type'];

if ($type == 1) { $value = 1; }
else if ($type == 2) { $value = 2; }
else if ($type == 3) { $value = 3; }
else { $value = 2; }

$sql = "UPDATE `tbl_category` SET `status`='$value' WHERE `idtbl_category`='$record'";
if ($conn->query($sql) === true) {
    header("Location:../category.php?action=$type");
} else {
    header("Location:../category.php?action=5");
}
exit;
