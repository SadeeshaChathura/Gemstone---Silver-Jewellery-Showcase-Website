<?php
session_start();
if(!isset($_SESSION['userid'])){header("Location:../index.php");exit;}
require_once('../../connection/db.php');

$userID = $_SESSION['userid'];
$updatedatetime = date('Y-m-d h:i:s');

$recordOption = $_POST['recordOption'];
$recordID = !empty($_POST['recordID']) ? $_POST['recordID'] : '';

$category_name = addslashes(trim($_POST['category_name']));
$description = addslashes(trim($_POST['description']));

$conn->autocommit(FALSE);
$flag = true;

if ($recordOption == '1') {
    $insert = "INSERT INTO `tbl_category`(`category_name`, `description`, `status`, `insertdatetime`, `tbl_user_idtbl_user`) VALUES ('$category_name','$description','1','$updatedatetime','$userID')";
    if ($conn->query($insert) !== true) {
        $flag = false;
    }
} else {
    $update = "UPDATE `tbl_category` SET `category_name`='$category_name', `description`='$description' WHERE `idtbl_category`='$recordID'";
    if ($conn->query($update) !== true) {
        $flag = false;
    }
}

if ($flag) {
    $conn->commit();
    header("Location:../category.php?action=" . ($recordOption == '1' ? '4' : '6'));
} else {
    $conn->rollback();
    header("Location:../category.php?action=5");
}
exit;
