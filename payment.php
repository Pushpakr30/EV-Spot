<?php
require_once("config.php");
$txnid=$_POST["txnid"];
$order_id=$_POST["order_id"];



$query="update book_slots set payment_status='Paid',transaction_id='$txnid' where order_id='$order_id'";

     $exec=mysqli_query($conn,$query);
   
    if($exec)
    {
        echo "<script>alert('Payment Completed Successfully');window.location.href='user_view_booking.php';</script>";
    }
    
    else{
        echo die(mysqli_error($conn));
        echo "<script>alert('Failed to make Payment, Try Again');window.location.href='user_view_booking.php';</script>";
    
    }



?>