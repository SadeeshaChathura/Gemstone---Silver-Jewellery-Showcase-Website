<?php 
require_once('../../connection/db.php');

$record=$_POST['recordID'];

$sql="SELECT * FROM `tbl_testimonial` WHERE `idtbl_testimonial`='$record'";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

$obj=new stdClass();
$obj->id=$row['idtbl_testimonial'];
$obj->name=$row['name'];
$obj->email=$row['email'];
$obj->review=$row['review'];
$obj->rate=$row['rate'];


echo json_encode($obj);
?>