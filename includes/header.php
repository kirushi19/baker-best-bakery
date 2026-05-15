<?php
// Start session
session_start();

// Set default page title if not set
if (!isset($page_title)) {
    $page_title = "Baker Best Bakery";
}

// Get current page for active menu
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="bakery, cakes, bread, cookies, Jaffna bakery" name="keywords">
    <meta content="Best bakery in Jaffna - Fresh cakes, bread, and cookies daily" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="container-fluid top-bar bg-dark text-light px-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="row gx-0 align-items-center d-none d-lg-flex">
            <div class="col-lg-6 px-5 text-start">
                <ol class="breadcrumb mb-0"> 
                    <!-- <li class="breadcrumb-item"><a class="small text-light" href="index.php">Home</a></li> -->
                    <!-- <li class="breadcrumb-item"><a class="small text-light" href="#">Career</a></li> -->
                    <!-- <li class="breadcrumb-item"><a class="small text-light" href="#">Terms</a></li> -->
                    <!-- <li class="breadcrumb-item"><a class="small text-light" href="#">Privacy</a></li> -->
                </ol>
            </div>
            <div class="col-lg-6 px-5 text-end">
                <small>Follow us:</small>
                <div class="h-100 d-inline-flex align-items-center">
                    <a class="btn-lg-square text-primary border-end rounded-0" href="https://www.bing.com/ck/a?!&&p=be8daa435056860f1dfc53b52a60847cbd349c4586bc4bebc3bc3cea08faf7b3JmltdHM9MTc2MjQ3MzYwMA&ptn=3&ver=2&hsh=4&fclid=3ab2242f-902c-654a-2bf3-32bd916e64a2&psq=facebook&u=a1aHR0cHM6Ly93d3cuZmFjZWJvb2suY29tLw"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn-lg-square text-primary border-end rounded-0" href="https://www.bing.com/ck/a?!&&p=a7a499a957c04a2163b74e2a13fc70c69e13dc97ce117cdb95a91851001ce7a2JmltdHM9MTc2MjQ3MzYwMA&ptn=3&ver=2&hsh=4&fclid=3ab2242f-902c-654a-2bf3-32bd916e64a2&psq=twitter&u=a1aHR0cHM6Ly90d2l0dGVyLmNvbS8"><i class="fab fa-twitter"></i></a>
                    <a class="btn-lg-square text-primary border-end rounded-0" href="https://www.bing.com/ck/a?!&&p=6049563a9a7633b4beb6ace7e184f57e391332f5e9d33f8c6e8d0c0a947887e6JmltdHM9MTc2MjQ3MzYwMA&ptn=3&ver=2&hsh=4&fclid=3ab2242f-902c-654a-2bf3-32bd916e64a2&psq=linkedin&u=a1aHR0cHM6Ly93d3cubGlua2VkaW4uY29tLw"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn-lg-square text-primary pe-0" href="https://www.bing.com/ck/a?!&&p=0de63decdbdc7e81e0522f1ebab5361c202c18d362a5ec931f5bc038fff4728cJmltdHM9MTc2MjQ3MzYwMA&ptn=3&ver=2&hsh=4&fclid=3ab2242f-902c-654a-2bf3-32bd916e64a2&psq=instagram&u=a1aHR0cHM6Ly93d3cuaW5zdGFncmFtLmNvbS8"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
        <a href="index.php" class="navbar-brand ms-4 ms-lg-0 d-flex align-items-center">
            <img src="img/logoblack.png" alt="Baker Best Bakery Logo" class="rounded-circle me-2" style="width: 50px; height: 50px; object-fit: cover;">
            <h1 class="text-primary m-0">Baker Best Bakery</h1>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto p-4 p-lg-0">
                <a href="index.php" class="nav-item nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
                <a href="aboutus.php" class="nav-item nav-link <?php echo ($current_page == 'aboutus.php') ? 'active' : ''; ?>">About us</a>
                <a href="products.php" class="nav-item nav-link <?php echo ($current_page == 'products.php') ? 'active' : ''; ?>">Menu</a>
                <a href="order.php" class="nav-item nav-link <?php echo ($current_page == 'order.php') ? 'active' : ''; ?>">Order</a>
                <a href="gallery.php" class="nav-item nav-link <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>">Gallery</a>
                <a href="contact.php" class="nav-item nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>
            </div>
            <div class=" d-none d-lg-flex">
                <div class="flex-shrink-0 btn-lg-square border border-light rounded-circle">
                    <i class="fa fa-phone text-primary"></i>
                </div>
                <div class="ps-3">
                    <small class="text-primary mb-0">Call Us</small>
                    <p class="text-light fs-5 mb-0">+94773809218</p>
                </div>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Session Messages -->
    <?php if (isset($_SESSION['success'])): ?>
    <div class="container mt-4">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
    <div class="container mt-4">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>