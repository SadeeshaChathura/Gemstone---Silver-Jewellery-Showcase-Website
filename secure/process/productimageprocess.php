<?php
session_start();
if(!isset($_SESSION['userid'])){header("Location:../index.php");exit;}
require_once('../../connection/db.php');

$productID = $_POST['productID'];
$updatedatetime = date('Y-m-d h:i:s');

$flag = true;
$imagePaths = [];

if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
    $uploadDir = '../../images/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    foreach ($_FILES['images']['name'] as $index => $fileName) {
        if ($_FILES['images']['error'][$index] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['images']['tmp_name'][$index];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            $check = getimagesize($tmpName);
            if ($check !== false && in_array($fileExtension, $allowedExtensions, true)) {
                $uniqueName = uniqid() . '_' . basename($fileName);
                $targetPath = $uploadDir . $uniqueName;
                if (move_uploaded_file($tmpName, $targetPath)) {
                    $imagePaths[] = 'images/uploads/' . $uniqueName;
                } else {
                    $flag = false;
                }
            } else {
                $flag = false;
            }
        }
    }
}

if ($flag && !empty($imagePaths)) {
    foreach ($imagePaths as $path) {
        $insertImage = "INSERT INTO `tbl_product_images`(`tbl_product_idtbl_product`, `image_path`, `status`, `insertdatetime`) VALUES ('$productID','$path','1','$updatedatetime')";
        if ($conn->query($insertImage) !== true) {
            $flag = false;
            break;
        }
    }
}

if ($flag) {
    echo 'success';
} else {
    echo 'error';
}
