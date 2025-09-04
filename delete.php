<?php
	include('connection.php');
	$id=$_REQUEST['id'];
	$con->query("DELETE FROM user WHERE id='$id'");
	header('location:index.php');
?>