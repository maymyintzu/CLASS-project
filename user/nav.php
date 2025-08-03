<nav class="navbar navbar-expand-lg sticky-top ">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><span><i class="fa-solid fa-paw"></i></span>Petty Paw</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav ms-lg-5 ">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="dog.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Pet
          </a>
          <ul class="dropdown-menu">
            <?php
            include "../Admin/dbcon.php";
             $sql="SELECT * FROM PET_CAT ";
             $res=mysqli_query($conn,$sql);
             while ($data=mysqli_fetch_assoc($res)){
            ?>
            <li><a class="dropdown-item" href="cat.php?id=<?php echo $data['PET_CATID']?>"><?php echo $data['PETCAT_NAME'] ?></a></li>
            <?php } ?>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="shop.php">Shop</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="service.php">Service</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="aboutus.php">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cart.php"><span><i class="fa-solid fa-cart-shopping"></i></span></a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="register.php"><button type="button" class="btn1 ms-lg-5">Register</button></a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="login.php"><button type="button" class="btn2">Login</button></a>
        </li>        
      </ul>
    </div>
  </div>
</nav>