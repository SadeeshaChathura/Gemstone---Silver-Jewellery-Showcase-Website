<?php
session_start();
if(!isset($_SESSION['userid'])){header ("");}
require_once('../../connection/db.php');
$userID=$_SESSION['userid'];
$image_path2='';

$conn->autocommit(FALSE);
$flag = true;

// File upload handling
$logoPath = '';
if(isset($_FILES['logo']) && $_FILES['logo']['error'] == UPLOAD_ERR_OK) {
    $uploadDir = '../../images/uploads/'; // Relative path from secure folder
    if(!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $fileName = uniqid() . '_' . basename($_FILES['logo']['name']);
    $targetPath = $uploadDir . $fileName;
    
    // Check if image file is a actual image
    $check = getimagesize($_FILES['logo']['tmp_name']);
    if($check !== false) {
        // Allow certain file formats
        $imageFileType = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $flag = false;
            $_SESSION['error'] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        } else {
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
                $logoPath = 'images/uploads/' . $fileName; // Relative path for database
            } else {
                $flag = false;
                $_SESSION['error'] = "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        $flag = false;
        $_SESSION['error'] = "File is not an image.";
    }
}

// Rest of your form data
$company = $_POST['company'];
$address1 = $_POST['address1'];
$address2 = $_POST['address2'];
$city = $_POST['city'];
$postalcode = $_POST['postalcode'];
$contact = $_POST['contact'];
$facebookurl = $_POST['facebookurl'];
$instagramurl = $_POST['instagramurl'];
$twitterurl = $_POST['twitterurl'];
$email = $_POST['email'];
$country = $_POST['country'];
$desc = addslashes($_POST['desc']);
$aboutus = addslashes($_POST['aboutus']);
$contactus = addslashes($_POST['contactus']);
$whatsapp = addslashes($_POST['whatsapp']);
$recordOption=$_POST['recordOption'];
if(!empty($_POST['recordID'])){$recordID=$_POST['recordID'];}
$updatedatetime=date('Y-m-d h:i:s');

if($recordOption==1){
    $insertround="INSERT INTO `tbl_companyinfo`(`company_name`, `logo`, `company_address1`, `company_address2`, `company_address3`, `company_address4`, `country`, `company_mobilenum`, `company_fb`, `company_instagram`, `company_twitter`, `company_email`, `whatsapp`, `description`,`aboutus`,`contactus`, `status`, `insertdatetime`, `tbl_user_idtbl_user`) VALUES ('$company','$logoPath','$address1','$address2','$city','$postalcode','$country','$contact','$facebookurl','$instagramurl','$twitterurl','$email','$whatsapp','$desc','$aboutus','$contactus','1','$updatedatetime','$userID')";
    $conn->query($insertround);
} else {
    // For update, only change logo if a new one was uploaded
    $logoUpdate = !empty($logoPath) ? ", `logo`='$logoPath'" : "";
    $updateround="UPDATE `tbl_companyinfo` SET `company_name`='$company',`company_address1`='$address1',`company_address2`='$address2',`company_address3`='$city',`company_address4`='$postalcode',`company_mobilenum`='$contact',`company_fb`='$facebookurl',`company_instagram`='$instagramurl',`company_twitter`='$twitterurl',`company_email`='$email',`whatsapp`='$whatsapp',`description`='$desc',`aboutus`='$aboutus',`contactus`='$contactus',`updateuser`='$userID',`updatedatetime`='$updatedatetime',`country`='$country' $logoUpdate WHERE `idtbl_companyinfo`='$recordID'";
    $conn->query($updateround);
}

if($flag==true){
    mysqli_commit($conn);
    header("Location:../company.php?action=" . ($recordOption == 1 ? "4" : "6"));
} else {
    mysqli_rollback($conn);
    header("Location:../company.php?action=5");
}
?>