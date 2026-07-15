<?php 
require_once('../../connection/db.php');

$record=$_POST['recordID'];

$sql="SELECT * FROM `tbl_slideshow` WHERE `idtbl_slideshow`='$record'";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

$obj=new stdClass();
$obj->id=$row['idtbl_slideshow'];
$obj->title=$row['title'];
$obj->subtitle=$row['subtitle'];
$obj->subtitle2=$row['subtitle2'];
$obj->description=$row['description'];

echo json_encode($obj);
?>