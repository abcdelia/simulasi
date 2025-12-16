<?php 
include "koneksi.php";

$title = $_POST['title'];
$description = $_POST['description'];
$category = $_POST['category'];
$status = ('pending');

$sql = "INSERT INTO todo (title,description,category,status) VALUES ('$title','$description','$category','$status')";
$query = mysqli_query($koneksi,$sql);
?>