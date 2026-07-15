<?php 
require_once('../../connection/db.php');

$productID = $_POST['productID'];

$sql = "SELECT certificate FROM tbl_product WHERE idtbl_product='$productID' AND status=1";
$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);