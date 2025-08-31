<?php
$page_title = "Admissions - Apply for D.Pharm & B.Pharm | Sunrise College of Pharmacy";
$page_description = "Apply for D.Pharm and B.Pharm programs at Sunrise College of Pharmacy. Find information about admission process, eligibility, fee structure, and application forms.";
include 'includes/header.php';
?>

<!-- Admissions Header -->
<section class="admissions-header bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 mb-4">Admissions Open 2024-25</h1>
                <p class="lead">Join one of Rajasthan's premier pharmacy institutions</p>
                <a href="#apply-now" class="btn btn-light btn-lg mt-3">Apply Now</a>
            </div>
            <div class="col-lg-6">
                <img src="public/images/admission-banner.jpg" alt="Admission Process" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Courses Offered -->
<section class="courses-section py-5">
    <div class="container">
        <h2 class="text-center mb-5">Programs Offered</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title">D.Pharm (Diploma in Pharmacy)</h3>
                        <p class="card-text">
                            <strong>Duration:</strong> 2 Years<br>
                            <strong>Seats:</strong> 60<br>
                            <strong>Eligibility:</strong> 10+2 with PCM/PCB
                        </p>
                        <a href="#d-pharm" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title">B.Pharm (Bachelor of Pharmacy)</h3>
                        <p class="card-text">
                            <strong>Duration:</strong> 4 Years<br>
                            <strong>Seats:</strong> 100<br>
                            <strong>Eligibility:</strong> 10+2 with PCM/PCB
                        </p>
                        <a href="#b-pharm" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Admission Process -->
<section class="admission-process py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Admission Process</h2>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="timeline">
                    <div class="timeline-item">
                        <h4>Step 1: Application Submission</h4>
                        <p>Fill and submit the online application form with required documents</p>
                    </div>
                    <div class="timeline-item">
                        <h4>Step 2: Document Verification</h4>
                        <p>Original documents verification at the college campus</p>
                    </div>
                    <div class="timeline-item">
                        <h4>Step 3: Merit List</h4>
                        <p>Selection based on merit list and state-level entrance exam</p>
                    </div>
                    <div class="timeline-item">
                        <h4>Step 4: Fee Payment</h4>
                        <p>Secure your seat by paying the admission fee</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Application Form -->
<section id="apply-now" class="application-form py-5">
    <div class="container">
        <h2 class="text-center mb-5">Apply Now</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form class="card shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="fullName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="fullName" required>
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
                            <label for="course" class="form-label">Course Applied For</label>
                            <select class="form-select" id="course" required>
                                <option value="">Select Course</option>
                                <option value="dpharm">D.Pharm</option>
                                <option value="bpharm">B.Pharm</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message (Optional)</label>
                            <textarea class="form-control" id="message" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Fee Structure -->
<section class="fee-structure py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Fee Structure</h2>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="table-responsive">
                    <table class="table table-bordered bg-white">
                        <thead class="table-primary">
                            <tr>
                                <th>Course</th>
                                <th>Tuition Fee (Per Year)</th>
                                <th>Development Fee</th>
                                <th>Other Charges</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>D.Pharm</td>
                                <td>₹50,000</td>
                                <td>₹10,000</td>
                                <td>₹5,000</td>
                                <td>₹65,000</td>
                            </tr>
                            <tr>
                                <td>B.Pharm</td>
                                <td>₹75,000</td>
                                <td>₹15,000</td>
                                <td>₹7,000</td>
                                <td>₹97,000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
