<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">Transport Services</h1>
                <p class="lead mb-4">Safe, reliable, and comfortable transportation for our students with GPS-enabled buses and experienced drivers.</p>
                <div class="d-flex gap-3">
                    <a href="#routes" class="btn btn-light">View Routes</a>
                    <a href="#contact" class="btn btn-outline-light">Contact Transport Office</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="assets/images/bus-illustration.svg" alt="School Bus" class="img-fluid" style="max-height: 300px;">
            </div>
        </div>
    </div>
</section>

<!-- Key Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-shield-alt text-primary fa-3x"></i>
                        </div>
                        <h5 class="card-title">Safety First</h5>
                        <p class="card-text text-muted">GPS-enabled buses with speed governors, first-aid kits, and CCTV surveillance for student safety.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-clock text-primary fa-3x"></i>
                        </div>
                        <h5 class="card-title">Punctual Service</h5>
                        <p class="card-text text-muted">Timely pick-up and drop-off with real-time tracking for parents' peace of mind.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-user-tie text-primary fa-3x"></i>
                        </div>
                        <h5 class="card-title">Expert Staff</h5>
                        <p class="card-text text-muted">Experienced drivers and conductors trained in safety protocols and student management.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Route Search Section -->
<section id="routes" class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="section-title">Find Your Route</h2>
                <p class="text-muted">Enter your area or route number to find the bus schedule</p>
                <div class="search-box my-4">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg" id="routeSearch" 
                               placeholder="Enter your area or route number">
                        <button class="btn btn-primary btn-lg" type="button">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Route Cards -->
        <div class="row g-4">
            <?php
            // Sample route data - In production, this would come from a database
            $routes = [
                ['number' => '101', 'area' => 'Shastri Nagar', 'timing' => '7:00 AM', 'stops' => ['Stop 1', 'Stop 2', 'Stop 3']],
                ['number' => '102', 'area' => 'Civil Lines', 'timing' => '7:15 AM', 'stops' => ['Stop 1', 'Stop 2', 'Stop 3']],
                ['number' => '103', 'area' => 'Vaishali Nagar', 'timing' => '7:30 AM', 'stops' => ['Stop 1', 'Stop 2', 'Stop 3']],
                ['number' => '104', 'area' => 'Malviya Nagar', 'timing' => '7:45 AM', 'stops' => ['Stop 1', 'Stop 2', 'Stop 3']]
            ];

            foreach ($routes as $route): ?>
            <div class="col-md-6 col-lg-4 route-card">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Route <?php echo $route['number']; ?></h5>
                            <span class="badge bg-primary"><?php echo $route['area']; ?></span>
                        </div>
                        <p class="card-text">
                            <i class="fas fa-clock text-primary me-2"></i>
                            Pick-up Time: <?php echo $route['timing']; ?>
                        </p>
                        <div class="route-stops">
                            <h6 class="fw-bold mb-2">Stops:</h6>
                            <ul class="list-unstyled">
                                <?php foreach ($route['stops'] as $stop): ?>
                                <li class="mb-2">
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                    <?php echo $stop; ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <button class="btn btn-outline-primary w-100 mt-3" data-bs-toggle="modal" 
                                data-bs-target="#routeDetailModal<?php echo $route['number']; ?>">
                            View Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Route Detail Modal -->
            <div class="modal fade" id="routeDetailModal<?php echo $route['number']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Route <?php echo $route['number']; ?> - <?php echo $route['area']; ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Morning Schedule</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-clock text-primary me-2"></i>First Stop: 6:30 AM</li>
                                        <li class="mb-2"><i class="fas fa-school text-success me-2"></i>School Arrival: 7:45 AM</li>
                                    </ul>
                                    <h6 class="fw-bold mt-4">Evening Schedule</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-clock text-primary me-2"></i>School Departure: 2:30 PM</li>
                                        <li class="mb-2"><i class="fas fa-home text-success me-2"></i>Last Stop: 3:45 PM</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold">Route Map</h6>
                                    <div class="route-map rounded" style="height: 200px; background: #f8f9fa;">
                                        <!-- Embed Google Map here -->
                                        <div class="text-center pt-5">
                                            <i class="fas fa-map fa-3x text-muted"></i>
                                            <p class="mt-2">Route map will be displayed here</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <h6 class="fw-bold">Bus Information</h6>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <p class="mb-2"><i class="fas fa-id-card text-primary me-2"></i>Driver: John Doe</p>
                                        <p class="mb-2"><i class="fas fa-phone text-primary me-2"></i>Contact: +1234567890</p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="mb-2"><i class="fas fa-bus text-primary me-2"></i>Bus Number: BUS-<?php echo $route['number']; ?></p>
                                        <p class="mb-2"><i class="fas fa-user-friends text-primary me-2"></i>Capacity: 40 students</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <a href="#contact" class="btn btn-primary">Contact Transport Office</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Transport Fees Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">Transport Fees</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Distance (km)</th>
                                        <th>Monthly Fee</th>
                                        <th>Quarterly Fee</th>
                                        <th>Annual Fee</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>0-5 km</td>
                                        <td>₹1,200</td>
                                        <td>₹3,400</td>
                                        <td>₹12,000</td>
                                    </tr>
                                    <tr>
                                        <td>5-10 km</td>
                                        <td>₹1,500</td>
                                        <td>₹4,250</td>
                                        <td>₹15,000</td>
                                    </tr>
                                    <tr>
                                        <td>10-15 km</td>
                                        <td>₹1,800</td>
                                        <td>₹5,100</td>
                                        <td>₹18,000</td>
                                    </tr>
                                    <tr>
                                        <td>15+ km</td>
                                        <td>₹2,000</td>
                                        <td>₹5,700</td>
                                        <td>₹20,000</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-muted small mt-3">
                            <p class="mb-1">* Fees are subject to change based on fuel prices and route optimization</p>
                            <p class="mb-1">* Sibling discount available: 10% for second child</p>
                            <p class="mb-0">* Annual payment includes 5% discount</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">Contact Transport Department</h3>
                        <form id="transportContactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="route" class="form-label">Preferred Route</label>
                                    <select class="form-select" id="route">
                                        <option value="">Select Route</option>
                                        <option value="101">Route 101 - Shastri Nagar</option>
                                        <option value="102">Route 102 - Civil Lines</option>
                                        <option value="103">Route 103 - Vaishali Nagar</option>
                                        <option value="104">Route 104 - Malviya Nagar</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" rows="4" required></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Emergency Contact Section -->
<section class="py-4 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-2">Transport Emergency Contact</h4>
                <p class="mb-0">
                    <i class="fas fa-phone-alt me-2"></i> +91 98765-43210 (24x7 Helpline)
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="#" class="btn btn-light">
                    <i class="fas fa-download me-2"></i>Download Bus Track App
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    background: linear-gradient(135deg, #1A237E 0%, #283593 100%);
}

.route-card {
    transition: transform 0.3s ease;
}

.route-card:hover {
    transform: translateY(-5px);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: rgba(26, 35, 126, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.search-box {
    max-width: 600px;
    margin: 0 auto;
}

.route-stops li {
    position: relative;
    padding-left: 25px;
}

.route-stops li i {
    position: absolute;
    left: 0;
    top: 4px;
}

@media (max-width: 768px) {
    .hero-section {
        text-align: center;
    }
    
    .hero-section img {
        margin-top: 2rem;
        max-height: 200px !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Route Search Functionality
    const routeSearch = document.getElementById('routeSearch');
    const routeCards = document.querySelectorAll('.route-card');

    routeSearch.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        
        routeCards.forEach(card => {
            const routeText = card.textContent.toLowerCase();
            if (routeText.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Contact Form Handler
    const transportContactForm = document.getElementById('transportContactForm');
    if (transportContactForm) {
        transportContactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            // Add your form submission logic here
            alert('Thank you for your message. We will contact you shortly!');
            this.reset();
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
