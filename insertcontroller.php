<?php
require_once "db.php";

$title = $_POST['title'];
$desc = $_POST['description'];

$sql = "INSERT INTO article (title, article_description) 
        VALUES ('$title', '$desc')";

$result = mysqli_query($conn, $sql);

if (!$result){
    echo "Failed... " . mysqli_error($conn);
} else {
    echo "Insert was successful";
    header("Location:readcontroller.php?msg=Article created sucessfully");
}
