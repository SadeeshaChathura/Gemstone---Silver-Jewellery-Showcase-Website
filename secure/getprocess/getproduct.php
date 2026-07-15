<?php 
require_once('../../connection/db.php');

$record = $_POST['recordID'];
$sql = "SELECT * FROM `tbl_product` WHERE `idtbl_product`='$record'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$obj = new stdClass();
$obj->id = $row['idtbl_product'];
$obj->name = $row['name'];
$obj->price = $row['price'];
$obj->discount = $row['discount'];
$obj->color = $row['color'];
$obj->weight = $row['weight'];
$obj->shape = $row['shape'];
$obj->cut = $row['cut'];
$obj->measurements = $row['measurements'];
$obj->species = $row['species'];
$obj->variety = $row['variety'];
$obj->comment = $row['comment'];
$obj->description = $row['description'];
$obj->certificate = $row['certificate'];
$obj->category = $row['tbl_category_idtbl_category'];

echo json_encode($obj);
