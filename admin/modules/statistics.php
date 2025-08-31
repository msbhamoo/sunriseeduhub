<?php
require_once __DIR__ . '/../includes/visitor_tracker.php';
$stats = getVisitorStats();

// If no stats are available yet, initialize with zeros
if (empty($stats)) {
    $stats = [
        'today' => ['visits' => 0, 'unique_visitors' => 0],
        'month' => ['visits' => 0, 'unique_visitors' => 0],
        'popular_pages' => [],
        'devices' => []
    ];
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Visitor Statistics</h1>
    
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <h4 class="mb-0"><?php echo number_format($stats['today']['visits'] ?? 0); ?></h4>
                    <div>Today's Visits</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <h4 class="mb-0"><?php echo number_format($stats['month']['visits'] ?? 0); ?></h4>
                    <div>This Month's Visits</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <h4 class="mb-0"><?php echo number_format($stats['month']['unique_visitors'] ?? 0); ?></h4>
                    <div>Unique Visitors This Month</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">
                    <h4 class="mb-0"><?php echo number_format(getTotalVisitors()); ?></h4>
                    <div>Total Visits</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Pages Table -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Most Visited Pages
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Page URL</th>
                        <th>Visits</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stats['popular_pages'] as $page): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($page['page_url']); ?></td>
                        <td><?php echo number_format($page['visits']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Device Distribution -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-mobile-alt me-1"></i>
            Device Distribution
        </div>
        <div class="card-body">
            <canvas id="deviceChart"></canvas>
        </div>
    </div>
</div>

<script>
// Create device distribution chart
var ctx = document.getElementById('deviceChart').getContext('2d');
var deviceData = <?php echo json_encode($stats['devices']); ?>;

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: deviceData.map(item => item.device_type),
        datasets: [{
            data: deviceData.map(item => item.count),
            backgroundColor: [
                'rgba(255, 99, 132, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(255, 206, 86, 0.8)'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
