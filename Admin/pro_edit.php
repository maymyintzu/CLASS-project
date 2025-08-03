<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Product</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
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
    }

    .topbar {
      background-color: #746C5E;
      padding: 15px;
      color: white;
    }

    h4 {
      font-family: 'Kavoon', serif;
      color: #746C5E;
    }

    form {
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
    }

    .table th {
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
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <?php include "sidenav.php"; ?>

    <main class="col-md-10 ms-sm-auto px-md-4">
      <div class="topbar d-flex justify-content-between align-items-center mb-3">
        <a href="product.php"><i class="fa-solid fa-circle-left fa-xl" style="color: #ee9643;"></i></a>
        <h2 class="m-0">Edit Product</h2>
        <span></span>
      </div>

      <?php
        include "dbcon.php";
        if (isset($_GET['id'])) {
          $id = $_GET['id'];
          $sql = "SELECT * FROM PRODUCT WHERE PRODUCT_ID='$id'";
          $result = mysqli_query($conn, $sql);
          $row = mysqli_fetch_assoc($result);
        }

        if (isset($_POST['save'])) {
          $name = $_POST['pro_name'];
          $det = $_POST['pro_det'];
          $pro_cat = $_POST['pro_cat'];
          $pro_price = $_POST['pro_price'];
          $old_img = $_POST['old_img'];

          if (!empty($_FILES['new_img']['name'])) {
            $new_img = $_FILES['new_img']['name'];
            $tmp_name = $_FILES['new_img']['tmp_name'];
            move_uploaded_file($tmp_name, "../img/$new_img");
            $imgToSave = $new_img;
          } else {
            $imgToSave = $old_img;
          }

          $update = "UPDATE PRODUCT SET 
                      PRODUCT_NAME='$name', 
                      PRODUCT_IMG='$imgToSave', 
                      PRODUCT_DET='$det',
                      PRODUCT_CAT='$pro_cat', 
                      PRODUCT_PRICE='$pro_price' 
                    WHERE PRODUCT_ID='$id'";
          mysqli_query($conn, $update);
          header("Location: product.php");
          exit();
        }
      ?>

      <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="ProductName" class="form-label">Product Name</label>
          <input type="text" class="form-control" id="ProductName" name="pro_name" required value="<?php echo $row['PRODUCT_NAME']; ?>" />
        </div>
        <div class="mb-3">
          <label for="ProducDet" class="form-label">Product Detail</label>
          <input type="text" class="form-control" id="ProductDet" name="pro_det" required value="<?php echo $row['PRODUCT_DET']; ?>" />
        </div>

        <div class="mb-3">
          <label class="form-label">Image</label>
          <input type="file" name="new_img" class="form-control">
          <input type="hidden" name="old_img" value="<?php echo $row['PRODUCT_IMG']; ?>">
          <br>
          <?php if (!empty($row['PRODUCT_IMG'])): ?>
            <img src="../img/<?php echo $row['PRODUCT_IMG']; ?>" width="100">
          <?php endif; ?>
        </div>

        <div class="mb-3">
          <label for="inputcategory" class="form-label">Category Product</label>
          <select id="inputState" class="form-select" name="pro_cat" required>
            <option value="" disabled>Select Category</option>
            <?php
              $catQuery = "SELECT * FROM PRODUCT_CAT";
              $catResult = mysqli_query($conn, $catQuery);
              while ($cat = mysqli_fetch_assoc($catResult)) {
                $selected = ($cat['PRODUCT_CATID'] == $row['PRODUCT_CAT']) ? 'selected' : '';
                echo "<option value='{$cat['PRODUCT_CATID']}' $selected>{$cat['PCAT_NAME']}</option>";
              }
            ?>
          </select>
        </div>
        

        <div class="mb-3">
          <label for="ProductPrice" class="form-label">Price</label>
          <input type="number" class="form-control" id="ProductPrice" name="pro_price" required value="<?php echo $row['PRODUCT_PRICE']; ?>" />
        </div>

        <button type="submit" class="btn btn-primary" name="save">Save</button>
      </form>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
