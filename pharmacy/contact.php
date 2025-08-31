<?php
$page_title = "Contact Us - Sunrise College of Pharmacy | Nechhwa, Sikar, Rajasthan";
$page_description = "Contact Sunrise College of Pharmacy in Nechhwa, Sikar, Rajasthan. Get directions, phone numbers, email addresses and send us your inquiries through our contact form.";
include 'includes/header.php';
?>

<!-- Contact Header -->
<section class="contact-header py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 mb-4">Contact Us</h1>
                <p class="lead">Get in touch with us for any inquiries about admissions, courses, or general information.</p>
            </div>
            <div class="col-lg-6">
                <img src="public/images/contact-banner.jpg" alt="Contact Us" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="contact-info py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-map-marker-alt fa-3x text-primary mb-3"></i>
                        <h4>Address</h4>
                        <p>Sunrise College of Pharmacy<br>
                        Nechhwa, Sikar<br>
                        Rajasthan - 332025</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-phone fa-3x text-primary mb-3"></i>
                        <h4>Phone</h4>
                        <p>Main Office: +91 1234567890<br>
                        Admission Cell: +91 9876543210<br>
                        Toll Free: 1800-XXX-XXXX</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-envelope fa-3x text-primary mb-3"></i>
                        <h4>Email</h4>
                        <p>info@sunrisepharmacy.edu.in<br>
                        admissions@sunrisepharmacy.edu.in<br>
                        principal@sunrisepharmacy.edu.in</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section class="contact-form py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Send us a Message</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form class="card shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="container-fluid p-0">
        <div class="embed-responsive embed-responsive-21by9">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3556.1234567890123!2d75.12345678901234!3d27.12345678901234!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjfCsDA3JzM0LjQiTiA3NcKwMDcnMzQuNCJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
            </iframe>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
