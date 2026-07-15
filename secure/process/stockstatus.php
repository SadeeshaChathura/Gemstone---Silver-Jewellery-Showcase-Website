<?php
session_start();
if(!isset($_SESSION['userid'])){header("Location:../index.php");exit;}
require_once('../../connection/db.php');

$record = $_GET['record'];

$sql = "SELECT stock_status FROM tbl_product WHERE idtbl_product='$record'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($row['stock_status'] == 1) {
    $value = 2;
} else {
    $value = 1;
}

$update = "UPDATE tbl_product SET stock_status='$value' WHERE idtbl_product='$record'";

if ($conn->query($update) === true) {
    header("Location:../product.php?action=10");
} else {
    header("Location:../product.php?action=5");
}
exit;
?>