<?php

require_once "db.php";

$id = $_GET['id'];

$sql = "DELETE FROM article WHERE id = '$id'";

$result = mysqli_query($conn, $sql);

if($result==TRUE){
    echo "Deleted successfully";
    header("Location:readcontroller.php");
    exit();
} else{
    echo "ErroR". mysqli_error($conn);
}


