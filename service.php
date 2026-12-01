<?php
// Database connection
$host = "localhost";
$dbname = "companywebsite";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    
 $current_service = isset($_GET['name']) ? $_GET['name'] : 'Custom Chemical Formulation';

    
    
  
    
    // Get total products in category
    $stmt = $conn->prepare("SELECT * FROM service WHERE name = ?");
    $stmt->execute([$current_service]);
    $total_info = $stmt->fetchAll(PDO::FETCH_ASSOC);
    

    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
a {
  text-decoration: none;
}
      h1 {
        font-size: 2.1rem;
        font-weight: 600;
      }

      h3 {
        font-size: 1.5rem;
        font-weight: 600;
      }

     
      .nav-link {
        color: white;
      }

      .nav-link:hover {
        border: 2px solid white;
        border-radius: 30px;
        background-color: white;
        color: #0dcaf0;
        transition: 2s;
      }

      .carousel-item {
        width: 100%;
      }

      .carousel-item img {
        height: 500px;
        width: 100%;
        object-fit: cover;
      }

      .welcome-text {
        max-width: 56%;
        color: white;
        padding: 20px;
        word-wrap: break-word;
      }

      /* New Flexbox container to ensure sections are attached */
      main {
        display: flex;
        flex-direction: column;
        gap: 0; /* No space between sections */
      }

      /* Remove margins and padding from sections */
      section {
        margin: 0;
        padding: 0;
      }

      /* Adjust padding inside the sections for content */
      section .container {
        padding: 20px 0;
      }

      .bg-info {
        background-color: #0dcaf0;
      }
      .cui{
        border:2px solid #0dcaf0;
        border-radius: 10px ;
        box-shadow: 0 0 10px 5px #0dcaf0;
        width:30%;
        height:120px;
       position:relative;
       overflow:hidden;
       transition:1s;
     
      }
    .er{
      border:2px solid #0dcaf0;
        border-radius: 10px ;
      width:100%;
      height:100%;
      background:#0dcaf0;
      color:white;
      position:absolute;
      top:0;
       left:0;
       transform: translateX(100%);
       transition:1s;
       opacity:0; 
       padding:20px;
     
    }
      .bvb{
        border:2px solid #0dcaf0;
       
        width:30%;
     
    }
     .bvb:hover{
      transform: translateX(0%);
      transform: scale(1.1);
       transition:1s;
       opacity:1;
     
    }
    .cui:hover .er{
      transform: translateX(0%);
      transform: scale(1.1);
       transition:1s;
       opacity:1;
    }
    .cui:hover{
      transform: scale(1.1);
      transition:1s;
    }
    .cui1{
       
       
        box-shadow: 0 0 10px 5px #0dcaf0;
        width:30%;
        height:120px;
       position:relative;
       transition:1s;
       background:white;
       color:#0dcaf0;
        display: flex;
  flex-direction: column;
  padding: 0;
  margin: 0;
        
      }
      .cui1-img {
  flex: 1;
  overflow: hidden;
}

.cui1-img img {
  width: 100%;
  height: 90px;
  object-fit: cover;
  display: block;
}
       .gh{
       
        border-radius: 30px ;
        
        
        
      } 
           .gh:hover{
            box-shadow: 0 0 10px 5px #0dcaf0;
      transform: scale(1.1);
      transition:1s;
    }
      .cui1:hover{
      transform: scale(1.1);
      transition:1s;
    }
    .category-active{
    box-shadow: 0 0 10px 5px white;
    }
 
 
    .col-custom {
  
  margin-top: 20px; 
}
    @media (max-height: 501px) {

    
}    
    </style>
  </head>
  <body>
    <header style="width:100%;">
      <nav style="height:80px; width:100%;" class="navbar navbar-expand-lg navbar-light bg-info d-flex justify-content-center">
        <a style="margin-left:20%; color:white;" class="navbar-brand" href="#">Navbar</a>
        <button style="color:white" class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarS" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span style="color:white" class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-center bg-info" style="margin-left:20%;" id="navbarS">
          <ul class="navbar-nav gap-3">
            <li class="nav-item">
              <a class="nav-link" aria-current="page" href="home.html">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="service.html">Services</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="product.html">Products</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="about.html">About us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="contact.html">Contact</a>
            </li>
          </ul>
        </div>
      </nav>
    </header>
<section class="justify-content-center align-content-center" style="margin-top: 80px;">

<h1 align="center" style="color:#0dcaf0; font-size: 100px; padding:20px;" class="rev" >Our Services</h1>
<p align="center" style="color:#0dcaf0; font-size: 30px;" class="rev" >Explore our high-performance chemical solutions for the oil & gas, construction, pharmaceutical, and water treatment sectors.</p>
 
</section>
  
    <main>
      <section style="width:100%;" class="bg-info">
        <div class="container">
          <h1 align="center" style="padding-bottom:20px; color:white; " class="rev">Our Services</h1>
       
          <div class="row justify-content-between justify-content-around g-4">
          <div class="rev bvb col-sm-12 col-md-6 col-lg-4 <?= $current_service == 'Custom Chemical Formulation' ? 'category-active' : '' ?>" style="background:white; border-radius: 20px; " onclick="window.location.href='service.php?name=Custom Chemical Formulation'"><h1 align="center" class="text-info">Custom Chemical Formulation</h1></div>
          <div class="rev bvb col-sm-12 col-md-6 col-lg-4 <?= $current_service == 'Private Labeling & Packaging' ? 'category-active' : '' ?>" style="background:white; border-radius: 20px;" onclick="window.location.href='service.php?name=Private Labeling & Packaging'"><h1  align="center" class="text-info">Private Labeling & Packaging</h1></div>
          <div class="rev bvb col-sm-12 col-md-6 col-lg-4 <?= $current_service == 'Bulk Supply & Distribution' ? 'category-active' : '' ?>" style="background:white; border-radius: 20px; " onclick="window.location.href='service.php?name=Bulk Supply & Distribution'"><h1 align="center"  class="text-info">Bulk Supply & Distribution</h1></div>             
          <div class="rev bvb col-sm-12 col-md-6 col-lg-4 <?= $current_service == 'Regulatory Compliance & Documentation' ? 'category-active' : '' ?>" style="background:white; border-radius: 20px; " onclick="window.location.href='service.php?name=Regulatory Compliance & Documentation'"><h1 align="center" class="text-info"> Regulatory Compliance & Documentation</h1></div> 
          <div class="rev bvb col-sm-12 col-md-6 col-lg-4 <?= $current_service == 'Toll Manufacturing (Contract Manufacturing)' ? 'category-active' : '' ?>" style="background:white; border-radius: 20px; " onclick="window.location.href='service.php?name=Toll Manufacturing (Contract Manufacturing)'"><h1  align="center" class="text-info">Toll Manufacturing (Contract Manufacturing)</h1></div> 
          <div class="rev bvb col-sm-12 col-md-6 col-lg-4 <?= $current_service == 'Laboratory Testing & Quality Control' ? 'category-active' : '' ?>" style="background:white; border-radius: 20px; " onclick="window.location.href='service.php?name=Laboratory Testing & Quality Control'"><h1 align="center" class="text-info">Laboratory Testing & Quality Control</h1></div>
          <div class="rev bvb col-sm-12 col-md-6 col-lg-4 <?= $current_service == 'Sustainable Chemical Solutions' ? 'category-active' : '' ?>" style="background:white; border-radius: 20px;" onclick="window.location.href='service.php?name=Sustainable Chemical Solutions'"><h1  align="center" class="text-info">Sustainable Chemical Solutions</h1></div>
          <div class="rev bvb col-sm-12 col-md-6 col-lg-4 <?= $current_service == 'Hazardous Material Handling & Transport' ? 'category-active' : '' ?>" style="background:white; border-radius: 20px;" onclick="window.location.href='service.php?name=Hazardous Material Handling & Transport'"><h1 align="center"  class="text-info">Hazardous Material Handling & Transport</h1></div>             

          <div class="rev bvb col-sm-12 col-md-6 col-lg-4" style="background:white; border-radius: 20px; "><h1  align="center" class="text-info">Technical Support & On-Site Assistance</h1></div> 
          </div>
       
        </div>
      </section>
 
      <section style="width:100%; position: relative;" >
       
            <h1 align="center" style="padding-bottom:20px; color:#0dcaf0; margin-top: 20px; " class="rev">Description For the Service</h1>
          <div style="width:100%;" class="coj p-5 row mb-4 gx-4 gy-4 justify-content-between justify-content-around">
         <?php 

foreach ($total_info as $info): 
 
?>
     <div class="col-sm-12 col-md-6 col-lg-6 rev"><i class="bi bi-book "></i><h1 align="center" style="color:#0dcaf0; padding:20px;" >What the Service Is</h1>
  <p style="color:#0dcaf0"><?= htmlspecialchars($info['description']) ?></p>
  </div>
  <div class="col-sm-12 col-md-6 col-lg-6 rev"><i class="bi bi-book"></i><h1 align="center" style="color:#0dcaf0; padding:20px;" >Who It Is For</h1>
<p style="color:#0dcaf0"><?= htmlspecialchars($info['target_audience']) ?></p>
</div>
<div class="col-sm-12 col-md-6 col-lg-6 rev"><i class="bi bi-book"></i><h1 align="center"  style="color:#0dcaf0; padding:20px;" >Core Features or Components</h1>
<p style="color:#0dcaf0"><?= htmlspecialchars($info['features']) ?></p>
</div>
<div class="col-sm-12 col-md-6 col-lg-6 rev"><h1 align="center"  style="color:#0dcaf0; padding:20px;" >Benefits & Advantages</h1>
<p style="color:#0dcaf0"><?= htmlspecialchars($info['benefits']) ?></p>
</div>
<div class="col-sm-12 col-md-6 col-lg-6 mx-auto rev">
  
  <h1 align="center"  style="color:#0dcaf0; padding:20px;" >Pricing Information</h1>
<p style="color:#0dcaf0">
<?= htmlspecialchars($info['pricing']) ?>
</p>

</div>
      
  <?php endforeach; ?>  
          </div>

            
      </section>
    </main>
    <footer style="background-color: white;" class="text-center text-lg-start  text-info">
      <!-- Section: Social media -->
      <section style="border-bottom: 1px solid #0dcaf0;" class="d-flex justify-content-center justify-content-lg-between p-4 ">
        <!-- Left -->
        <div class="me-5 d-none d-lg-block">
          <span>Other useful informations For you:</span>
        </div>
        <!-- Left -->
    
        <!-- Right -->
        <div>
          <a href="" class="me-4 text-reset">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="" class="me-4 text-reset">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="" class="me-4 text-reset">
            <i class="fab fa-google"></i>
          </a>
          <a href="" class="me-4 text-reset">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="" class="me-4 text-reset">
            <i class="fab fa-linkedin"></i>
          </a>
          <a href="" class="me-4 text-reset">
            <i class="fab fa-github"></i>
          </a>
        </div>
        <!-- Right -->
      </section>
      <!-- Section: Social media -->
    
      <!-- Section: Links  -->
      <section class="">
        <div class="container text-center text-md-start mt-5">
          <!-- Grid row -->
          <div class="row mt-3">
            <!-- Grid column -->
            <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
              <!-- Content -->
              <h6 class="text-uppercase fw-bold mb-4">
                <i class="fas fa-gem me-3"></i>Samyou chem
              </h6>
              <p>
                Here you can use rows and columns to organize your footer content. Lorem ipsum
                dolor sit amet, consectetur adipisicing elit.
              </p>
            </div>
            <!-- Grid column -->
    
            <!-- Grid column -->
            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
              <!-- Links -->
              <h6 class="text-uppercase fw-bold mb-4">
               Social media 
              </h6>
              <p>
                <a href="#!" class="text-reset">Facebook</a>
              </p>
              <p>
                <a href="#!" class="text-reset">instagram</a>
              </p>
              <p>
                <a href="#!" class="text-reset">Linkedin</a>
              </p>
              <p>
                <a href="#!" class="text-reset">Twitter</a>
              </p>
            </div>
            <!-- Grid column -->
    
            <!-- Grid column -->
            <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
              <!-- Links -->
              <h6 class="text-uppercase fw-bold mb-4">
               Website links
              </h6>
              <p>
                <a href="#!" class="text-reset">Home</a>
              </p>
              <p>
                <a href="#!" class="text-reset">Services</a>
              </p>
              <p>
                <a href="#!" class="text-reset">Products</a>
              </p>
              <p>
                <a href="#!" class="text-reset">About us</a>
              </p>
              <p>
                <a href="#!" class="text-reset">Contact</a>
              </p>
            </div>
            <!-- Grid column -->
    
            <!-- Grid column -->
            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
              <!-- Links -->
              <h6 class="text-uppercase fw-bold mb-4">Contact</h6>
              <p><i class="fas fa-home me-3"></i> New York, NY 10012, US</p>
              <p>
                <i class="fas fa-envelope me-3"></i>
                info@example.com
              </p>
              <p><i class="fas fa-phone me-3"></i> + 01 234 567 88</p>
              <p><i class="fas fa-print me-3"></i> + 01 234 567 89</p>
            </div>
            <!-- Grid column -->
          </div>
          <!-- Grid row -->
        </div>
      </section>
      <!-- Section: Links  -->
    
      <!-- Copyright -->
      <div class="text-center p-4" style="border-top: 1px solid #0dcaf0;">
        All right reserved to Samyou chem trade Company
        
      </div>
      <!-- Copyright -->
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"  integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://unpkg.com/scrollreveal"></script>

<!-- ScrollReveal Setup -->
<script>
  ScrollReveal().reveal('.rev', {
    delay: 200,
    distance: '50px',
    duration: 3000,
    easing: 'ease',
    origin: 'left',
    reset: false
  });
</script>
    
  </body>
</html>