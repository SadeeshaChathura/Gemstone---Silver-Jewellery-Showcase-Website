<?php 
require_once('../../connection/db.php');


$record=$_POST['recordID'];

$sql="SELECT `image_path`, `idtbl_testimonial` FROM `tbl_testimonial` WHERE `idtbl_testimonial`='$record'";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

if(!empty($row['image_path'])){
    echo $row['image_path'];
}
else{
    echo '';
}
?>