<?php
require_once("config.php");
$order_id=$_POST["order_id"];
$approval=$_POST["approval"];

if($approval=='Completed'){
    $query2="update book_slots set booking_status='Completed' where order_id='$order_id'";
    $exec2=mysqli_query($conn,$query2);
   
    if($exec2)
    {
        echo "<script>alert('EV Charging Booking Completed, Successfully');window.location.href='view_ev_order_booking.php';</script>";
    }
    else{
        echo "<script>alert('Failed, Try Again');window.location.href='view_ev_order_booking.php';</script>";
    }
}
else{
    $query2="update book_slots set booking_status='Cancelled' where order_id='$order_id'";
    $exec2=mysqli_query($conn,$query2);
   
    if($exec2)
    {
        echo "<script>alert('EV Charging Booking Cancelled, Customer not visited');window.location.href='view_ev_order_booking.php';</script>";
    }
    else{
        echo "<script>alert('Failed, Try Again');window.location.href='view_ev_order_booking.php';</script>";
    }
}


?>