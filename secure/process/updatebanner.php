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
    if(isset($_POST['banner_id'], $_POST['old_image'], $_POST['image_type']) && isset($_FILES['new_image'])){
        $bannerId = $_POST['banner_id'];
        $oldImage = $_POST['old_image'];
        $type = $_POST['image_type']; // web or mobile

        // Fetch current images from DB
        $sql = "SELECT web_images, mobile_images FROM tbl_banner WHERE idtbl_banner = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $bannerId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        $images = ($type == 'web') ? json_decode($row['web_images'], true) : json_decode($row['mobile_images'], true);

        // Upload directory - absolute path
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/asian_island/images/banner/" . $type . "/";
        if(!is_dir($uploadDir)){
            mkdir($uploadDir, 0777, true); // create folder if not exists
        }

        $fileName = time() . '_' . basename($_FILES['new_image']['name']);
        $targetFile = $uploadDir . $fileName;
        $relativePath = "images/banner/$type/" . $fileName; // store relative path in DB

        if(move_uploaded_file($_FILES['new_image']['tmp_name'], $targetFile)){
            // Delete old image
            if(file_exists($_SERVER['DOCUMENT_ROOT'] . "/" . $oldImage)){
                unlink($_SERVER['DOCUMENT_ROOT'] . "/" . $oldImage);
            }

            // Replace in array
            $key = array_search($oldImage, $images);
            if($key !== false){
                $images[$key] = $relativePath;
            }

            // Update DB
            $updatedJson = json_encode($images);
            $updateSql = ($type == 'web') ? 
                "UPDATE tbl_banner SET web_images = ? WHERE idtbl_banner = ?" :
                "UPDATE tbl_banner SET mobile_images = ? WHERE idtbl_banner = ?";
            
            $stmt = $conn->prepare($updateSql);
            $stmt->bind_param("si", $updatedJson, $bannerId);
            if($stmt->execute()){
                $conn->commit();
                header("Location: ../banner.php?action=6"); // success
                exit();
            } else {
                throw new Exception("DB update failed");
            }
        } else {
            throw new Exception("File upload failed");
        }
    } else {
        throw new Exception("Invalid request");
    }
} catch (Exception $e) {
    $conn->rollback();
    error_log("Banner update error: " . $e->getMessage());
    header("Location: ../banner.php?action=5"); // error
    exit();
}
