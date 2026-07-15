<?php 
session_start();
if(!isset($_SESSION['userid'])){header("Location:../index.php");exit;}
require_once('../../connection/db.php');

$imageID = $_POST['imageID'];
$sql = "UPDATE `tbl_product_images` SET `status`=3 WHERE `idtbl_product_images`='$imageID'";
if ($conn->query($sql) === true) {
    echo 'success';
} else {
    echo 'error';
}
