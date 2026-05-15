<?php
/**
 * Footer File for Baker Best Bakery
 * Includes all footer content and scripts
 */
?>

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer my-6 mb-0 py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Bakery Address</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Point Petro Road, Nallur, Jaffna.</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+94773809218</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>Bakerbest@gmail.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href="https://www.bing.com/ck/a?!&&p=a7a499a957c04a2163b74e2a13fc70c69e13dc97ce117cdb95a91851001ce7a2JmltdHM9MTc2MjQ3MzYwMA&ptn=3&ver=2&hsh=4&fclid=3ab2242f-902c-654a-2bf3-32bd916e64a2&psq=twitter&u=a1aHR0cHM6Ly90d2l0dGVyLmNvbS8"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href="https://www.bing.com/ck/a?!&&p=be8daa435056860f1dfc53b52a60847cbd349c4586bc4bebc3bc3cea08faf7b3JmltdHM9MTc2MjQ3MzYwMA&ptn=3&ver=2&hsh=4&fclid=3ab2242f-902c-654a-2bf3-32bd916e64a2&psq=facebook&u=a1aHR0cHM6Ly93d3cuZmFjZWJvb2suY29tLw"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-1" href="https://www.bing.com/ck/a?!&&p=f82dbda4fa19919c8646140501b25f7ea1d30d8aefc06de44130b84284c871a0JmltdHM9MTc2MjQ3MzYwMA&ptn=3&ver=2&hsh=4&fclid=3ab2242f-902c-654a-2bf3-32bd916e64a2&psq=youtube&u=a1aHR0cHM6Ly93d3cueW91dHViZS5jb20v"><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-square btn-outline-light rounded-circle me-0" href="https://www.bing.com/ck/a?!&&p=6049563a9a7633b4beb6ace7e184f57e391332f5e9d33f8c6e8d0c0a947887e6JmltdHM9MTc2MjQ3MzYwMA&ptn=3&ver=2&hsh=4&fclid=3ab2242f-902c-654a-2bf3-32bd916e64a2&psq=linkedin&u=a1aHR0cHM6Ly93d3cubGlua2VkaW4uY29tLw"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Quick Links</h4>
                    <a class="btn btn-link" href="aboutus.php">About Us</a>
                    <a class="btn btn-link" href="contact.php">Contact Us</a>
                    <a class="btn btn-link" href="order.php">Order</a>
                    <a class="btn btn-link" href="products.php">Products</a>
                    <a class="btn btn-link" href="gallery.php">Gallery</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Photo Gallery</h4>
                    <div class="row g-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="img/product-1.jpg" alt="Cake">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="img/product-2.jpg" alt="Bread">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="img/product-3.jpg" alt="Cookies">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="img/product-2.jpg" alt="Bread">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="img/product-3.jpg" alt="Cookies">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light rounded p-1" src="img/product-1.jpg" alt="Cake">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <!-- PHP Specific Scripts -->
    <?php if (isset($success_message)): ?>
        <script>
            alert('<?php echo $success_message; ?>');
        </script>
    <?php endif; ?>

    <?php if (isset($error_message)): ?>
        <script>
            alert('Error: <?php echo $error_message; ?>');
        </script>
    <?php endif; ?>
</body>
</html>