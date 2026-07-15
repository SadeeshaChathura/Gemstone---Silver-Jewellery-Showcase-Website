<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("");
}
require_once('../../connection/db.php'); //die('bc'); 
$userID = $_SESSION['userid'];

$conn->autocommit(FALSE);
$flag = true;

$name = $_POST['name'];
$email = $_POST['email'];
$rate = $_POST['rate'];
$updatedatetime=date('Y-m-d h:i:s');
$testimonial = addslashes($_POST['testimonial']);
$recordOption = $_POST['recordOption'];
if (!empty($_POST['recordID'])) {
    $recordID = $_POST['recordID'];
}

if ($recordOption == 1) {
    $inserttestimonial = "INSERT INTO `tbl_testimonial`(`name`, `email`, `review`, `rate`, `status`, `approve_status`, `insertdatetime`) VALUES ('$name', '$email', '$testimonial', '$rate', '1', '1', '$updatedatetime')";

    $conn->query($inserttestimonial);
    $last_id = $conn->insert_id;

    if ($flag == true) {
        mysqli_commit($conn);
        header("Location:../testimonial.php?action=4");
    } else {
        mysqli_rollback($conn);
        header("Location:../testimonial.php?action=5");
    }
} else {
    $updatetestimonial = "UPDATE `tbl_testimonial` SET `name`='$name',`email`='$email',`review`='$testimonial',`rate`='$rate' WHERE `idtbl_testimonial`='$recordID'";
    $conn->query($updatetestimonial);

    if ($flag == true) {
        mysqli_commit($conn);
        header("Location:../testimonial.php?action=6");
    } else {
        mysqli_rollback($conn);
        header("Location:../testimonial.php?action=5");
    }
}
