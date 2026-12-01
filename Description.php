<?php
// Step 1: Connect to the database
$host = "localhost";
$dbname = "companywebsite";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect to product page or show error
    header("Location: product.php");
    exit();
}
    else if(isset($_GET['id'])) {
        $productId = (int)$_GET['id'];

        // Step 3: Fetch product info
        $stmt = $conn->prepare("SELECT * FROM Product WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            $productName = htmlspecialchars($product['name']);
    
            $productDesc = htmlspecialchars($product['description']);
        } else {
            $error = "Product not found.";
        }
    } else {
        $error = "No product ID provided.";
    }
} catch (PDOException $e) {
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
       
        width: 50%;
        height:400px;
   
   
      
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
    
    .cui1{
        border:2px solid white;
        border-radius: 10px ;
        box-shadow: 0 0 10px 5px white;
        width:30%;
        height:120px;
       position:relative;
       transition:1s;
       background:white;
       color:#0dcaf0;
        
      }
      .cui1:hover{
      transform: scale(1.1);
      transition:1s;
    }
    @media (max-height: 501px) {

    
}    
    </style>
  </head>
  <body>
    <header style="width:100%;">
      <nav style="height:80px; width:100%;" class="navbar navbar-expand-lg navbar-light bg-info d-flex justify-content-center ">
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

   

    <main>
    <section style="background:white; width:100%;">
       
          <h1 align="center" style="padding-top:20px; color:#0dcaf0;">Description of the product</h1>
           <div style="width:100%;" class="coj p-5 row mb-4 g-4 justify-content-between justify-content-around">
           <div class="cui col-sm-12 col-md-6 col-lg-4" style="position: relative;"><p style="color:#0dcaf0; font-weight: bold;" align="center"><?= htmlspecialchars($product['description']) ?></p></div>
           <div class=" row col-sm-12 col-md-6 col-lg-4" >
             <div class="col-12"><img src="./<?= htmlspecialchars($product['photo']) ?>" alt="prodcut image" style="height: 100%; width:100%;"></div>
            <div class="col-12"> <p style="color:#0dcaf0; font-weight: bold;" align="center">Name:<?= htmlspecialchars($product['name']) ?></p> </div>
            <div class="col-12"><p style="color:#0dcaf0; font-weight: bold; margin: bottom 50px;" align="center">Price : <?= htmlspecialchars($product['price']) ?>$</p>
           </div>
       </div>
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
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>