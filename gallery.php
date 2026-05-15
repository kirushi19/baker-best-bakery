<?php
$page_title = "Baker Best - Home";
include('includes/header.php');
?>

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-2 text-white mb-4 animated slideInDown">Photo Gallery</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item text-primary" aria-current="page">Gallery</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Gallery Start -->
<div class="container-xxl py-6">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <p class="text-primary text-uppercase mb-2">// Our Gallery</p>
            <h1 class="display-6 mb-4">Explore Our Bakery Through Photos</h1>
        </div>

        <!-- Gallery Filter Buttons -->
        <div class="text-center mb-4 wow fadeInUp" data-wow-delay="0.2s">
            <button class="btn btn-primary mx-1 active" data-filter="all">All</button>
            <button class="btn btn-outline-primary mx-1" data-filter="cakes">Cakes</button>
            <button class="btn btn-outline-primary mx-1" data-filter="breads">Breads & Pastries</button>
            <button class="btn btn-outline-primary mx-1" data-filter="pastries">Bun & Cookies</button>
            <button class="btn btn-outline-primary mx-1" data-filter="shop">Our Shop</button>
        </div>

        <div class="row g-4 gallery-container">
            <!-- 🎂 CAKE SECTION - 6 Images -->
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item cakes wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galbirthdaycake.jpg" alt="birthday Cake" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Birthday Cake</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item cakes wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galweddingcake.jpg" alt="Wedding Cake" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Wedding Cake</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item cakes wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galcupcake.webp" alt="cup Cake" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Cup Cake</small>
                    </div>
                </div>
            </div>
           <div class="col-lg-3 col-md-4 col-sm-6 gallery-item cakes wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galcheesecake.webp" alt="Cheese Cake" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Cheese Cake</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item cakes wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galbuttercake.webp" alt="butter Cake" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Butter Cake</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item cakes wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galvalentinescake.webp" alt="valentines Cake" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Valentines Cake</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item cakes wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galchocalatecake.webp" alt="chocalate Cake" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Chocalate Cake</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item cakes wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galvanilaspongecake.jpg" alt="vanila Cake" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Vanila Sponge Cake</small>
                    </div>
                </div>
            </div>

            <!-- 🍞 BREAD SECTION - 5 Images -->
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item breads wow fadeInUp" data-wow-delay="0.1s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galbread.webp" alt="Slice Bread" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Slice Bread</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item breads wow fadeInUp" data-wow-delay="0.1s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galwhitebread.webp" alt="Bread" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Bread</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item breads wow fadeInUp" data-wow-delay="0.1s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galwhole-wheat-bread-21.jpg" alt="Wheat Bread" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Wheat Bread</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item breads wow fadeInUp" data-wow-delay="0.1s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galroastbread.webp" alt="rosat Bread" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Roast Bread</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item breads wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galpastries.jpg" alt="chicken pastries" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Chicken Pastries</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item breads wow fadeInUp" data-wow-delay="0.3s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galeggpuffs.jpg" alt="egg puffs" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Egg Puffs</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item breads wow fadeInUp" data-wow-delay="0.4s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galcinamonrolls.webp" alt="cinnamon rolls" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Cinnamon Roll</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item breads wow fadeInUp" data-wow-delay="0.5s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galdonuts.webp" alt="donuts" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Donuts</small>
                    </div>
                </div>
            </div>

            <!-- 🍪 Bun SECTION - 5 Images -->
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item pastries wow fadeInUp" data-wow-delay="0.1s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galteabun.jpeg" alt="tea bun" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Tea Bun</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item pastries wow fadeInUp" data-wow-delay="0.1s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galcurrybun.jpg" alt="Curry bun" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Curry Bun</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item pastries wow fadeInUp" data-wow-delay="0.1s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galburger.jpg" alt="burger" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Burger</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item pastries wow fadeInUp" data-wow-delay="0.1s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galeggbun.jpg" alt="egg bun" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Egg Bun</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item pastries wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galcreambun.jpg" alt="creambun" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Cream Bun</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item pastries wow fadeInUp" data-wow-delay="0.3s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galchcookies.webp" alt="chocalate cookies" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Chocalate Cookies</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item pastries wow fadeInUp" data-wow-delay="0.4s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galchipcookies.webp" alt="chip cookies" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Chip Cookies</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item pastries wow fadeInUp" data-wow-delay="0.5s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galbrownie.jpg" alt="brownie" style="width: 250px; height: 350px; object-fit: cover;">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Brownie</small>
                    </div>
                </div>
            </div><br><br>

            <h1 class="display-6 mb-4" style="text-align:center;">Our Bakery</h1>

            <!-- 🏪 SHOP SECTION - 4 Images -->
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item shop wow fadeInUp" data-wow-delay="0.1s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galaaainterior.png" alt="Bakery Interior" >
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Our Bakery Interior</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item shop wow fadeInUp" data-wow-delay="0.2s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galaaaproductlist.png" alt="Bakery Display">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Product Display</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item shop wow fadeInUp" data-wow-delay="0.3s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galaaabakingarea.png" alt="Baking Area">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Baking Area</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 gallery-item shop wow fadeInUp" data-wow-delay="0.4s">
                <div class="gallery-card position-relative rounded overflow-hidden">
                    <img class="img-fluid w-100" src="img/galaaaservice.png" alt="Customer Service">
                    <div class="gallery-caption bg-dark bg-opacity-50 text-white p-2">
                        <small>Customer Service</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Gallery End -->

<!-- Gallery Filter JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('[data-filter]');
    const galleryItems = document.querySelectorAll('.gallery-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filterValue = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active', 'btn-primary'));
            filterButtons.forEach(btn => btn.classList.add('btn-outline-primary'));
            this.classList.add('active', 'btn-primary');
            this.classList.remove('btn-outline-primary');
            
            // Filter items
            galleryItems.forEach(item => {
                if (filterValue === 'all' || item.classList.contains(filterValue)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include('includes/footer.php'); ?>