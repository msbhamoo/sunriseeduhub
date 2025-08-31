<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Sunrise College for Higher Studies</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./style.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
    <!-- Navigation Bar -->
    <?php include 'includes/nav.php'; ?>

    <!-- Page Header -->
    <section class="page-header text-center text-white">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Contact Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.html" class="text-white">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Contact Us</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Contact Information Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="contact-info-card">
                        <div class="icon-box mb-4">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h4 class="mb-3">Our Location</h4>
                        <p>Sunrise College for Higher Studies<br>Nechhwa, Sikar District<br>Rajasthan, India - 332404</p>
                        <a href="https://maps.google.com" target="_blank" class="btn-link">Get Directions <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="contact-info-card">
                        <div class="icon-box mb-4">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <h4 class="mb-3">Call Us</h4>
                        <p><strong>Main Office:</strong> +91 1234567890<br>
                           <strong>Admission Helpline:</strong> +91 9876543210<br>
                           <strong>Fax:</strong> +91 1234567899</p>
                        <a href="tel:+911234567890" class="btn-link">Call Now <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="contact-info-card">
                        <div class="icon-box mb-4">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <h4 class="mb-3">Email Us</h4>
                        <p><strong>General Inquiries:</strong> info@sunrisecollege.edu.in<br>
                           <strong>Admissions:</strong> admissions@sunrisecollege.edu.in<br>
                           <strong>Principal:</strong> principal@sunrisecollege.edu.in</p>
                        <a href="mailto:info@sunrisecollege.edu.in" class="btn-link">Send Email <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map and Form Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title mb-4">Find <span>Us</span></h2>
                    <div class="contact-map">
                        <!-- Google Maps iframe would go here, using placeholder for now -->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3553.5435651799946!2d75.1656!3d27.0875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjfCsDA1JzE1LjAiTiA3NcKwMDknNTYuMiJF!5e0!3m2!1sen!2sin!4v1626875717786!5m2!1sen!2sin" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title mb-4">Get in <span>Touch</span></h2>
                    <div class="contact-form">
                        <form>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Your Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="subject" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Your Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" rows="5" required></textarea>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary px-4 py-2">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Operating Hours Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Operating <span>Hours</span></h2>
                <p class="section-subtitle">Our offices are open during the following hours</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Department</th>
                                    <th>Weekdays</th>
                                    <th>Saturday</th>
                                    <th>Sunday</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Main Office</td>
                                    <td>9:00 AM - 5:00 PM</td>
                                    <td>9:00 AM - 1:00 PM</td>
                                    <td>Closed</td>
                                </tr>
                                <tr>
                                    <td>Admissions Office</td>
                                    <td>9:00 AM - 4:00 PM</td>
                                    <td>9:00 AM - 2:00 PM</td>
                                    <td>Closed</td>
                                </tr>
                                <tr>
                                    <td>Library</td>
                                    <td>9:00 AM - 6:00 PM</td>
                                    <td>9:00 AM - 4:00 PM</td>
                                    <td>Closed</td>
                                </tr>
                                <tr>
                                    <td>Computer Lab</td>
                                    <td>9:00 AM - 5:00 PM</td>
                                    <td>10:00 AM - 3:00 PM</td>
                                    <td>Closed</td>
                                </tr>
                                <tr>
                                    <td>Accounts Department</td>
                                    <td>10:00 AM - 3:00 PM</td>
                                    <td>10:00 AM - 1:00 PM</td>
                                    <td>Closed</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info mt-3">
                        <i class="bi bi-info-circle me-2"></i> The college remains closed on public holidays. Special arrangements can be made for urgent matters by prior appointment.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Frequently Asked <span>Questions</span></h2>
                <p class="section-subtitle">Find answers to commonly asked questions about our college</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="accordion" id="contactFAQ">
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    How can I reach the college using public transport?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#contactFAQ">
                                <div class="accordion-body">
                                    <p>The college is located in Nechhwa, Sikar District, and is accessible by various modes of public transport. Regular buses operate from Sikar city to Nechhwa. The nearest bus stop is about 500 meters from the campus. Auto-rickshaws and taxis are also available from Sikar railway station and bus stand to reach the college.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Is hostel accommodation available for students?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#contactFAQ">
                                <div class="accordion-body">
                                    <p>Yes, the college provides separate hostel facilities for boys and girls. The hostels are located within the campus and offer comfortable accommodation with necessary amenities. For hostel admission, please contact the Hostel Warden at +91 9876543211 or email at hostel@sunrisecollege.edu.in.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 shadow-sm mb-3">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    How can I apply for admission if I'm unable to visit the campus?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#contactFAQ">
                                <div class="accordion-body">
                                    <p>You can apply online through our website by filling the online application form available on the Admissions page. Alternatively, you can request an application form via email at admissions@sunrisecollege.edu.in. The completed form along with necessary documents can be submitted online or sent by post to our address.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 shadow-sm">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    Is there any placement assistance provided by the college?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#contactFAQ">
                                <div class="accordion-body">
                                    <p>Yes, the college has a dedicated Training and Placement Cell that provides career guidance and placement assistance to students. The cell organizes campus recruitment drives, career counseling sessions, and skill development workshops. For placement-related queries, contact the Placement Officer at placement@sunrisecollege.edu.in.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Connect With Us Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title mb-4">Connect With <span>Us</span></h2>
                    <p>Stay connected with Sunrise College through our social media channels for the latest updates, events, and announcements. Follow us to be a part of our vibrant academic community.</p>
                    <div class="social-connect mt-4">
                        <a href="#" class="social-btn facebook me-2">
                            <i class="bi bi-facebook"></i> Facebook
                        </a>
                        <a href="#" class="social-btn youtube me-2">
                            <i class="bi bi-youtube"></i> YouTube
                        </a>
                        <a href="#" class="social-btn instagram me-2">
                            <i class="bi bi-instagram"></i> Instagram
                        </a>
                        <a href="#" class="social-btn linkedin">
                            <i class="bi bi-linkedin"></i> LinkedIn
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="card-title mb-4">Subscribe to our Newsletter</h4>
                            <p class="card-text mb-4">Sign up for our monthly newsletter to receive updates about college events, admission notifications, and academic achievements.</p>
                            <form class="row g-3">
                                <div class="col-md-8">
                                    <input type="email" class="form-control" placeholder="Enter your email" required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary w-100">Subscribe</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- footer  -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>