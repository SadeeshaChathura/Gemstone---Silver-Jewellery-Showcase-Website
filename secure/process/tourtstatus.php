<?php 
session_start();
if(!isset($_SESSION['userid'])){header ("Location:../index.php");}
require_once('../../connection/db.php');

$record=$_GET['record'];
$type=$_GET['type'];

if($type==1){$value=1;}
else if($type==2){$value=2;}
else if($type==3){$value=3;}

$sql="UPDATE `tour_requests` SET `status`='$value' WHERE `idtbl_tour_requests`='$record'";
if($conn->query($sql)==true){header("Location:../tourinquiry.php?action=$type");}
else{header("Location:../tourinquiry.php?action=5");}
?>