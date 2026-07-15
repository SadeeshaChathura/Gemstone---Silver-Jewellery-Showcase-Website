<?php 
require_once('../../connection/db.php');

$record = $_POST['recordID'];

$sql = "SELECT * FROM `tour_requests` WHERE `idtbl_tour_requests`='$record'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$obj = new stdClass();
$obj->id = $row['idtbl_tour_requests'];
$obj->cities_towns = $row['cities_towns'];
$obj->beaches = $row['beaches'];
$obj->nature_adventure = $row['nature_adventure'];
$obj->cultural_religious = $row['cultural_religious'];
$obj->unique_experiences = $row['unique_experiences'];
$obj->water_activities = $row['water_activities'];
$obj->special_requests = $row['special_requests'];

echo json_encode($obj);
?>