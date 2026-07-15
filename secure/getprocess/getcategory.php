<?php 
require_once('../../connection/db.php');

$record = $_POST['recordID'];
$sql = "SELECT * FROM `tbl_category` WHERE `idtbl_category`='$record'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$obj = new stdClass();
$obj->id = $row['idtbl_category'];
$obj->category_name = $row['category_name'];
$obj->description = $row['description'];

echo json_encode($obj);
