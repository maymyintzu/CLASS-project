<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Category   </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #FFF2D9;
    }

    .sidebar {
      min-height: 100vh;
      background-color: #746C5E;
      padding-top: 20px;
    }

    .sidebar a {
      color: #fff;
      display: block;
      padding: 12px 20px;
      text-decoration: none;
    }

    .sidebar a:hover {
      background-color: #EE9643;
      color: #fff;
    }

    .topbar {
      background-color: #746C5E;
      padding: 15px;
      color: white;
    }
    button.btn-primary {
      background-color: #EE9643;
      border: none;
      border-radius: 10px;
      padding: 10px 30px;
      font-weight: 600;
      width: 100px;
    }
    button.btn-primary:hover {
      background-color: #d87c18;
    }

    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }
    }
  </style>
</head>
<?php
include "dbcon.php";
if(isset($_GET['id'])){
    $id =$_GET['id'];
}
if(isset($_POST['save'])){
    $name =$_POST['cat_name'];

    $sql="UPDATE PRODUCT_CAT  SET PCAT_NAME='$name' WHERE PRODUCT_CATID='$id'";
    mysqli_query($conn,$sql);
    header ("Location:product-category.php");
}


?>
<body>

  <div class="container-fluid">
    <div class="row">
       <?php
     include "sidenav.php";
     ?>
     
      <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="topbar d-flex justify-content-between align-items-center">
          <i class="fa-regular fa-circle-left fa-xl" style="color: #ee9643;"></i>
          <h2 class="m-0">Product Category Lists </h2>
          <span></span>
        </div>
         <?php
          $sql ="SELECT * FROM PRODUCT_CAT WHERE PRODUCT_CATID='$id';";
          $res =mysqli_query($conn,$sql);
          while($data =mysqli_fetch_assoc($res)){
         
         ?>
         <form action="" class="p-3 mt-5" method="post">
  <div class="mb-3 row">
    <label for="inputPassword" class="col-sm-2 col-form-label">Category ID</label>
    <div class="col-sm-10">
      <input type="text" disabled value="<?php echo $data['PRODUCT_CATID'] ?>" name="cat_id" class="form-control">
    </div>
  </div>

  <div class="row g-3 align-items-center mt-5">
    <div class="col-auto">
      <label for="cat_name" class="col-form-label">Category Name</label>
    </div>
    <div class="col-auto">
      <input type="text" name="cat_name" value="<?php echo $data['PCAT_NAME'] ?>" id="inputName" class="form-control" aria-describedby="textHelpInline" style="width: 500px;">
    </div>
  </div>

  <button type="submit" class="btn btn-primary mt-5" name="save">Save</button>
</form>

         <?php } ?>
        
        </main>
 </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
