<?php 
session_start();
if(!isset($_SESSION['userid'])){header ("Location:index.php");}
require_once('../../connection/db.php');
$userID=$_SESSION['userid'];

$recordOption=$_POST['recordOption'];
if(!empty($_POST['recordID'])){$recordID=$_POST['recordID'];}
$name=$_POST['accountname'];
$nic=$_POST['accountnic'];
$username=$_POST['username'];
if(!empty($_POST['password'])){$password=$_POST['password'];$password = password_hash($password, PASSWORD_DEFAULT);}else{$password='';}
$usertype=$_POST['usertype'];
$country=$_POST['country'];
$updatedatetime=date('Y-m-d h:i:s');

if($recordOption==1){
    $insert="INSERT INTO `tbl_user`(`name`, `nicno`, `username`, `password`, `status`, `updatedatetime`, `tbl_user_type_idtbl_user_type`) VALUES ('$name','$nic','$username','$password','1','$updatedatetime','$usertype')";
    if($conn->query($insert)==true){        
        header("Location:../useraccount.php?action=4");
    }
    else{header("Location:../useraccount.php?action=5");}
}
else{
    if($password!=''){
        $update="UPDATE `tbl_user` SET `name`='$name',`nicno`='$nic',`username`='$username',`password`='$password',`updatedatetime`='$updatedatetime',`tbl_user_type_idtbl_user_type`='$usertype' WHERE `idtbl_user`='$recordID'";
    }
    else{
        $update="UPDATE `tbl_user` SET `name`='$name',`nicno`='$nic',`username`='$username',`updatedatetime`='$updatedatetime',`tbl_user_type_idtbl_user_type`='$usertype' WHERE `idtbl_user`='$recordID'";
    }
    if($conn->query($update)==true){    
        $updatecus="UPDATE `tbl_customer` SET `nicno`='$nic' WHERE `tbl_user_idtbl_user`='$recordID'";
        $conn->query($updatecus);
        
        header("Location:../useraccount.php?action=6");
    }
    else{header("Location:../useraccount.php?action=5");}
}
?>