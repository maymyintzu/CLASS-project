.././<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  </head>
  <style>
@import url('https://fonts.googleapis.com/css2?family=Kavoon&display=swap');

body,.navbar{
  background-color: #FFF2D9;
}
#discount,#category {
  min-height: 100vh;
  padding-top: 60px;
  padding-bottom: 60px;
}

.navbar-brand,#shop-pet,#pet-product h3,#service h1,#review h1{
    font-family: "Kavoon", serif;
}
.nav-item{
   font-family: "Open Sans", sans-serif;
   padding-left: 20px;
}
.nav-link:hover{
  color: #EE9643;
}
.nav-item .btn1{
  border-radius: 20px;
  border-color: #EE9643;
  color: #EE9643;
  padding-left: 20px;
  padding-right: 20px;
    
}
.nav-item .btn2{
  padding-left: 20px;
  padding-right: 20px;
  margin-right: 0px;
  background-color: #EE9643;
  border-style: none;
  color: white;
   border-radius: 20px;
    
}
.nav-item .btn1:hover,.nav-item .btn2:hover{
  box-shadow: 5px 5px gray;
}
.dropdown-menu{
  border-color: #EE9643;
  box-shadow: 5px 3px gray;
}
.dropdown-menu .dropdown-item:hover{
  background-color: #EE9643;
}


#discount .box {
  position: relative;
  background-color: #EE9643;
  width: 100%;
  max-width: 100%;
  height: 80vh;
  border-radius: 20px;
  padding: 30px 20px;
  display: flex;
  flex-direction: row;
  align-items: center;
 }

#discount .box h1 {
  font-family: "Kavoon", serif;
  color: white;
  text-align: center;
}

#discount .box button {
  margin-top: 20px;
  margin-left: 200px;
  border-radius: 20px;
  background-color: black;
  border: none;
  padding: 10px 20px;
  color: #EE9643;
  font-weight: bold;
}

#discount .box img {
  width: 100%;
  max-width: 380px;
  height: auto;
  margin-bottom: 85px;
  padding-top: 0px;
}

@media (max-width: 768px) {
  #discount .box {
    flex-direction: column;
    height: auto;
    padding: 30px 15px;
  }

  #discount .box h1 {
    font-size: 1.6rem;
  }

  #discount .box button {
    margin-top: 15px;
  }

  #discount .box img {
    margin-top: 20px;
    margin-bottom: 0;
    max-width: 300px;
  }
}
#category .btns{
  padding-left: 20px;
  padding-right: 20px;
  margin-top: 20px;
  margin-left: 20px;
  border-radius: 10px;
  background-color: white;
  box-shadow: 5px 3px gray;
  color:#EE9643;
  border-style: none;
}
#category .btns:hover{
    background-color: #EE9643;
    color: white;
}
#category .btn{
    border-radius: 10px;
    background-color: white;
    color:#EE9643;
    box-shadow: 5px 3px gray;

}
#category .more-btn{
  display: flex;
  justify-content: end;
}
#category .more-btn button{
  background-color: aqua;
    border-style: none;
   margin-right: 20px;
}

footer{
  width: 100%;
  min-height: 50vh;  
  background-color: #746C5E;
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  text-align: center;
}
.paw li,.polices li,.contact-us li,.findus li{
 list-style: none;
 padding: 10px;
}
.paw .name{
      font-family: "Kavoon", serif;
      font-size: larger;
      padding-top: 30px;

}
.polices ul,.contact-us ul,.findus ul{
 padding-top: 30px;
}


  



</style>
  <body>
    <?php
   include "nav.php";
   ?>

<section id="discount">
  <div class="container">
    <div class="row">
      <div class="box"> 
        <div class="text ">
            <h1>40% Off On Rabbit Adaptation</h1>
            <button type="button" class="btn">Explore</button>
        </div>  
         <div class="image ">
            <img src=".././../img/nobg rabbit.jpeg" alt="">
         </div>
      </div>
      </div>
    </div>        
  </div>
</section>

<section id="category">
  <div class="container-fluid mt-5 ">
    <h3>Category</h3>
    <div class="row">
      <div class="col-lg-2 col-md-2 mt-3 ">
        <button type="button" class="btns">All</button>
      </div>
      <div class="col-lg-2 col-md-2 mt-3">
         <button type="button" class="btns">  Male</button>
      </div>
      <div class="col-lg-2 col-md-2 mt-3">
         <button type="button" class="btns"> Female</button>
      </div>   
    </div>
    <div class="row mt-5">
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit11.jpeg" class="card-img-top" alt="..."style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Chirs </h5>
              <p class="card-text"><b>50$</b></p>
                <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>3 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Male</b> </a>
                </div>
              
            </div>
          </div>
       </div>
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit 5.jpeg" class="card-img-top" alt="..."style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Candy</h5>
              <p class="card-text"><b>45$</b></p>
                <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>3 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Female</b> </a>
                </div>
            </div>
          </div>
       </div>
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit12.jpeg" class="card-img-top" alt="..." style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Cutie</h5>
              <p class="card-text"><b>45$</b></p>
                <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>3 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Female</b> </a>
                </div>
            </div>
          </div>
       </div>
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit 6.jpeg" class="card-img-top" alt="..." style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Pearl</h5>
              <p class="card-text"><b>50$</b></p>
                 <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>3 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Female</b> </a>
                </div>
            </div>
          </div>
       </div>

      <div class="row mt-5">
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit8.jpeg" class="card-img-top" alt="..." style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Cookie</h5>
              <p class="card-text"><b>50$</b></p>
                <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>2 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Male</b> </a>
                </div>
              
            </div>
          </div>
       </div>
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit12.jpeg" class="card-img-top" alt="..." style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Fi Fi</h5>
              <p class="card-text"><b>80$</b></p>
                <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>2 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Female</b> </a>
                </div>
            </div>
          </div>
       </div>
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit 10.jpeg" class="card-img-top" alt="..."style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Cora</h5>
              <p class="card-text"><b>45$</b></p>
                <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>3 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Female</b> </a>
                </div>
            </div>
          </div>
       </div>
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit9.jpeg" class="card-img-top" alt="..." style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Heart</h5>
              <p class="card-text"><b>50$</b></p>
                 <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>4 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Male</b> </a>
                </div>
            </div>
          </div>
       </div>

         <div class="row mt-5">
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit13.jpeg" class="card-img-top" alt="..." style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Co Co</h5>
              <p class="card-text"><b>50$</b></p>
                <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>2 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Male</b> </a>
                </div>
              
            </div>
          </div>
       </div>
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit15.jpeg" class="card-img-top" alt="..." style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Pie</h5>
              <p class="card-text"><b>50$</b></p>
                <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>2 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Male</b> </a>
                </div>
            </div>
          </div>
       </div>
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit 6.jpeg" class="card-img-top" alt="..."style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Cutie</h5>
              <p class="card-text"><b>75$</b></p>
                <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>3 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Female</b> </a>
                </div>
            </div>
          </div>
       </div>
       <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">
         <div class="card">
            <img src=".././../img/rabbit17.jpeg" class="card-img-top" alt="..." style="height:80vh;">
            <div class="card-body">
              <h5 class="card-title">Mira</h5>
              <p class="card-text"><b>75$</b></p>
                 <div class="btn_ d-flex justify-content-around">
                    <a href="#" class=" btn border-warning " ><b>3 years</b></a>
                    <a href="#" class="btn  border-warning"><b>Female</b> </a>
                </div>
            </div>
          </div>
       </div>

       <div class="more-btn">
    <button type="button">More  >>></button>
  </div>

    </div>
</div>
</section>

<?php
include "footer.php";
?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>