<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<div class="container-fluid bg-primary py-5 text-white text-center">
    <div class="container py-5">
        <h1 class="display-4 fw-bold" data-aos="fade-up">Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Contact Us</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Contact Info Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-heading" data-aos="fade-up">Get in Touch</h2>
                <p class="lead" data-aos="fade-up" data-aos-delay="100">We'd love to hear from you. Here's how you can reach us.</p>
            </div>
        </div>
        
        <div class="row">
            <!-- Address -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4 class="mb-3">Our Location</h4>
                    <p>123 College Road, Medical District</p>
                    <p>City, State, ZIP</p>
                    <p>Landmark: Near General Hospital</p>
                </div>
            </div>
            
            <!-- Contact Numbers -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h4 class="mb-3">Phone Numbers</h4>
                    <p>Main Office: +1 234-567-8900</p>
                    <p>Admissions: +1 234-567-8901</p>
                    <p>Student Affairs: +1 234-567-8902</p>
                </div>
            </div>
            
            <!-- Email Addresses -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4 class="mb-3">Email Addresses</h4>
                    <p>General Inquiries: info@sunrisepharmacy.edu</p>
                    <p>Admissions: admissions@sunrisepharmacy.edu</p>
                    <p>Principal's Office: principal@sunrisepharmacy.edu</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <h2 class="section-heading">Send Us a Message</h2>
                <p class="mb-4">Have questions or need more information? Fill out the form below and we'll get back to you as soon as possible.</p>
                
                <form class="contact-form needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" placeholder="Your Name" required>
                            <div class="invalid-feedback">
                                Please enter your name.
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" placeholder="Your Email" required>
                            <div class="invalid-feedback">
                                Please enter a valid email address.
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" placeholder="Your Phone Number">
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <select class="form-select" id="subject" required>
                            <option value="" selected disabled>Select a subject</option>
                            <option value="Admission Inquiry">Admission Inquiry</option>
                            <option value="Course Information">Course Information</option>
                            <option value="Faculty Related">Faculty Related</option>
                            <option value="Infrastructure">Infrastructure</option>
                            <option value="Feedback">Feedback</option>
                            <option value="Others">Others</option>
                        </select>
                        <div class="invalid-feedback">
                            Please select a subject.
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" rows="5" placeholder="Your Message" required></textarea>
                        <div class="invalid-feedback">
                            Please enter your message.
                        </div>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="privacy-policy" required>
                        <label class="form-check-label" for="privacy-policy">I agree to the privacy policy and terms of use.</label>
                        <div class="invalid-feedback">
                            You must agree before submitting.
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit Message</button>
                </form>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <div class="map-container">
                    <!-- Replace with your Google Maps embed code -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d387193.3059353029!2d-74.25986763318994!3d40.69714941512199!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sin!4v1656624519603!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                
                <div class="mt-4">
                    <h4>Office Hours</h4>
                    <p><strong>Monday to Friday:</strong> 9:00 AM to 5:00 PM</p>
                    <p><strong>Saturday:</strong> 9:00 AM to 1:00 PM</p>
                    <p><strong>Sunday:</strong> Closed</p>
                    
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle me-2"></i> Admission office remains open on all working days. For any urgent queries over weekends, please email us at admissions@sunrisepharmacy.edu
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-heading" data-aos="fade-up">Frequently Asked Questions</h2>
                <p class="lead" data-aos="fade-up" data-aos-delay="100">Find answers to commonly asked questions about our college and courses</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-8 mx-auto" data-aos="fade-up">
                <div class="accordion" id="contactFAQ">
                    <!-- FAQ Item 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                What are the admission requirements for D.Pharm and B.Pharm courses?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                For D.Pharm, candidates must have passed 10+2 or equivalent examination with Physics, Chemistry, and either Biology or Mathematics. For B.Pharm, candidates must have passed 10+2 or equivalent examination with Physics, Chemistry, and either Biology or Mathematics with a minimum aggregate of 50% marks (45% for reserved categories). Admission is based on merit and/or entrance examination scores as per the prevailing regulations.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                What is the fee structure for the courses offered?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                The fee structure varies for different courses and may be subject to change as per regulatory guidelines. For the current academic year, the annual tuition fee for D.Pharm is approximately $3,000 and for B.Pharm is approximately $4,500. Additional fees may apply for laboratory, examination, and other services. Please contact our admissions office for the detailed and most up-to-date fee structure.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Are there any scholarships or financial aid options available?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                Yes, we offer various scholarships based on merit, need, and other criteria. We also facilitate education loans through partner banks and financial institutions. Additionally, eligible students can apply for government scholarships and financial aid programs. Please visit our financial aid office or contact the admissions department for more information on available options.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                What career opportunities are available after completing these courses?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                Graduates from our pharmacy programs can pursue careers in various sectors including hospital pharmacy, community pharmacy, pharmaceutical industry (research, manufacturing, quality control, etc.), clinical research, regulatory affairs, drug development, academics, and research institutions. They can also opt for higher education like M.Pharm, Ph.D., MBA in Pharmaceutical Management, etc., to enhance their career prospects further.
                            </div>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                Does the college provide hostel facilities?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                Yes, we provide separate hostel facilities for boys and girls with modern amenities including furnished rooms, dining facilities, recreation areas, Wi-Fi, and 24/7 security. The hostels are located within the campus premises, ensuring a safe and convenient environment for students. For hostel fee details and availability, please contact our administrative office.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>