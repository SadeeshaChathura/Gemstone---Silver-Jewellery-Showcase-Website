<?php
session_start();
if (!isset($_SESSION['userid'])) {
    echo 'error';
    exit;
}

require_once('../../connection/db.php');

$conn->begin_transaction();

$flag = true;

$discountValue = floatval($_POST['discountValue']);
$recordID = intval($_POST['productID']);

$update = "UPDATE tbl_product SET discount = '$discountValue' WHERE idtbl_product = '$recordID'";

if ($conn->query($update) !== TRUE) {
    $flag = false;
}

if ($flag) {
    $conn->commit();
    echo 'success';
} else {
    $conn->rollback();
    echo 'error';
}