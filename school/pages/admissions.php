<?php include '../includes/header.php'; ?>
    <!-- Page Banner -->
    <section class="page-banner">
        <div class="container">
            <h1>Admissions</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.html">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Admissions</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Admission Process -->
    <section class="admission-process py-5">
        <div class="container">
            <h2 class="section-title">Admission Process</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="process-steps">
                        <div class="process-step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Application Form</h4>
                                <p>Fill out the online application form or collect it from the school office</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h4>Document Submission</h4>
                                <p>Submit required documents including previous academic records</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h4>Entrance Test</h4>
                                <p>Appear for the entrance test (for classes 2 and above)</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <h4>Interview</h4>
                                <p>Personal interview with student and parents</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="admission-form card">
                        <div class="card-body">
                            <h3 class="card-title">Enquiry Form</h3>
                            <form id="admissionEnquiryForm">
                                <div class="mb-3">
                                    <label for="studentName" class="form-label">Student's Name</label>
                                    <input type="text" class="form-control" id="studentName" required>
                                </div>
                                <div class="mb-3">
                                    <label for="class" class="form-label">Class Applying For</label>
                                    <select class="form-select" id="class" required>
                                        <option value="">Select Class</option>
                                        <option value="nursery">Nursery</option>
                                        <option value="lkg">LKG</option>
                                        <option value="ukg">UKG</option>
                                        <option value="1">Class 1</option>
                                        <!-- Add more classes -->
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="parentName" class="form-label">Parent's Name</label>
                                    <input type="text" class="form-control" id="parentName" required>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Contact Number</label>
                                    <input type="tel" class="form-control" id="phone" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Submit Enquiry</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Required Documents -->
    <section class="required-documents py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Required Documents</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="document-list">
                        <h4>For New Admission</h4>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-file-alt me-2"></i> Completed Application Form</li>
                            <li><i class="fas fa-file-alt me-2"></i> Birth Certificate</li>
                            <li><i class="fas fa-file-alt me-2"></i> Previous School Transfer Certificate</li>
                            <li><i class="fas fa-file-alt me-2"></i> Report Card of Previous Class</li>
                            <li><i class="fas fa-file-alt me-2"></i> Passport Size Photographs</li>
                            <li><i class="fas fa-file-alt me-2"></i> Aadhar Card Copy</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="document-list">
                        <h4>Additional Documents (If Applicable)</h4>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-file-alt me-2"></i> Caste Certificate</li>
                            <li><i class="fas fa-file-alt me-2"></i> Migration Certificate</li>
                            <li><i class="fas fa-file-alt me-2"></i> Character Certificate</li>
                            <li><i class="fas fa-file-alt me-2"></i> Medical Certificate</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fee Structure -->
    <section class="fee-structure py-5">
        <div class="container">
            <h2 class="section-title">Fee Structure</h2>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-primary">
                        <tr>
                            <th>Class</th>
                            <th>Admission Fee</th>
                            <th>Annual Fee</th>
                            <th>Quarterly Fee</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Nursery - UKG</td>
                            <td>₹25,000</td>
                            <td>₹15,000</td>
                            <td>₹12,000</td>
                        </tr>
                        <tr>
                            <td>Class I - V</td>
                            <td>₹30,000</td>
                            <td>₹18,000</td>
                            <td>₹15,000</td>
                        </tr>
                        <tr>
                            <td>Class VI - VIII</td>
                            <td>₹35,000</td>
                            <td>₹20,000</td>
                            <td>₹18,000</td>
                        </tr>
                        <tr>
                            <td>Class IX - X</td>
                            <td>₹40,000</td>
                            <td>₹25,000</td>
                            <td>₹20,000</td>
                        </tr>
                        <tr>
                            <td>Class XI - XII</td>
                            <td>₹45,000</td>
                            <td>₹30,000</td>
                            <td>₹25,000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="fee-notes mt-4">
                <h4>Additional Information:</h4>
                <ul>
                    <li>Transport fee varies according to distance</li>
                    <li>Hostel facilities available at additional cost</li>
                    <li>Special fee structure for NDA/SAINIK preparation courses</li>
                    <li>Scholarships available for meritorious students</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Footer will be included via JS -->
 <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="../js/main.js"></script>
</body>
</html>
