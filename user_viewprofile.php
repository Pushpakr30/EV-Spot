<?php 
    require_once("session.php");
    require_once("config.php");  
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Smart EV</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Jost:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
<style>
    #header{
        background: #1754
    }

.navbar .getstarted, .navbar .getstarted:focus {
    border: 2px solid #198754;
}
.active{
    color:#198754!important;
    font-weight:bold!important;
}
.navbar a{
    background-color::white!important;
}

</style>

</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top bg-dark">
    <div class="container d-flex align-items-center">

      <h1 class="logo me-auto"><a href="index.html">EV Spot</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo me-auto"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

      <nav id="navbar" class="navbar navbar-dark navbar-success">
        <ul>
            <li><a class="nav-link " href="userhome.php">Search EV Station</a></li>
            <li><a class="nav-link " href="user_view_booking.php">View Booking</a></li>
              <li><a class="nav-link active " href="user_viewprofile.php">View Profile</a></li>
          
          <li><a class="nav-link" href="logout.php" >Logout</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->
  

  

  <!-- ======= Hero Section ======= -->
  <section id="" class="d-flex align-items-center">

    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
            <div class="mt-3 p-5 bg-success text-white text-center rounded">
            <h1 class="p-5 ">View and Update Your Profile - <span style="text-transform:capitalize;"><?php echo $_SESSION["username"]; ?></span> </h1>
              
              </div>
        </div>
      </div>
    </div>

  </section><!-- End Hero -->

  


  <main id="main">
  <div class="container">
      <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-10">
        <div class="card">
  <div class="card-header bg-success text-light">Update your Profile</div>
  <div class="card-body">
  <?php 
    $loguser=$_SESSION["username"];
    $query="select * from user_register where username='$loguser'";
    $exec=mysqli_query($conn,$query);
    $count=0;
    while($i=mysqli_fetch_assoc($exec))
    {
        $fname=$i["fname"];
        $lname=$i["lname"];
        $email=$i["email"];
        $phone=$i["phone"];
        $address=$i["address"];
        $city=$i["city"];
        $state=$i["state"];

        $count+=1;
    }
    ?>    
                         
  <form action="user_prof_update.php" method="POST">
          <div class="row my-2">
            <div class="col"><label>Name : <?php echo $fname; ?></label>
              <input type="text" class="form-control" placeholder="Enter First Name" name="fname"  hidden value="<?php echo $fname; ?>" required>
            </div>
            <div class="col"><label>Last Name : <?php echo $lname; ?></label>
              <input type="text" class="form-control" placeholder="Enter Last Name" name="lname"  hidden value="<?php echo $lname; ?>" required>
            </div>
          </div>
          <div class="row  my-2">
            <div class="col">
              <input type="email" class="form-control" placeholder="Enter Email id" name="email"  value="<?php echo $email; ?>" required>
            </div>
            <div class="col">
              <input type="text" class="form-control" placeholder="Enter Phone No" pattern="[1-9]{1}[0-9]{9}" maxlength="10"  name="contact"   value="<?php echo $phone; ?>" required>
            </div>
          </div>
          <div class="row  my-2">
            <div class="col">
                <textarea  class="form-control" placeholder="Enter Address" required name="address"><?php echo $address; ?></textarea>
            </div>
          </div>
          <div class="row  my-2">
            <div class="col">
              <select name="city" class="form-control " required>
                <option  value="<?php echo $city; ?>"  selected> <?php echo $city; ?></option>
                <option value="Mysuru">Mysuru</option>
               
              </select>
            </div>
            <div class="col">
              <select name="state" class="form-control " required>
                <option value="<?php echo $state; ?>"  selected><?php echo $state; ?> </option>
                <option value="Karnataka">Karnataka</option>
               
              </select>
            </div>
          </div>
          <input type="text" hidden value="<?php echo $loguser; ?>" name="username" />
         
          <div class="row  my-2">
            <div class="col-md-3"></div>
            <div class="col-md-6">
              <input type="submit" value="Update Profile" class="form-control btn bg-warning">
            </div>
          </div>
        </form>
  </div>
</div>

        </div>
        </div>
       </div>
   </div>


  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>