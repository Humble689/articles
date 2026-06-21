<?php
require_once 'db.php';

$id = $_POST['id'];
$title = $_POST['title'];
$desc = $_POST['description'];


$sql ="UPDATE article set title ='$title', article_description = '$desc' where id = '$id'";

$result = mysqli_query($conn, $sql);



if($result==true){
    header("Location:readcontroller.php?msg=Article has been Updated");
}else{
    die("Error".mysqli_error($conn));
}