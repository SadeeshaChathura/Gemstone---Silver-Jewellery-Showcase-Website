<?php 
require_once('../../connection/db.php');

$record=$_POST['recordID'];

$sql="SELECT * FROM `tbl_professional` WHERE `idtbl_professional`='$record'";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

$obj=new stdClass();
$obj->id=$row['idtbl_professional'];
$obj->member_name=$row['member_name'];
$obj->designation=$row['designation'];
$obj->desc=$row['description'];

echo json_encode($obj);
?>