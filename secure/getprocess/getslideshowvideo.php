<?php 
require_once('../../connection/db.php');


$record=$_POST['recordID'];

$sql="SELECT `video_path`, `idtbl_slideshow` FROM `tbl_slideshow` WHERE `idtbl_slideshow`='$record' AND `status`=1";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

if(!empty($row['video_path'])){
    echo $row['video_path'];
}
else{
    echo '';
}

?>