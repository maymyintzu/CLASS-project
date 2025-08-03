<!doctype html>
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
.navbar-brand {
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
nav .dropdown-menu{
  border-color: #EE9643;
  box-shadow: 5px 3px gray;
}
 nav .dropdown-menu .dropdown-item:hover{
  background-color: #EE9643;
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
.container h3{
    margin-top: 30px;
}
.container .btn{
    margin-top: 30px;
    border-radius: 10px;
    color: white;
    background-color: #EE9643;
    width: 100px;
    box-shadow: 3px 5px rgb(134, 134, 134);
}

</style>
  <body>
   <?php
   include "nav.php";
   ?>
<div class="container">
    <div class="row mb-5 justify-content-center text-center">
        <h3>Creating a better world for pet and the people who loved them.</h3>
         <button type="button" class="btn"><a href="index.php" style=" color:EE9643;" >Home</a></button>
    </div>
</div>
<div class="container ">
    <div class="text text-center ">
        <h3>About the Petty Paw family</h3>
        <p>Here, our team members love your pet just as much as you do.
We know they’re more than just pets, they’re part of the family. That’s why Pettypaw over 800  Vets work together (with a promise) to care 
for them as if they were our own.  We believe health and wellness isn’t about one thing, it’s about everything you do to care for your pet both physically
 and mentally.When it comes to pet food, we’ll always dish out the right advice. Our friendly team have perfected the science of meal-time, with over 210,000
 hours of training in nutrition, which makes us real foodies! So, we’ll always recommend a complete and balanced diet that gets the vet’s tick of approval - and
 your pet’s lick of approval!Parenting a pet is also about taking care of their health and safety with preventative care routines, products and services.  
We’re always by your side to help, tapping into our  Vets for vet visits, vaccinations, and dental care to help them look and feel great!We believe
 the more we play, the better we bond!  That’s why we have all the best toys for your pet’s busy life designed to keep them stimulated and physically active
as they run, jump, claw, swim and chew!  We know, more than anyone, that a little training goes a long way to making pets and their parents happier for life
. Let ushelp you take the lead with all the positive reinforcements needed to establish good habits (like treats, leads and harnesses). And for all the new 
puppy parents out there, ask us about our Puppy School.And at the end of the day, creating a comfortable and safe environment is one of the most important 
jobs a Pet Parent has. So rest assured, we provide all the comfort they need, both inside and outside the home to relax, curl up, and dream about catching 
the postman...And maybe wake up to a haircut and blow-dry – just for good measure.
So, to all the Pet Parents of Australia, here’s everything you’ll ever need to keep your pet healthy and happy for life - all under one woof!
 
</p>
    </div>
</div>


<?php
include "footer.php";
?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>
