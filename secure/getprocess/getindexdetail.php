<?php 
require_once('../../connection/db.php');

$record=$_POST['recordID'];

$sql="SELECT * FROM `tbl_index` WHERE `idtbl_index`='$record'";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

$obj=new stdClass();
$obj->id=$row['idtbl_index'];
$obj->welcome=$row['welcomenote'];
$obj->metadesc=$row['metadesc'];
$obj->metakeywords=$row['metakeywords'];


echo json_encode($obj);
?>