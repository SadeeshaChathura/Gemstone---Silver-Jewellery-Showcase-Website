<?php
session_start();
if(!isset($_SESSION['userid'])){header ("");}
require_once('../../connection/db.php');//die('bc'); 
$userID=$_SESSION['userid'];

$welcomeDesc = addslashes($_POST['welcomeDesc']);
$metaDesc = addslashes($_POST['metaDesc']);
$metaKeywords = addslashes($_POST['metaKeywords']);
$recordOption=$_POST['recordOption'];
if(!empty($_POST['recordID'])){$recordID=$_POST['recordID'];}

if($recordOption==1){
    $insertother="INSERT INTO `tbl_index`(`welcomenote`, `metakeywords`, `metadesc`, `status`, `tbl_user_idtbl_user`) VALUES ('$welcomeDesc','$metaKeywords','$metaDesc','1','$userID')";
    if($conn->query($insertother)==true){        
        header("Location:../indexdetail.php?action=4");
    }
    else{
        header("Location:../indexdetail.php?action=5");
    }
}
else{
    $updateother="UPDATE `tbl_index` SET `welcomenote`='$welcomeDesc',`metakeywords`='$metaKeywords',`metadesc`='$metaDesc',`tbl_user_idtbl_user`='$userID' WHERE `idtbl_index`='$recordID'";
    if($conn->query($updateother)==true){        
        header("Location:../indexdetail.php?action=6");
    }
    else{
        header("Location:../indexdetail.php?action=5");
    }
}

?>