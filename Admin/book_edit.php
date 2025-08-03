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
  if(isset($_GET['id'])){
    $id =$_GET['id'];
  }
if(isset($_POST['save'])){
      $cus_id =$_POST['cus_id'];
      $pet_id = $_POST['pet_ID'];
      $service = $_POST['scat'];
      $dandt =$_POST['dandt'];
      $price = $_POST['bprice'];

      $sql="UPDATE  BOOKING SET CUS_ID='$cus_id',PET_ID='$pet_id',SERVICE_CATID='$service',BOOKING_DATE='$dandt',BOOKING_PRICE='$price' WHERE BID='$id'";
      mysqli_query($conn,$sql);
      header("Location: booking.php");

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
          <h2 class="m-0"> Booking Services</h2>
          <span></span>
        </div>
        <?php
        $sql="SELECT * FROM BOOKING WHERE BID='$id';";
        $res=mysqli_query($conn,$sql);
        while($data=mysqli_fetch_assoc($res)){
        
        ?>


   <form action="" class="p-3 mt-5" method="post">
     <div class="mb-3">
      <label for="CusId" class="form-label">Customer  ID</label>
      <input type="number" class="form-control" value="<?php echo $data['CUS_ID'] ?>" id="CusId" placeholder=" Enter Id" name="cus_id"required />
    </div>

    <div class="mb-3">
      <label for="PetName" class="form-label">Pet ID</label>
      <input type="number" class="form-control" value="<?php echo $data['PET_ID'] ?>" id="PetID" placeholder=" Enter ID" name="pet_ID" required />
    </div>

   <div class="mb-3">
  <label for="inputcategory" class="form-label">Service</label>
  <select id="inputState" class="form-select" name="scat" required>
    <option disabled>Select a Service</option>
    <?php
    $sql_service = "SELECT * FROM SERVICE_CAT";
    $res_service = mysqli_query($conn, $sql_service);
    while ($row = mysqli_fetch_assoc($res_service)):
    ?>
    <option value="<?php echo $row['SERVICE_CATID']; ?>" <?php if ($row['SERVICE_CATID'] == $data['SERVICE_CATID']) echo 'selected'; ?>>
      <?php echo $row['SCAT_NAME']; ?>
    </option>
    <?php endwhile; ?>
  </select>
</div>


    <div class="mb-3">
      <label for="date" class="form-label">Date and Time</label>
      <input type="date" class="form-control" value="<?php echo date('Y-m-d', strtotime($data['BOOKING_DATE'])); ?>" id="date" name="dandt" required />
    </div>

    <div class="mb-3">
      <label for="prodctprice" class="form-label">Price</label>
      <input type="text" class="form-control" value="<?php echo $data['BOOKING_PRICE'] ?>" id="ProductPrice" placeholder=" Enter price"name="bprice" required />
    </div>
    <button type="submit" class="btn btn-primary" name="save">Save</button>
  </form> 
  <?php } ?>
  </main>

  </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>