<?php 
session_start();
if(!isset($_SESSION['userid'])){header ("Location:../index.php");}
require_once('../../connection/db.php');

$record=$_GET['record'];

$sql="UPDATE `tour_requests` SET `confirm_status`='1' WHERE `idtbl_tour_requests`='$record'";
if($conn->query($sql)==true){header("Location:../tourinquiry.php?action=9");}
else{header("Location:../tourinquiry.php?action=5");}
?>