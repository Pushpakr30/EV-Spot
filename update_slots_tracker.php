<?php
require_once("config.php");
$storeid=$_POST["storeid"];
$charging_slot=$_POST["charging_slot"];
$timeslot=$_POST["timeslot"];
$booking_date=$_POST["bookdate"];


    $query="insert into slot_tracker(storeid,charging_slot,duration,booking_date) values('$storeid','$charging_slot','$timeslot','$booking_date')";
  
    $exec=mysqli_query($conn,$query);
   
    if($exec)
    {
        echo "<script>alert('EV Charging Slots Updated Successfully');window.location.href='evmanagerhome.php';</script>";
    }
    else{
        echo "<script>alert('Failed, Try Again');window.location.href='evmanagerhome.php';</script>";
    }



?>