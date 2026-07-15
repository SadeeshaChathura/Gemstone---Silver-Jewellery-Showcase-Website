<?php 
require_once('../../connection/db.php');

$productID = $_POST['productID'];
$sql = "SELECT * FROM `tbl_product_images` WHERE `tbl_product_idtbl_product`='$productID' AND `status`=1 ORDER BY `idtbl_product_images` ASC";
$result = $conn->query($sql);
$images = [];
while ($row = $result->fetch_assoc()) {
    $images[] = $row;
}
echo json_encode($images);
