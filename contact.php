<?php
$page_title = "Contact Us - Baker Best";
include('includes/header.php');

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // Here you would typically save to database and send email
    $contact_success = true;
}
?>

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-2 text-white mb-4 animated slideInDown">Contact Us</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item text-primary" aria-current="page">Contact</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Contact Start -->
<div class="container-xxl py-6">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <p class="text-primary text-uppercase mb-2">// Contact Us</p>
            <h1 class="display-6 mb-4">Get In Touch With Us</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-5 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="d-flex align-items-center mb-5">
                    <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-4">
                        <i class="fa fa-map-marker-alt text-white"></i>
                    </div>
                    <div>
                        <h5>Our Location</h5>
                        <p class="mb-0">Point Petro Road, Nallur, Jaffna.</p>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-5">
                    <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-4">
                        <i class="fa fa-phone-alt text-white"></i>
                    </div>
                    <div>
                        <h5>Call Us</h5>
                        <p class="mb-0">+94773809218</p>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-4">
                        <i class="fa fa-envelope text-white"></i>
                    </div>
                    <div>
                        <h5>Email Us</h5>
                        <p class="mb-0">Bakerbest@gmail.com</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <?php if (isset($contact_success) && $contact_success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Thank you!</strong> Your message has been sent successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <form method="POST" action="process/process_contact.php">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                                <label for="name">Your Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required>
                                <label for="email">Your Email</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
                                <label for="subject">Subject</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="Leave a message here" id="message" name="message" style="height: 150px" required></textarea>
                                <label for="message">Message</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary rounded-pill py-3 px-5" type="submit">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<!-- Map Start -->
<div class="container-xxl py-6 px-0 wow fadeInUp" data-wow-delay="0.1s">
    <div class="bg-dark">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3945.207284715936!2d80.02985707470021!3d9.66887379038658!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3aff57bb6b8dffff%3A0x7c0f2c1154c4964c!2sNallur%2C%20Jaffna!5e0!3m2!1sen!2slk!4v1700000000000!5m2!1sen!2slk" 
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>
<!-- Map End -->

<?php include('includes/footer.php'); ?>