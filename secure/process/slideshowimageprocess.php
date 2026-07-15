<?php
session_start();
if (!isset($_SESSION['userid'])) { header("Location: login.php"); }
require_once('../../connection/db.php');

$userID = $_SESSION['userid'];

if (!empty($_POST['addimageRecordID'])) { $recordID = $_POST['addimageRecordID']; }

    $listimagepath="";
    if (!empty($_FILES["file"]["name"][0])) {
        $error = array();
        $allowedExtensions = array("jpeg", "jpg", "png", "JPEG", "JPG", "PNG"); 
        $target_path = "../../images/uploads/slide/";
    
        foreach ($_FILES["file"]["name"] as $key => $file_name) {
            $imageRandNum = rand(0, 100000000);
    
            $file_tmp = $_FILES["file"]["tmp_name"][$key];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
    
            if (in_array($ext, $allowedExtensions)) {
                // Generate new file name
                $filename = basename($file_name, "." . $ext);
                $newFileName = md5($filename) . date('Y-m-d_h-i-sa') . $imageRandNum . "." . $ext;
                $image_path = $target_path . $newFileName;
    
                // Move the uploaded file
                if (move_uploaded_file($file_tmp, $image_path)) {
                    $listimagepath = substr($image_path, 6);
    
                    // Insert image path into the database
                    $insertbanner = "INSERT INTO `tbl_slideshow_images`(`slider_imagepath`, `status`, `tbl_user_idtbl_user`,`tbl_slideshow_idtbl_slideshow`) VALUES ('$listimagepath', '1', '$userID', '$recordID')";
    
                    if ($conn->query($insertbanner) === true) {
                        header("Location: ../slideshow.php?action=4");
                        exit();
                    } else {
                        header("Location: ../slideshow.php?action=5");
                        exit();
                    }
                }
            } else {
                array_push($error, "$file_name");
            }
        }
    }
  

?>
