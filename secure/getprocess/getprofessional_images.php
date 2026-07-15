<?php 
require_once('../../connection/db.php');

$record=$_POST['recordID'];

$sql="SELECT `imagepath` FROM `tbl_professional` WHERE `idtbl_professional`='$record' AND `status`=1";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

if(!empty($row['imagepath'])){
    echo $row['imagepath'];
}
else{
    echo '';
}
?>