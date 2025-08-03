<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Kavoon&display=swap');

      body, .navbar {
        background-color: #FFF2D9;
      }

      .navbar-brand {
        font-family: "Kavoon", serif;
      }

      .nav-item {
        font-family: "Open Sans", sans-serif;
        padding-left: 20px;
      }

      .nav-link:hover {
        color: #EE9643;
      }

      .nav-item .btn1 {
        border-radius: 20px;
        border-color: #EE9643;
        color: #EE9643;
        padding-left: 20px;
        padding-right: 20px;
      }

      .nav-item .btn2 {
        padding-left: 20px;
        padding-right: 20px;
        margin-right: 0px;
        background-color: #EE9643;
        border-style: none;
        color: white;
        border-radius: 20px;
      }

      .nav-item .btn1:hover,
      .nav-item .btn2:hover {
        box-shadow: 5px 5px gray;
      }

      nav .dropdown-menu {
        border-color: #EE9643;
        box-shadow: 5px 3px gray;
      }

      nav .dropdown-menu .dropdown-item:hover {
        background-color: #EE9643;
      }

      footer {
        width: 100%;
        min-height: 50vh;
        background-color: #746C5E;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        text-align: center;
      }

      .paw li,
      .polices li,
      .contact-us li,
      .findus li {
        list-style: none;
        padding: 10px;
      }

      .paw .name {
        font-family: "Kavoon", serif;
        font-size: larger;
        padding-top: 30px;
      }

      .polices ul,
      .contact-us ul,
      .findus ul {
        padding-top: 30px;
      }

      .container h3 {
        color: #EE9643;
      }

      .container img {
        width: 100%;
        height: 50vh;
        border-radius: 20px;
        box-shadow: 3px 5px rgb(134, 134, 134);
      }

      .container .btn {
        margin-top: 30px;
        width: 130px;
        background-color: black;
        color: #EE9643;
        border-radius: 10px;
        box-shadow: 3px 5px rgb(134, 134, 134);
      }
    </style>
  </head>
  <body>
    <?php include "nav.php"; ?>

    <div class="container">
      <div class="row mb-5 justify-content-center text-center">
        <h3>Our Pet Services</h3>
        <p>We care for our pets with the best pet doctors. We offer 3 services for customers. Your pets are safe with us.</p>
      </div>
    </div>

    <div class="container mb-5">
      <div class="row g-5 justify-content-center text-center">
        <?php
          $sql = "SELECT * FROM SERVICE LEFT JOIN SERVICE_CAT  ON SERVICE.SERVICE_CAT=SERVICE_CAT.SERVICE_CATID;";
          $res = mysqli_query($conn, $sql);
          while ($data = mysqli_fetch_assoc($res)) {
        ?>
              <div class="col-lg-4 col-md-6 col-sm-12">
          <img src="../img/Dr Woof and Dr meow ,on the case.jpeg" class="img-fluid mb-3" alt="<?php echo $data['SCAT_NAME']; ?>">
          <h4><?php echo $data['SCAT_NAME']; ?></h4>
          <button onclick="addCart('<?php echo $data['SERVICE_ID'] ?>','<?php echo $data['SCAT_NAME'] ?>','/img/Dr%20Woof%20and%20Dr%20meow%20,on%20the%20case.jpeg','<?php echo $data['SERVICE_PRICE'] ?>')">Book Service</button>
        </div>
        <?php } ?>
      </div>
      <div class="row justify-content-center">
        <a href="#booking" class="btn">Book Now</a>
      </div>
    </div>

    <?php include "footer.php"; ?>
    <script>
      function addCart (pro_id,pro_name,pro_img,pro_price){
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  let existingProduct =cart.find (item=>item.pro_id=== pro_id);
  if(existingProduct){
    existingProduct.pro_qty +=1;
  }else {
    cart.push({
      pro_id:pro_id,
      pro_name:pro_name,
      pro_price : pro_price,
      pro_img : pro_img,
      pro_qty :1
    })
  }
  localStorage.setItem('cart',JSON.stringify(cart))
  alert (pro_name + ' is added to cart');
  
}
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>
