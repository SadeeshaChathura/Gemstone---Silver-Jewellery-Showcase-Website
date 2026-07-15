<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}
require_once('../../connection/db.php');

$userID = $_SESSION['userid'];
$conn->autocommit(FALSE);

// Get form data
$description = addslashes($_POST['description']);
$title = $_POST['title'];
$subtitle = $_POST['subtitle'];
$subtitle2 = $_POST['subtitle2'];
$recordOption = $_POST['recordOption'];
$recordID = $_POST['recordID'] ?? null;

try {
    if ($recordOption == 1) {
        // Insert new record
        $insertbanner = "INSERT INTO `tbl_slideshow`(`title`,`subtitle`,`subtitle2`,`description`, `status`, `tbl_user_idtbl_user`) 
                        VALUES ('$title','$subtitle','$subtitle2','$description', '1', '$userID')";
        if (!$conn->query($insertbanner)) {
            throw new Exception("Failed to insert record");
        }
    } else {
        // Update existing record
        if (empty($recordID)) {
            throw new Exception("Record ID is required for updates");
        }
        
        $updateslide = "UPDATE `tbl_slideshow` 
                       SET `title`='$title', 
                           `subtitle`='$subtitle', 
                           `subtitle2`='$subtitle2',
                           `description`='$description', 
                           `tbl_user_idtbl_user`='$userID' 
                       WHERE `idtbl_slideshow`='$recordID'";
        if (!$conn->query($updateslide)) {
            throw new Exception("Failed to update record");
        }
    }

    mysqli_commit($conn);
    header("Location: ../slideshow.php?action=" . ($recordOption == 1 ? "4" : "6"));
    exit();
} catch (Exception $e) {
    mysqli_rollback($conn);
    error_log("Error: " . $e->getMessage());
    header("Location: ../slideshow.php?action=5");
    exit();
}