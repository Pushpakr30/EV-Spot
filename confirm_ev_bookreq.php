<?php
require_once("config.php");
$order_id=$_POST["order_id"];
$storeid=$_POST["storeid"];
$charging_slot=$_POST["charging_slot"];
$duration=$_POST["duration"];
$booking_date=$_POST["booking_date"];

$approval=$_POST["approval"];
if($approval!='Reject'){
    $query="insert into slot_tracker(storeid,charging_slot,duration,booking_date) values('$storeid','$charging_slot','$duration','$booking_date')";
  
    $exec=mysqli_query($conn,$query);
   
    $query2="update book_slots set booking_status='Confirmed' where order_id='$order_id'";
    $exec2=mysqli_query($conn,$query2);
   
    if($exec2)
    {
        echo "<script>alert('EV Charging Booking Request Confirmed Successfully');window.location.href='view_ev_order_store.php';</script>";
    }
    else{
        echo "<script>alert('Failed, Try Again');window.location.href='view_ev_order_store.php';</script>";
    }
}
else{
    $query2="update book_slots set booking_status='Reject' where order_id='$order_id'";
    $exec2=mysqli_query($conn,$query2);
   
    if($exec2)
    {
        echo "<script>alert('EV Charging Booking Request Cancelled');window.location.href='view_ev_order_store.php';</script>";
    }
    else{
       echo "<script>alert('Failed, Try Again');window.location.href='view_ev_order_store.php';</script>";
    }

}

?>