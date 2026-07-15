<?php 
require_once('../../connection/db.php');

$record=$_POST['recordID'];

$sql="SELECT * FROM `tbl_request` WHERE `idtbl_request`='$record'";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

$obj=new stdClass();
$obj->id=$row['idtbl_request'];
$obj->name=$row['name'];
$obj->email=$row['email'];
$obj->startdate=$row['startdate'];
$obj->enddate=$row['enddate'];
$obj->adult=$row['adult'];
$obj->child=$row['child'];
$obj->roundtour=$row['roundtour'];
$obj->othermsg=$row['othermsg'];


echo json_encode($obj);
?>