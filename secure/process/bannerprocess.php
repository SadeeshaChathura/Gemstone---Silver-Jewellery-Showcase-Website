<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}   
require_once('../../connection/db.php');

$userID = $_SESSION['userid'];
$conn->autocommit(FALSE);

try {
    $web_images = [];
    $mobile_images = [];

    // Upload directories (relative to this file)
    $uploadDirWeb = "../../images/banner/web/";
    $uploadDirMobile = "../../images/banner/mobile/";

    // Create directories if not exist
    if (!is_dir($uploadDirWeb)) mkdir($uploadDirWeb, 0777, true);
    if (!is_dir($uploadDirMobile)) mkdir($uploadDirMobile, 0777, true);

    // Handle Web Images
    if (!empty($_FILES['web_images']['name'][0])) {
        foreach ($_FILES['web_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['web_images']['error'][$key] === 0) {
                $fileName = time() . "_" . basename($_FILES['web_images']['name'][$key]);
                $targetPath = $uploadDirWeb . $fileName;
                if (move_uploaded_file($tmp_name, $targetPath)) {
                    // Save relative path for displaying in <img>
                    $web_images[] = "images/banner/web/" . $fileName;
                }
            }
        }
    }

    // Handle Mobile Images
    if (!empty($_FILES['mobile_images']['name'][0])) {
        foreach ($_FILES['mobile_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['mobile_images']['error'][$key] === 0) {
                $fileName = time() . "_" . basename($_FILES['mobile_images']['name'][$key]);
                $targetPath = $uploadDirMobile . $fileName;
                if (move_uploaded_file($tmp_name, $targetPath)) {
                    // Save relative path
                    $mobile_images[] = "images/banner/mobile/" . $fileName;
                }
            }
        }
    }

    // Insert into DB
    $sql = "INSERT INTO tbl_banner (web_images, mobile_images, status, insertdatetime, tbl_user_idtbl_user) 
            VALUES (?, ?, 1, NOW(), ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", json_encode($web_images), json_encode($mobile_images), $userID);
    $stmt->execute();

    mysqli_commit($conn);
    header("Location: ../banner.php?action=4");
    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);
    error_log("Error: " . $e->getMessage());
    header("Location: ../banner.php?action=5");
    exit();
}
