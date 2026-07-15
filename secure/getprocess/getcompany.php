<?php 
require_once('../../connection/db.php');

$record=$_POST['recordID'];

$sql="SELECT * FROM `tbl_companyinfo` WHERE `idtbl_companyinfo`='$record'";
$result=$conn->query($sql);
$row=$result->fetch_assoc();

$obj=new stdClass();
$obj->id=$row['idtbl_companyinfo'];
$obj->company=$row['company_name'];
$obj->address1=$row['company_address1'];
$obj->address2=$row['company_address2'];
$obj->city=$row['company_address3'];
$obj->postalcode=$row['company_address4'];
$obj->contact=$row['company_mobilenum'];
$obj->facebook=$row['company_fb'];
$obj->instagram=$row['company_instagram'];
$obj->twitter=$row['company_twitter'];
$obj->email=$row['company_email'];
$obj->desc=$row['description'];
$obj->aboutus=$row['aboutus'];
$obj->contactus=$row['contactus'];
$obj->country=$row['country'];
$obj->logo=$row['logo'];
$obj->whatsapp=$row['whatsapp'];

echo json_encode($obj);
?>