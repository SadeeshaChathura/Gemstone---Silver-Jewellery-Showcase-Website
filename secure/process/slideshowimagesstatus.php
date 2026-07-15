<?php 
session_start();
if(!isset($_SESSION['userid'])){header ("");}
require_once('../../connection/db.php');

$userID=$_SESSION['userid'];
$record=$_POST['recordID'];

$sqldata="SELECT `slider_imagepath` FROM `tbl_slideshow_images` WHERE `idtbl_slideshow_images`='$record'";
$resultdata =$conn-> query($sqldata);
$rowdata=$resultdata->fetch_assoc();

$file='../../'.$rowdata['slider_imagepath'];
unlink($file);  

$sql="UPDATE `tbl_slideshow_images` SET `status`='3' WHERE `idtbl_slideshow_images`='$record'";
if($conn->query($sql)==true){
    $actionObj=new stdClass();
    $actionObj->icon='fa fa-trash-alt';
    $actionObj->title='';
    $actionObj->message='Record Delete Successfully';
    $actionObj->url='';
    $actionObj->target='_blank';
    $actionObj->type='danger';
    echo $actionJSON=json_encode($actionObj);
}
else{
    $actionObj=new stdClass();
    $actionObj->icon='fa fa-exclamation-triangle';
    $actionObj->title='';
    $actionObj->message='Record Error';
    $actionObj->url='';
    $actionObj->target='_blank';
    $actionObj->type='danger';

    echo $actionJSON=json_encode($actionObj);
}
?>