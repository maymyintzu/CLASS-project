<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> product</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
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
    h4 {
      font-family: 'Kavoon', serif;
      color: #746C5E;
      margin-bottom: 20px;
    }
    form  {
      max-width: 600px;
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 0 12px rgb(0 0 0 / 0.1);
    }
    .table th{
      background-color: #EE9643;
    }
    
    button.btn-primary {
      background-color: #EE9643;
      border: none;
      border-radius: 20px;
      padding: 10px 30px;
      font-weight: 600;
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
  <?php
 include "dbcon.php";
 if(isset($_POST['save'])){
  $name = $_POST['pro_name'];
  $img = $_POST['pro_img'];
  $det = $_POST['pro_det'];
  $pro_cat = $_POST['pro_cat'];
  $pro_price = $_POST['pro_price'];

  $sql= "INSERT INTO PRODUCT (PRODUCT_NAME,PRODUCT_IMG,PRODUCT_DET,PRODUCT_CAT,PRODUCT_PRICE) VALUES ('$name','$img','$','$pro_cat','$pro_price')";
  mysqli_query($conn,$sql);

 }

  ?>
  <body>

    <div class="container-fluid">
    <div class="row">
       <?php
     include "sidenav.php";
     ?>

      <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="topbar d-flex justify-content-between align-items-center mb-3">
          <i class="fa-regular fa-circle-left fa-xl" style="color: #ee9643;"></i>
          <h2 class="m-0"> Product Lists</h2>
          <span></span>
        </div>

    <form action=""  method="post">
    <div class="mb-3">
      <label for="productName" class="form-label">Product  Name</label>
      <input type="text" class="form-control" id="ProductName" placeholder=" Enter Name" name="pro_name" required />
    </div>

    <div class="mb-3">
      <label for="formFile" class="form-label">Image</label>
      <input class="form-control" type="file" id="FormFile" name="pro_img" required>
    </div>

     <div class="mb-3">
      <label for="productDetail" class="form-label">Product  Detail</label>
      <input type="text" class="form-control" id="ProductDetail" placeholder=" Enter Details" name="pro_det" required />
    </div>

     <div class="mb-3">
      <label for="inputcategory" class="form-label">Category Product</label>
    <select id="inputState" class="form-select" name="pro_cat">
      <option value=""selected>Select Category</option>
      <?php
       $sql = "SELECT * FROM  PRODUCT_CAT";
       $res = mysqli_query($conn,$sql);
       while ($row =mysqli_fetch_assoc($res)) :

       ?>
       <option value="<?php echo $row['PRODUCT_CATID'];?>"><?php echo $row['PCAT_NAME'];?></option>
       <?php endwhile;?>

    </select>
    </div>
     
    <div class="mb-3">
      <label for="prodctprice" class="form-label">Price</label>
      <input type="text" class="form-control" id="ProductPrice" placeholder=" Enter price" name="pro_price" required />
    </div>
   
    <button type="submit" class="btn btn-primary" name="save">Save</button>
  </form>


  <div class="mb-3 mt-2">
    <label for="Entities" class="form-label"><h5>Show Entities</h5></label>
    <input type="number" class="form-control" style="width: 80px;" id="Entities" placeholder="0" />
  </div>

  <div class="table-responsive ">
    <table class="table table-bordered table-striped mt-3">
      <thead>
        <tr>
          <th>No</th>
          <th>Product ID</th>
          <th>Name</th>
          <th>Image</th>
          <th>Detail</th>
          <th>Category Product</th>
          <th>Price</th>
          <th>Action</th>

        </tr>
      </thead>
      <tbody>
           <?php
        $sql ="SELECT * FROM PRODUCT LEFT JOIN PRODUCT_CAT ON PRODUCT.PRODUCT_CAT=PRODUCT_CAT.PRODUCT_CATID";
        $res=mysqli_query($conn,$sql);
        $i=1;
        while ($data = mysqli_fetch_assoc($res)){
         ?>
         <tr>
          <td><?php echo $i++;?></td>
          <td><?php echo $data['PRODUCT_ID'];?></td>
          <td><?php echo $data['PRODUCT_NAME'];?></td>
          <td><img src="../img/<?php echo $data['PRODUCT_IMG'];?>" width ="100px" alt=""></td>
           <td><?php echo $data['PRODUCT_DET'];?></td>         
          <td><?php echo $data['PCAT_NAME'];?></td>
          <td><?php echo $data['PRODUCT_PRICE'];?></td>
          <td><a href="pro_edit.php?id=<?php echo $data['PRODUCT_ID'];?>" type="submit" class="btn btn-outline-success">Edit</a>
               <a href="pro_delete.php?id=<?php echo $data['PRODUCT_ID'];?>" type="submit" class="btn btn-outline-warning">Delete</a></td>
         <?php } ?> 
          </tr>        
      </tbody>
      </table>      
  </div>         
</main>

  </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const entitiesInput = document.getElementById('Entities');
    const tableBody = document.querySelector('table tbody');
    const rows = tableBody.querySelectorAll('tr');

    function showEntries(count) {
      rows.forEach((row, index) => {
        if (count === 0 || index < count) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }
    showEntries(0);

    entitiesInput.addEventListener('input', () => {
      let val = parseInt(entitiesInput.value);
      if (isNaN(val) || val < 0) val = 0; 
      showEntries(val);
    });
  });
</script>
</html>


