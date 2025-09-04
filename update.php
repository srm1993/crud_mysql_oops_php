<?php
	include('connection.php');
	$id=$_REQUEST['id'];
	$name=$_REQUEST['name'];
	$email=$_REQUEST['email'];
	$age=$_REQUEST['age'];

	$con->query("UPDATE user SET name='$name', email='$email', age='$age' WHERE id='$id'");
	header('location:index.php');
?>