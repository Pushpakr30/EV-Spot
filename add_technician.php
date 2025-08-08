<?php
require_once("config.php");
$name=$_POST["name"];

$contact=$_POST["contact"];


$username=$_POST["username"];
$password=$_POST["password"];

$path="uploads/";
$image=$_FILES["image"]["name"];
$target=$path.basename($_FILES["image"]["name"]);
move_uploaded_file($_FILES["image"]["tmp_name"],$target);

$query1="select * from login where username='".$username."'";
$exec1=mysqli_query($conn,$query1);
$c=mysqli_num_rows($exec1);
if(!$c){
   
    
    $query="insert into technician(name,contact,profilepic,username) values('$name','$contact','$image','$username')";
  
    $query2="insert into login(username,password,role) values('$username','$password','technician')";
    $exec=mysqli_query($conn,$query2);
   
    if($conn->query($query) == TRUE)
    {
        echo "<script>alert('Technician Added Successfully');window.location.href='addtechnician.php';</script>";
    }
    
    else{
        echo die(mysqli_error($conn));
        echo "<script>alert('Registration Failed, Try Again');window.location.href='addtechnician.php';</script>";
    
    }

}
else{
echo "<script>alert('Sorry, Username is already registered');window.location.href='addtechnician.php';</script>";
}

?>