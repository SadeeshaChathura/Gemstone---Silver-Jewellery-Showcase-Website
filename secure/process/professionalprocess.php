<?php
session_start();
if(!isset($_SESSION['userid'])){header ("");}
require_once('../../connection/db.php');//die('bc'); 
$userID=$_SESSION['userid'];
$image_path2='';

$conn->autocommit(FALSE);
$flag = true;

$name = $_POST['name'];
$designation = $_POST['designation'];
$desc = addslashes($_POST['desc']);

$recordOption=$_POST['recordOption'];
if(!empty($_POST['recordID'])){$recordID=$_POST['recordID'];}
$updatedatetime=date('Y-m-d h:i:s');


if($recordOption==1){
    $listimagepath="";
    if(!empty($_FILES["file"]["name"])){
    $error=array();
    $extension=array("jpeg","jpg","png","JPEG","JPG","PNG"); 
    $target_path = "../../images/uploads/professional/";

    $imageRandNum=rand(0,100000000);

    $file_name=$_FILES["file"]["name"];
    $file_tmp=$_FILES["file"]["tmp_name"];
    $ext=pathinfo($file_name,PATHINFO_EXTENSION);

    if(in_array($ext,$extension)){
        if(!file_exists("../../images/uploads/professional/".$file_name)){
            $filename=basename($file_name,$ext);
            $newFileName=md5($filename).date('Y-m-d').date('h-i-sa').$imageRandNum.".".$ext;
            move_uploaded_file($file_tmp=$_FILES["file"]["tmp_name"],"../../images/uploads/professional/".$newFileName);
            $image_path=$target_path.$newFileName;
            copy ($image_path , "../../images/uploads/professional/".$newFileName);
        }
        else{
            $filename=basename($file_name,$ext);
            $newFileName=md5($filename).date('Y-m-d').date('h-i-sa').$imageRandNum.time().".".$ext;
            move_uploaded_file($file_tmp=$_FILES["file"]["tmp_name"],"../../images/uploads/professional/".$newFileName);
            $image_path=$target_path.$newFileName;
            copy ($image_path , "../../images/uploads/professional/".$newFileName);
        }
        $listimagepath=substr($image_path,6);
    }
    else{
        array_push($error,"$file_name, ");
    }
}

    $insertround="INSERT INTO `tbl_professional`(`member_name`, `imagepath`, `designation`,`description`, `status`, `tbl_user_idtbl_user`) VALUES ('$name','$listimagepath','$designation','$desc','1','$userID')";
    $conn->query($insertround);
    $last_id=$conn->insert_id;

    if($flag==true){
        mysqli_commit($conn);
        header("Location:../professional.php?action=4");
    }
    else{
        mysqli_rollback($conn);
        header("Location:../professional.php?action=5");
    }
}
else{
    $updateround="UPDATE `tbl_professional` SET `member_name`='$name',`designation`='$designation',`description`='$desc',`tbl_user_idtbl_user`='$userID' WHERE `idtbl_professional`='$recordID'";
    $conn->query($updateround);

    $listimagepath="";
    if(!empty($_FILES["file"]["name"])){
    $error=array();
    $extension=array("jpeg","jpg","png","JPEG","JPG","PNG"); 
    $target_path = "../../images/uploads/professional/";

    $imageRandNum=rand(0,100000000);

    $file_name=$_FILES["file"]["name"];
    $file_tmp=$_FILES["file"]["tmp_name"];
    $ext=pathinfo($file_name,PATHINFO_EXTENSION);

    if(in_array($ext,$extension)){
        if(!file_exists("../../images/uploads/professional/".$file_name)){
            $filename=basename($file_name,$ext);
            $newFileName=md5($filename).date('Y-m-d').date('h-i-sa').$imageRandNum.".".$ext;
            move_uploaded_file($file_tmp=$_FILES["file"]["tmp_name"],"../../images/uploads/professional/".$newFileName);
            $image_path=$target_path.$newFileName;
            copy ($image_path , "../../images/uploads/professional/".$newFileName);
        }
        else{
            $filename=basename($file_name,$ext);
            $newFileName=md5($filename).date('Y-m-d').date('h-i-sa').$imageRandNum.time().".".$ext;
            move_uploaded_file($file_tmp=$_FILES["file"]["tmp_name"],"../../images/uploads/professional/".$newFileName);
            $image_path=$target_path.$newFileName;
            copy ($image_path , "../../images/uploads/professional/".$newFileName);
        }
        $listimagepath=substr($image_path,6);

        $updateimage="UPDATE `tbl_professional` SET `imagepath`='$listimagepath' WHERE `idtbl_professional`='$recordID'";
        $conn->query($updateimage);
    }
    else{
        array_push($error,"$file_name, ");
    }
}

    if($flag==true){
        mysqli_commit($conn);
        header("Location:../professional.php?action=6");
    }
    else{
        mysqli_rollback($conn);
        header("Location:../professional.php?action=5");
    }
}

?>