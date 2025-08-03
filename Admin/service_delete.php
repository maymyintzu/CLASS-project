<?php
include "dbcon.php";
if(isset($_GET['id'])){
    $id =$_GET['id'];
    $sql="DELETE FROM SERVICE WHERE SERVICE_ID = '$id';";
    mysqli_query($conn,$sql);
    header ("location:service.php");

}
?>