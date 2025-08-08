<?php
require_once("config.php");
$storeid=$_POST["storeid"];
$repair_id=$_POST["repair_id"];
$assign_tech=$_POST["assign_tech"];


    $query2="update technician_req set repair_status='Processing', technician_id='$assign_tech' where repair_id='$repair_id'";
    $exec2=mysqli_query($conn,$query2);
    if($exec2){
    echo "<script>alert('EV Service Request Assigned to Technician Successfully');window.location.href='service_request.php';</script>";
    }
    else{
        
    echo "<script>alert('Unable to Assign Repair request');window.location.href='service_request.php';</script>";

    }



?>