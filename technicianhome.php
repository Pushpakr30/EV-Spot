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
            <li><a class="nav-link active" href="#">Service Request</a></li>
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
                <h1 class="p-5 ">Welcome, Technician</h1>
               
              </div>
        </div>
      </div>
    </div>

  </section><!-- End Hero -->

  <main id="main">

  <div class="container">
      <div class="row">

        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-light">Service Request</div>
                <div class="card-body">
                <table class="table table-striped border">
                          <thead>
                          <tr>
                          <th>Store Name</th>
                          <th>Area</th>
                          <th>Address</th>
                          <th>Contact</th>
                          
                          <th>Charging Slot</th>  
                            <th>Service Request on</th>
                            <th>Resolved Status</th>
                            
                           </tr>
                        </thead> 
                        <tbody>
                        <?php 
$loguser=$_SESSION["username"];
/*

$query1="select * from ev_station where username='$loguser'";
$ex=mysqli_query($conn,$query1);

while($ia=mysqli_fetch_assoc($ex))
{
    $user_id=$ia["user_id"];
    $fname=$ia["fname"];
    $lname=$ia["lname"];
   
}*/




$query="select * from technician where username='$loguser'";
$exec=mysqli_query($conn,$query);

while($i=mysqli_fetch_assoc($exec))
{
    $technician_id=$i["technician_id"];
    $name=$i["name"];
  
}

          $query_tech="select * from technician_req where repair_status='Processing' and technician_id='$technician_id'";
          $exec_tech=mysqli_query($conn,$query_tech);

          while($i_t=mysqli_fetch_assoc($exec_tech))
          {
            $storeid=$i_t["storeid"];
            $repair_id=$i_t["repair_id"];
              
              $requeston=$i_t["requeston"];
              $charging_slot=$i_t["charging_slot"];
              $repair_status=$i_t["repair_status"];

              $query="select * from ev_station where storeid='$storeid'";
$exec=mysqli_query($conn,$query);

while($i=mysqli_fetch_assoc($exec))
{
    $stationname=$i["stationname"];
    
    $storelocation=$i["storelocation"];
    $storeaddress=$i["storeaddress"];
    $ev_managername=$i["ev_managername"];
    $contact=$i["contact"];

   }


              ?>
          
                          <tr>
                          <td><?php echo $stationname; ?></td>
                          <td><?php echo $storelocation; ?></td>
                          <td><?php echo $storeaddress; ?></td>
                          <td><?php echo $contact; ?></td>
                          
                            
                          <td><?php echo $charging_slot; ?></td>
                            <td><?php echo $requeston; ?></td>
                            
                            <td>
                            <form action="resolve_service_req.php" method="post" class="">
                                  <input type="text"  name="storeid"  hidden   class="form-control" id="storeid" required="" value="<?php echo $storeid; ?>">
                                  <input type="text"  name="repair_id"   hidden    class="form-control" id="repair_id" required="" value="<?php echo $repair_id; ?>">
                                  <input type="text"  name="charging_slot"  hidden   class="form-control" id="charging_slot" required="" value="<?php echo $charging_slot; ?>">
                                  <input type="text"  name="tech_id"  hidden   class="form-control" id="tech_id" required="" value="<?php echo $technician_id; ?>">
                                  
                                  
                                    <div class="row">
                                      <div class="col-md-12">
                                        <div class="form-group">
                                        <select name="assign_tech" class="form-control " required title="Please choose Resolved Status">
                                          <option value="" selected>-Choose Resolved Status-</option>
                                       
                                           <option value="Resolved" >Resolved</option>
                                        </select>
<input type="submit" value="Resolved Successfully"  class="btn btn-success form-control mt-2"/>
                                        
                                        </div>
                                      </div>
                                    </div>
                                </form>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                </table>
                </div>
            </div>
        </div>
        
</main>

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