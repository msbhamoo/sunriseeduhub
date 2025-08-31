<?php
include 'includes/config.php';
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Form - Sunrise Edu Group</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admission-form.css">
</head>
<body>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="section-title mb-4">Start Your Journey with Sunrise Edu Group</h1>
                <p class="lead text-white opacity-75">Fill out the admission form below to begin your educational journey with us. Our team will review your application and contact you shortly.</p>
            </div>
        </div>
    </div>
</section>

<section class="main-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Admission Process Steps -->
                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="bg-white rounded-3 p-4 text-center h-100 shadow-sm">
                            <div class="fs-1 text-primary mb-3">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h5 class="fw-bold">1. Fill the Form</h5>
                            <p class="text-muted mb-0">Complete all required information in the admission form</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white rounded-3 p-4 text-center h-100 shadow-sm">
                            <div class="fs-1 text-primary mb-3">
                                <i class="fas fa-file-upload"></i>
                            </div>
                            <h5 class="fw-bold">2. Upload Documents</h5>
                            <p class="text-muted mb-0">Submit required documents and photos</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white rounded-3 p-4 text-center h-100 shadow-sm">
                            <div class="fs-1 text-primary mb-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h5 class="fw-bold">3. Confirmation</h5>
                            <p class="text-muted mb-0">Receive confirmation and further instructions</p>
                        </div>
                    </div>
                </div>

                <!-- Admission Form Card -->
                <div class="card shadow-lg">
                    <div class="card-body p-0">

                        <form id="admissionForm" action="process_admission.php" method="POST" enctype="multipart/form-data">
                            <!-- Institute Selection -->
                            <div class="form-section visible">
                                <div class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Step 1</div>
                                <h4>Institute & Course Selection</h4>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label required">Select Institute</label>
                                        <select class="form-select form-select-lg" id="institute" name="institute" required>
                                            <option value="">Choose Institute</option>
                                            <option value="school">Sunrise International Public School</option>
                                            <option value="college">Sunrise College for Higher Studies</option>
                                            <option value="pharmacy">Sunrise Pharmacy College</option>
                                            <option value="foundation">Sunrise Career Academy</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">Course/Class</label>
                                        <select class="form-select form-select-lg" id="course" name="course" required>
                                            <option value="">First select an institute</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Personal Information -->
                            <div class="form-section visible">
                                <div class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Step 2</div>
                                <h4>Personal Information</h4>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label required">First Name</label>
                                        <input type="text" class="form-control" name="firstname" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">Last Name</label>
                                        <input type="text" class="form-control" name="lastname" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">Date of Birth</label>
                                        <input type="date" class="form-control" name="dob" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">Gender</label>
                                        <select class="form-select" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div class="form-section visible">
                                <div class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Step 3</div>
                                <h4>Contact Information</h4>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label required">Email Address</label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">Mobile Number</label>
                                        <input type="tel" class="form-control" name="phone" pattern="[0-9]{10}" title="Please enter a valid 10-digit mobile number" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label required">Complete Address</label>
                                        <textarea class="form-control" name="address" rows="3" required></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">City</label>
                                        <input type="text" class="form-control" name="city" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">State</label>
                                        <input type="text" class="form-control" name="state" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Academic Information -->
                            <div class="form-section visible">
                                <div class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Step 4</div>
                                <h4>Academic Information</h4>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label required">Previous School/Institution</label>
                                        <input type="text" class="form-control" name="previous_institution" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">Last Examination Passed</label>
                                        <input type="text" class="form-control" name="last_exam" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">Percentage/CGPA</label>
                                        <input type="number" step="0.01" class="form-control" name="percentage" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">Year of Passing</label>
                                        <input type="number" class="form-control" name="passing_year" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Document Upload -->
                            <div class="form-section visible">
                                <div class="badge bg-primary-soft text-primary mb-3 px-3 py-2 rounded-pill">Step 5</div>
                                <h4>Required Documents</h4>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label required">Photo</label>
                                        <div class="custom-file-button d-block">
                                            <input type="file" class="form-control" name="photo" accept="image/*" required>
                                            <small class="text-muted mt-1 d-block">Upload your recent passport size photo (max 1MB)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">Last Marksheet</label>
                                        <div class="custom-file-button d-block">
                                            <input type="file" class="form-control" name="marksheet" accept=".pdf,.jpg,.jpeg,.png" required>
                                            <small class="text-muted mt-1 d-block">Upload scanned copy of your last marksheet (max 2MB)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="form-section visible">
                                <div class="p-4 bg-light rounded-3 text-center mb-4">
                                    <h5 class="mb-3">Ready to Submit?</h5>
                                    <p class="text-muted mb-0">Please review all the information before submitting the form. Make sure all required fields are filled correctly.</p>
                                </div>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <button type="submit" class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-paper-plane me-2"></i>
                                            Submit Application
                                        </button>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="assets/admission_form.pdf" class="btn btn-outline-primary btn-lg w-100 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-download me-2"></i>Download PDF Form
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
const courseOptions = {
    school: [
        "Nursery", "LKG", "UKG",
        "Class 1", "Class 2", "Class 3", "Class 4", "Class 5",
        "Class 6", "Class 7", "Class 8", "Class 9", "Class 10",
        "Class 11 Science", "Class 11 Commerce",
        "Class 12 Science", "Class 12 Commerce"
    ],
    college: [
        "B.A.", "B.Sc", "B.Com", "BCA", "BBA"
    ],
    pharmacy: [
        "D.Pharm", "B.Pharm"
    ],
    foundation: [
        "JEE Foundation", "NEET Foundation", "Pre-Medical", "Pre-Engineering"
    ]
};

// Handle institute selection change
document.getElementById('institute').addEventListener('change', function() {
    const institute = this.value;
    const courseSelect = document.getElementById('course');
    courseSelect.innerHTML = '<option value="">Select Course/Class</option>';
    
    if (institute && courseOptions[institute]) {
        courseOptions[institute].forEach(course => {
            const option = document.createElement('option');
            option.value = course;
            option.textContent = course;
            courseSelect.appendChild(option);
        });
        courseSelect.disabled = false;
    } else {
        courseSelect.disabled = true;
    }
});

// Navigation buttons
document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
    }
});

document.getElementById('nextBtn').addEventListener('click', () => {
    if (currentStep < totalSteps) {
        // Validate current step
        const currentSection = document.querySelector(`#step${currentStep}`);
        const requiredFields = currentSection.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value) {
                isValid = false;
                field.classList.add('is-invalid');
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (isValid) {
            currentStep++;
            showStep(currentStep);
        }
    }
});

document.getElementById('submitBtn').addEventListener('click', () => {
    // Here you can add form submission logic
    alert('Form submitted successfully!');
});

// Initialize form
showStep(1);
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
