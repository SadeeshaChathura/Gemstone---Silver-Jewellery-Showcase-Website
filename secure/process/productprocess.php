<?php
session_start();
if(!isset($_SESSION['userid'])){
    header("Location:../index.php");
    exit;
}

require_once('../../connection/db.php');

$userID = $_SESSION['userid'];
$updatedatetime = date('Y-m-d H:i:s');

$recordOption = $_POST['recordOption'];
$recordID = !empty($_POST['recordID']) ? $_POST['recordID'] : '';

$name = addslashes(trim($_POST['name']));
$price = addslashes(trim($_POST['price']));
$discount = addslashes(trim($_POST['discount']));
$color = addslashes(trim($_POST['color']));
$weight = addslashes(trim($_POST['weight']));
$shape = addslashes(trim($_POST['shape']));
$cut = addslashes(trim($_POST['cut']));
$measurements = addslashes(trim($_POST['measurements']));
$species = addslashes(trim($_POST['species']));
$variety = addslashes(trim($_POST['variety']));
$comment = addslashes(trim($_POST['comment']));
$description = addslashes(trim($_POST['description']));
$category = addslashes(trim($_POST['category']));

/* REMOVE FLAG */
$removeCertificate = isset($_POST['remove_certificate']) ? 1 : 0;

$conn->autocommit(FALSE);
$flag = true;

/* =========================
   PRODUCT IMAGES UPLOAD
========================= */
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

/* =========================
   CERTIFICATE HANDLING
========================= */
$certificatePath = null;

/* UPLOAD NEW CERTIFICATE */
if (isset($_FILES['certificate']) && !empty($_FILES['certificate']['name'])) {

    $certDir = '../../images/certificate/';
    if (!is_dir($certDir)) {
        mkdir($certDir, 0755, true);
    }

    $certName = $_FILES['certificate']['name'];
    $certTmp = $_FILES['certificate']['tmp_name'];

    $certExt = strtolower(pathinfo($certName, PATHINFO_EXTENSION));
    $allowedCert = ['jpg', 'jpeg', 'png', 'pdf'];

    if (in_array($certExt, $allowedCert, true)) {

        $uniqueCert = uniqid() . '_' . basename($certName);
        $certPath = $certDir . $uniqueCert;

        if (move_uploaded_file($certTmp, $certPath)) {
            $certificatePath = 'images/certificate/' . $uniqueCert;
        } else {
            $flag = false;
        }

    } else {
        $flag = false;
    }
}

/* =========================
   INSERT / UPDATE PRODUCT
========================= */
if ($flag) {

    if ($recordOption == '1') {

        /* INSERT */
        $insert = "INSERT INTO `tbl_product`
        (`name`, `price`, `discount`, `color`, `weight`, `shape`, `cut`, `measurements`, `species`, `variety`, `comment`, `description`, `certificate`, `tbl_category_idtbl_category`, `status`, `insertdatetime`, `tbl_user_idtbl_user`)
        VALUES
        ('$name','$price','$discount','$color','$weight','$shape','$cut','$measurements','$species','$variety','$comment','$description','$certificatePath','$category','1','$updatedatetime','$userID')";

        if ($conn->query($insert) !== true) {
            $flag = false;
        } else {
            $recordID = $conn->insert_id;
        }

    } else {

        /* CERTIFICATE UPDATE LOGIC */
        $certUpdate = "";

        if (!empty($certificatePath)) {
            $certUpdate = ", `certificate`='$certificatePath'";
        } elseif ($removeCertificate == 1) {
            $certUpdate = ", `certificate`=''";
        }

        /* IMPORTANT: DO NOT DELETE OLD IMAGES */

        /* UPDATE PRODUCT */
        $update = "UPDATE `tbl_product` SET
        `name`='$name',
        `price`='$price',
        `discount`='$discount',
        `color`='$color',
        `weight`='$weight',
        `shape`='$shape',
        `cut`='$cut',
        `measurements`='$measurements',
        `species`='$species',
        `variety`='$variety',
        `comment`='$comment',
        `description`='$description',
        `tbl_category_idtbl_category`='$category'
        $certUpdate
        WHERE `idtbl_product`='$recordID'";

        if ($conn->query($update) !== true) {
            $flag = false;
        }
    }
}

/* =========================
   INSERT NEW IMAGES ONLY
========================= */
if ($flag && !empty($imagePaths) && !empty($recordID)) {

    foreach ($imagePaths as $path) {

        $insertImage = "INSERT INTO `tbl_product_images`
        (`tbl_product_idtbl_product`, `image_path`, `status`, `insertdatetime`)
        VALUES
        ('$recordID','$path','1','$updatedatetime')";

        if ($conn->query($insertImage) !== true) {
            $flag = false;
            break;
        }
    }
}

/* =========================
   COMMIT / ROLLBACK
========================= */
if ($flag) {
    $conn->commit();
    header("Location:../product.php?action=" . ($recordOption == '1' ? '4' : '6'));
} else {
    $conn->rollback();
    header("Location:../product.php?action=5");
}

exit;
?>