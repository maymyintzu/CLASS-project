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

if(isset($_POST['save'])){
  $cat = $_POST['service'];
    $price =$_POST['price'];


    $sql="INSERT INTO SERVICE (SERVICE_CAT,SERVICE_PRICE) VALUES ('$cat','$price')";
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
        <div class="topbar d-flex justify-content-between align-items-center">
          <i class="fa-regular fa-circle-left fa-xl" style="color: #ee9643;"></i>
          <h2 class="m-0">Service  Lists </h2>
          <span></span>
        </div>

    <form action=""  method="post">
        <div class="row g-3 align-items-center mt-2">
          <div class="col-auto">
             <label for="inputcategory" class="form-label"> Service</label>
    <select id="inputState" class="form-select" name="service">
      <option value=""selected>Select Category</option>
      <?php
       $sql = "SELECT * FROM  SERVICE_CAT";
       $res = mysqli_query($conn,$sql);
       while ($row =mysqli_fetch_assoc($res)) :

       ?>
       <option value="<?php echo $row['SERVICE_CATID'];?>"><?php echo $row['SCAT_NAME'];?></option>
       <?php endwhile;?>

    </select>
          </div>
          <div class="col-auto">
            <label for="cat_name" class="col-form-label">Price</label>
          </div>
          <div class="col-auto">
            <input type="text" id="inputName" name="price" class="form-control" aria-describedby="textHelpInline" style="width: 500px;">
          </div>
        </div>
          <button type="submit" class="btn btn-primary mt-5" name="save">Save</button>
     </form>
          
           <div class="table-responsive ">
            <table class="table table-bordered table-striped mt-3">
                <th>No</th>
                <th> Name</th>
                <th> Price</th>
                <th>Action</th>
            </thead>
            <tbody>
            <?php
             $sql ="SELECT * FROM SERVICE LEFT JOIN SERVICE_CAT  ON SERVICE.SERVICE_CAT=SERVICE_CAT.SERVICE_CATID;";
             $res =mysqli_query($conn,$sql);
             $i=1;
             while ($data=mysqli_fetch_assoc($res)):

             ?>
            <tr>
              <td><?php echo $i++?></td>
              <td><?php echo $data['SCAT_NAME']?></td>
              <td><?php echo $data['SERVICE_PRICE']?></td>
              <td ><a href="service_edit.php?id=<?php echo $data['SERVICE_ID'] ?>" type="submit" class="btn btn-sm btn-outline-success">Edit</a>
                   <a href="service_delete.php?id=<?php echo $data['SERVICE_ID'] ?>" type="submit" class="btn btn-sm btn-outline-danger">Delete</a></td>
            </tr>
            <?php endwhile ?>
            </tbody>
          </table>
          </div>
        </main>
 </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
