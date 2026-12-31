<?php
require 'connect.php';
if($_SERVER["REQUEST_METHOD"]=="POST"){
	$festival_name=$_POST['festival_name'];
	$days=$_POST['days'];
	$city_id=$_POST['city_id'];
	

	$sql="INSERT INTO exam_festivals (festival_name, days, city_id)
			VALUES (?, ?, ?)";
	$stmt=$pdo->prepare($sql);
	$stmt->execute([$festival_name, $days, $city_id]);
	header("location: index.php");
	exit();

}
?>