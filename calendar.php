<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section bg-primary-soft py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-primary mb-3">Academic Calendar</h1>
                <p class="lead text-dark mb-4">Plan your academic year with important dates, events, and activities.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-primary" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Print Calendar
                    </a>
                    <a href="#" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#subscribeModal">
                        <i class="fas fa-bell me-2"></i>Get Notifications
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="assets/images/calendar-illustration.svg" alt="Calendar" class="img-fluid">
            </div>
        </div>
    </div>
</section>
 
<!-- Calendar Navigation -->
<section class="py-5">
    <div class="container">
        <div class="calendar-navigation mb-5">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex align-items-center mb-3 mb-md-0">
                        <select class="form-select me-3" id="academicYear">
                            <option value="2025-26">2025-26</option>
                            <option value="2024-25">2024-25</option>
                        </select>
                        <select class="form-select" id="institution">
                            <option value="all">All Institutions</option>
                            <option value="school">School</option>
                            <option value="college">College</option>
                            <option value="pharmacy">Pharmacy</option>
                            <option value="foundation">Foundation</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-md-end">
                        <div class="btn-group">
                            <button class="btn btn-outline-primary active" data-view="calendar">
                                <i class="fas fa-calendar-alt me-2"></i>Calendar View
                            </button>
                            <button class="btn btn-outline-primary" data-view="list">
                                <i class="fas fa-list me-2"></i>List View
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar Grid -->
        <div class="calendar-grid mb-5">
            <?php
            $months = [
                'July', 'August', 'September', 'October', 'November', 'December',
                'January', 'February', 'March', 'April', 'May', 'June'
            ];
            
            foreach ($months as $index => $month): ?>
                <div class="calendar-month">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0">
                                <?php echo $month; ?> 
                                <?php echo ($index < 6) ? '2025' : '2026'; ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled event-list mb-0">
                                <?php
                                // Events data with institution-specific events
                                $events = [
                                    'July' => [
                                        ['date' => '01', 'event' => 'Academic Year Begins', 'type' => 'primary', 'institution' => 'all'],
                                        ['date' => '15', 'event' => 'Independence Day Celebrations', 'type' => 'success', 'institution' => 'all'],
                                        ['date' => '05', 'event' => 'School Orientation', 'type' => 'info', 'institution' => 'school'],
                                        ['date' => '10', 'event' => 'College Freshers Day', 'type' => 'warning', 'institution' => 'college'],
                                        ['date' => '12', 'event' => 'Pharmacy Lab Inauguration', 'type' => 'danger', 'institution' => 'pharmacy']
                                    ],
                                    'August' => [
                                        ['date' => '05', 'event' => 'First Unit Test', 'type' => 'warning', 'institution' => 'school'],
                                        ['date' => '15', 'event' => 'Independence Day', 'type' => 'danger', 'institution' => 'all'],
                                        ['date' => '20', 'event' => 'College Sports Day', 'type' => 'success', 'institution' => 'college'],
                                        ['date' => '25', 'event' => 'Pharmacy Guest Lecture', 'type' => 'info', 'institution' => 'pharmacy']
                                    ],
                                    'September' => [
                                        ['date' => '05', 'event' => 'Teachers Day Celebration', 'type' => 'primary', 'institution' => 'all'],
                                        ['date' => '15', 'event' => 'Mid-Term Exams Begin', 'type' => 'danger', 'institution' => 'school'],
                                        ['date' => '20', 'event' => 'College Cultural Fest', 'type' => 'success', 'institution' => 'college']
                                    ],
                                    'October' => [
                                        ['date' => '02', 'event' => 'Gandhi Jayanti', 'type' => 'primary', 'institution' => 'all'],
                                        ['date' => '15', 'event' => 'Science Exhibition', 'type' => 'info', 'institution' => 'school'],
                                        ['date' => '20', 'event' => 'Industry Visit', 'type' => 'warning', 'institution' => 'pharmacy']
                                    ],
                                    'November' => [
                                        ['date' => '01', 'event' => 'Diwali Break Begins', 'type' => 'success', 'institution' => 'all'],
                                        ['date' => '15', 'event' => 'Annual Sports Meet', 'type' => 'primary', 'institution' => 'school'],
                                        ['date' => '20', 'event' => 'Research Symposium', 'type' => 'info', 'institution' => 'pharmacy']
                                    ],
                                    'December' => [
                                        ['date' => '01', 'event' => 'Winter Exams Begin', 'type' => 'danger', 'institution' => 'all'],
                                        ['date' => '20', 'event' => 'Christmas Celebration', 'type' => 'success', 'institution' => 'all'],
                                        ['date' => '25', 'event' => 'Winter Break Begins', 'type' => 'primary', 'institution' => 'all']
                                    ],
                                    'January' => [
                                        ['date' => '05', 'event' => 'Classes Resume', 'type' => 'primary', 'institution' => 'all'],
                                        ['date' => '26', 'event' => 'Republic Day', 'type' => 'danger', 'institution' => 'all'],
                                        ['date' => '15', 'event' => 'College Annual Day', 'type' => 'success', 'institution' => 'college']
                                    ],
                                    'February' => [
                                        ['date' => '01', 'event' => 'Science Fair', 'type' => 'info', 'institution' => 'school'],
                                        ['date' => '15', 'event' => 'Technical Symposium', 'type' => 'warning', 'institution' => 'college'],
                                        ['date' => '20', 'event' => 'Health Camp', 'type' => 'success', 'institution' => 'pharmacy']
                                    ],
                                    'March' => [
                                        ['date' => '01', 'event' => 'Final Exams Begin', 'type' => 'danger', 'institution' => 'all'],
                                        ['date' => '15', 'event' => 'Annual Project Display', 'type' => 'primary', 'institution' => 'college'],
                                        ['date' => '20', 'event' => 'Pharmacy Workshop', 'type' => 'info', 'institution' => 'pharmacy']
                                    ],
                                    'April' => [
                                        ['date' => '01', 'event' => 'New Session Registration', 'type' => 'primary', 'institution' => 'all'],
                                        ['date' => '15', 'event' => 'Career Counseling', 'type' => 'info', 'institution' => 'school'],
                                        ['date' => '20', 'event' => 'Placement Drive', 'type' => 'success', 'institution' => 'college']
                                    ],
                                    'May' => [
                                        ['date' => '01', 'event' => 'Labor Day', 'type' => 'primary', 'institution' => 'all'],
                                        ['date' => '15', 'event' => 'Summer Break Begins', 'type' => 'success', 'institution' => 'all'],
                                        ['date' => '10', 'event' => 'Results Declaration', 'type' => 'danger', 'institution' => 'all']
                                    ],
                                    'June' => [
                                        ['date' => '01', 'event' => 'New Admissions Begin', 'type' => 'primary', 'institution' => 'all'],
                                        ['date' => '15', 'event' => 'Faculty Development Program', 'type' => 'info', 'institution' => 'all'],
                                        ['date' => '30', 'event' => 'Academic Year Ends', 'type' => 'danger', 'institution' => 'all']
                                    ]
                                ];
                                
                                if (isset($events[$month])):
                                    foreach ($events[$month] as $event): ?>
                                        <li class="event-item mb-2" data-institution="<?php echo $event['institution']; ?>">
                                            <span class="badge bg-<?php echo $event['type']; ?> me-2">
                                                <?php echo $event['date']; ?>
                                            </span>
                                            <?php echo $event['event']; ?>
                                            <?php if($event['institution'] !== 'all'): ?>
                                                <span class="badge bg-light text-dark ms-2">
                                                    <?php echo ucfirst($event['institution']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach;
                                endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Important Dates Section -->
        <div class="important-dates">
            <h3 class="section-title mb-4">Key Dates & Deadlines</h3>
            <div class="row">
                <?php
                $keyDates = [
                    [
                        'title' => 'Admission Deadlines',
                        'icon' => 'fa-user-plus',
                        'dates' => [
                            'School Admissions: July 1 - August 15, 2025',
                            'College Admissions: June 15 - July 30, 2025',
                            'Pharmacy: August 1 - September 15, 2025'
                        ]
                    ],
                    [
                        'title' => 'Examination Schedule',
                        'icon' => 'fa-edit',
                        'dates' => [
                            'First Term: September 15-30, 2025',
                            'Mid Term: December 1-15, 2025',
                            'Final Term: March 1-15, 2026'
                        ]
                    ],
                    [
                        'title' => 'Holidays & Breaks',
                        'icon' => 'fa-umbrella-beach',
                        'dates' => [
                            'Diwali Break: November 1-7, 2025',
                            'Winter Break: December 25 - January 5, 2026',
                            'Summer Break: May 15 - June 30, 2026'
                        ]
                    ]
                ];
                
                foreach ($keyDates as $category): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas <?php echo $category['icon']; ?> fa-2x text-primary me-3"></i>
                                    <h5 class="card-title mb-0"><?php echo $category['title']; ?></h5>
                                </div>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($category['dates'] as $date): ?>
                                        <li class="mb-2">
                                            <i class="fas fa-calendar-check text-success me-2"></i>
                                            <?php echo $date; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Subscribe Modal -->
<div class="modal fade" id="subscribeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Get Calendar Updates</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="calendarSubscribeForm">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select Institution</label>
                        <select class="form-select" required>
                            <option value="all">All Institutions</option>
                            <option value="school">School</option>
                            <option value="college">College</option>
                            <option value="pharmacy">Pharmacy</option>
                            <option value="foundation">Foundation</option>
                        </select>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="notifyExams">
                        <label class="form-check-label" for="notifyExams">
                            Notify me about examination schedules
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.calendar-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
}

.calendar-month {
    transition: transform 0.3s ease;
}

.calendar-month:hover {
    transform: translateY(-5px);
}

.event-item {
    font-size: 0.9rem;
    padding: 0.5rem;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

.event-item:hover {
    background-color: rgba(0,0,0,0.05);
}

.bg-primary-soft {
    background-color: rgba(13, 110, 253, 0.1);
}

@media (max-width: 768px) {
    .calendar-grid {
        grid-template-columns: 1fr;
    }
}

.empty-month {
    opacity: 0.6;
}

.event-item .badge.bg-light {
    font-size: 0.75rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle view switching
    document.querySelectorAll('[data-view]').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('[data-view]').forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const view = this.dataset.view;
            document.querySelector('.calendar-grid').style.display = 
                view === 'calendar' ? 'grid' : 'block';
        });
    });

    // Handle calendar subscription
    document.getElementById('calendarSubscribeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        // Add your subscription logic here
        alert('Thank you for subscribing! You will receive calendar updates via email.');
        document.getElementById('subscribeModal').querySelector('.btn-close').click();
    });

    // Filter events based on institution
    document.getElementById('institution').addEventListener('change', function() {
        const selectedInstitution = this.value;
        const eventItems = document.querySelectorAll('.event-item');
        
        eventItems.forEach(item => {
            // Get the institution data from the data attribute
            const eventInstitution = item.getAttribute('data-institution');
            
            if (selectedInstitution === 'all' || selectedInstitution === eventInstitution) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });

        // Update month cards visibility
        document.querySelectorAll('.calendar-month').forEach(month => {
            const visibleEvents = month.querySelectorAll('.event-item[style="display: block"]').length;
            if (visibleEvents === 0) {
                month.classList.add('empty-month');
            } else {
                month.classList.remove('empty-month');
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>