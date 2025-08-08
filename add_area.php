<?php
require_once("config.php");
$area=$_POST["area"];

$query1="select * from area where areaname='".$area."'";
$exec1=mysqli_query($conn,$query1);
$c=mysqli_num_rows($exec1);
if(!$c){
   
    
    $query="insert into area(areaname,uploaded_on) values('$area',now())";
  
   $exec=mysqli_query($conn,$query);
   
    if($exec)
    {
        echo "<script>alert('Area added Successfully');window.location.href='adminhome.php';</script>";
    }
    
    else{
        echo die(mysqli_error($conn));
        echo "<script>alert('Sorry, Failed to add area, Please Try Again');window.location.href='adminhome.php';</script>";
    
    }

}
else{
echo "<script>alert('Sorry, Area is already registered');window.location.href='adminhome.php';</script>";
}

?>