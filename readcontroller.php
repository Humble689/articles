<?php 
require_once "db.php";

$sql = "SELECT * FROM article";

$result = mysqli_query($conn, $sql);

$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

// var_dump($data); return



?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Articles</title>
  </head>
  <body> 
    <div class="card-header text-center">
    <h1>ARTICLES</h1>
    </div>
    <?php 
    if(!empty($_GET)){
    
    ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
  <?= $_GET['msg'] ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php } ?>
    <div>
        <a href="index.php">
        <button type="button" class="btn btn-primary btn-lg" > Add article
             
        </button>
        </a>
<!-- <button type="button" class="btn btn-secondary btn-lg">Large button</button> -->
    </div>
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
<div class="container">
    <div class="card shadow">
        <div class="card-body">
<table class="table table-striped table-hover table table-bordered">
  <thead>

    <tr>
      <th scope="col">id</th>
      <th scope="col">Created_on</th>
      <th scope="col">Title</th>
      <th scope="col">Description</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($data as $row) { ?>
    <tr>
      <th scope="row"><?= $row['id']; ?></th>
      <td><?= $row['created_on'] ?></td>
      <td><?= $row['title'] ?></td>
      <td><?= $row['article_description'] ?></td>
      <td>
        <a href="deletecontroller.php?id=<?= $row['id'] ?>">Delete</a>
        &nbsp; &nbsp;
        <a href="updatepage.php?id=<?= $row['id'] ?>">update</a>
      </td>
    </tr>
   <?php } ?>
    
  </tbody>
</table>
    </div>
    </div>
</div>


  </body>
</html>