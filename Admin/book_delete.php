<?php
include "dbcon.php";
if(isset ($_GET['id'])){
    $id =$_GET['id'];
    $sql = "DELETE FROM BOOKING  WHERE BID = '$id'";
    mysqli_query($conn,$sql);
    header ("location:booking.php");
}
?>
