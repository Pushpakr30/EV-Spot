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
.bookslot{
    width: 100%;
    border-top: 3px solid #47b2e4;
    border-bottom: 3px solid #47b2e4;
    padding: 30px;
    background: #fff;
    box-shadow: 0 0 24px 0 rgba(0, 0, 0, 0.12);

}
.bookslot .form-group{
  margin:15px 5px;  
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
            <li><a class="nav-link active" href="userhome.php">Search EV Station</a></li>
            <li><a class="nav-link " href="#">View Booking</a></li>
            <li><a class="nav-link " href="user_viewprofile.php">View Profile</a></li>
          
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
                <h1 class="p-5 ">Search EV Station</h1>
            </div>
        </div>
      </div>
    </div>

  </section><!-- End Hero -->

  <?php 

    $loguser=$_SESSION["username"];
    $query1="select * from user_register where username='$loguser'";
    $ex=mysqli_query($conn,$query1);
    
    while($ia=mysqli_fetch_assoc($ex))
    {
        $user_id=$ia["user_id"];
        $fname=$ia["fname"];
        $lname=$ia["lname"];
       
    }
   

    $storearea=$_POST["storearea"];
   
    $query="select * from ev_station where storelocation='$storearea'";
    $exec=mysqli_query($conn,$query);

    while($i=mysqli_fetch_assoc($exec))
    {
        $storeid=$i["storeid"];
        $stationname=$i["stationname"];
        $ev_managername=$i["ev_managername"];
        $contact=$i["contact"];
        $storelocation=$i["storelocation"];
        $storeaddress=$i["storeaddress"];
        $slot1=$i["slot1"];
        $slot2=$i["slot2"];
        $station_status=$i["station_status"];
        $username=$i["username"];
    }
        ?>
<section id="contact" class="contact pt-0">
      <div class="container aos-init aos-animate" data-aos="fade-up">

    
        <div class="row">

          <div class="col-lg-5 d-flex align-items-stretch">
            <div class="info">
             <div class="address">
                <i class="bi bi-battery-charging"></i>
                <h4>EV Station Name</h4>
                <p><?php echo $stationname; ?></p>
              </div>
              <div class="address">
                <i class="bi bi-person"></i>
                <h4>EV Manger Name</h4>
                <p><?php echo $ev_managername; ?></p>
              </div>
              <div class="address">
                <i class="bi bi-map"></i>
                <h4>Area:</h4>
                <p><?php echo $storelocation; ?></p>
              </div>
              <div class="address">
                <i class="bi bi-geo-alt"></i>
                <h4>Location:</h4>
                <p><?php echo $storeaddress; ?></p>
              </div>

              <div class="phone">
                <i class="bi bi-phone"></i>
                <h4>Call:</h4>
                <p><?php echo $contact; ?></p>
              </div>
              
              <div class="phone">
                <i class="bi bi-ev-station"></i>
                <h4>Charging Slots:</h4>
                <p>Slot1 : 
                <?php if($slot1=='active'){?>    
                <span class="badge bg-success">Active</span>
                <?php } else{?>
                    <span class="badge bg-danger">Inactive</span>
                <?php } ?>
                Slot2 : 
                <?php if($slot2=='active'){?>    
                <span class="badge bg-success">Active</span>
                <?php } else{?>
                    <span class="badge bg-danger">Inactive</span>
                <?php } ?>
                </p>
              </div>
              

            </div>

          </div>

          <div class="col-lg-7 mt-5 mt-lg-0 d-flex align-items-stretch">
            <form action="book_slots.php" method="post" class="bookslot">
            <input type="text" name="userid" class="form-control" required value="<?php echo $user_id; ?>" hidden >
            <input type="text" name="storeid" class="form-control" value="<?php echo $storeid; ?>" required hidden>
               
            <div class="row">
                <div class="form-group col-md-12">
                  <label for="name">Name</label>
                  <input type="text" name="name" class="form-control" id="name" required="" value="<?php echo $fname; ?>">
                </div>
               
              </div>
              <div class="form-group">
                <label for="name">Choose Slot</label>
                <select name="chargeslot" class="form-control " required title="Please choose Time Slot">
                    <option value="" selected>-Select Time Slot-</option>
                    
                 <?php if($slot1=='active'){?>  
                  <option value="slot1">slot1</option>
                <?php }?>
                <?php if($slot2=='active'){?>  
                  <option value="slot2">slot2</option>
                <?php }?>
                
                </select>
              </div>

              <div class="form-group">
                <label for="name">Choose Time</label>
                <select name="timeslot" class="form-control " required title="Please choose Time Slot">
                <option value="" selected>-Select Time Slot-</option>
                <option value="8a.m - 9a.m">8a.m - 9a.m</option>
                <option value="9a.m - 10a.m">9a.m - 10a.m</option>
                <option value="10a.m - 11a.m">10a.m - 11a.m</option>
                <option value="11a.m - 12p.m">11a.m - 12p.m</option>
                <option value="12p.m - 1p.m">12p.m - 1p.m</option>
                <option value="1p.m - 2p.m">1p.m - 2p.m</option>
                <option value="2p.m - 3p.m">2p.m - 3p.m</option>
                <option value="3p.m - 4p.m">3p.m - 4p.m</option>
                <option value="4p.m - 5p.m">4p.m - 5p.m</option>
                <option value="5p.m - 6p.m">5p.m - 6p.m</option>
                <option value="6p.m - 7p.m">6p.m - 7p.m</option>
                <option value="7p.m - 8p.m">7p.m - 8p.m</option>
                
                
                
                
                    
                </select>
              </div>
              <div class="form-group">
                <label for="name">Choose Date</label>
                <input type="date" name="bookdate" class="form-control" id="name" required="">
                
              </div>
              
              
      
              <div class="text-center"><input type="submit" value="Book Slots" class="btn btn-success"/></div>
            </form>
          </div>

        </div>

      </div>
    </section>
  

  <div id="preloader"></div>
<script>
var today = new Date().toISOString().split('T')[0];
		document.getElementsByName("bookdate")[0].setAttribute('min', today);
</script>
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