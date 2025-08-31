<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db_utils.php';

// Process form submissions before any output
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_marquee') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $marquee_institution = sanitize($_POST['institution']);
    $is_visible = isset($_POST['is_visible']) ? 1 : 0;
    
    // Add marquee to database
    $data = [
        'title' => $title,
        'description' => $description,
        'institution' => $marquee_institution,
        'is_visible' => $is_visible
    ];
    
    $result = addContent('marquee_updates', $data);
    
    if ($result === true) {
        redirect('index.php?page=marquee&institution=' . $institution, 'Marquee update added successfully', 'success');
    } else {
        redirect('index.php?page=marquee&institution=' . $institution, $result, 'danger');
    }
}

// Handle delete marquee
if (isset($_GET['action']) && $_GET['action'] === 'delete_marquee' && isset($_GET['id'])) {
    $marquee_id = (int) $_GET['id'];
    $result = deleteContent('marquee_updates', $marquee_id);
    
    if ($result === true) {
        redirect('index.php?page=marquee&institution=' . $institution, 'Marquee update deleted successfully', 'success');
    } else {
        redirect('index.php?page=marquee&institution=' . $institution, $result, 'danger');
    }
}

// Handle toggle visibility
if (isset($_GET['action']) && $_GET['action'] === 'toggle_marquee' && isset($_GET['id']) && isset($_GET['visibility'])) {
    $marquee_id = (int) $_GET['id'];
    $visibility = (int) $_GET['visibility'];
    $result = toggleVisibility('marquee_updates', $marquee_id, $visibility);
    
    if ($result === true) {
        redirect('index.php?page=marquee&institution=' . $institution, 'Marquee update visibility updated', 'success');
    } else {
        redirect('index.php?page=marquee&institution=' . $institution, $result, 'danger');
    }
}

// Get all marquee updates based on institution filter
$marquee_updates = getAllContent('marquee_updates', $institution);
?>

<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-bullhorn"></i> 
            Manage Marquee Updates <?php echo $institution !== 'all' ? '- ' . ucfirst($institution) : ''; ?>
        </h1>
    </div>
    
    <!-- Add Marquee Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-plus-circle"></i> Add New Marquee Update
            </h6>
            <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#addMarqueeCollapse" aria-expanded="false" aria-controls="addMarqueeCollapse">
                <i class="fas fa-plus"></i> Toggle Form
            </button>
        </div>
        <div class="collapse" id="addMarqueeCollapse">
            <div class="card-body">
                <form action="index.php?page=marquee&institution=<?php echo $institution; ?>" method="post">
                    <input type="hidden" name="action" value="add_marquee">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="institution" class="form-label">Institution</label>
                            <select class="form-select" id="institution" name="institution" required>
                                <?php foreach ($institutions as $key => $value): ?>
                                    <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        <small class="form-text text-muted">Keep it short and concise for better display in marquee.</small>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" checked>
                            <label class="form-check-label" for="is_visible">Visible</label>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Marquee Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Marquee List Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list"></i> All Marquee Updates
                <?php if (count($marquee_updates) > 0): ?>
                    <span class="badge bg-primary ms-2"><?php echo count($marquee_updates); ?></span>
                <?php endif; ?>
            </h6>
        </div>
        <div class="card-body">
            <?php if (count($marquee_updates) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Institution</th>
                                <th>Visibility</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($marquee_updates as $marquee): ?>
                                <tr>
                                    <td><?php echo $marquee['id']; ?></td>
                                    <td>
                                        <?php echo $marquee['title']; ?>
                                    </td>
                                    <td>
                                        <?php echo substr($marquee['description'], 0, 50) . (strlen($marquee['description']) > 50 ? '...' : ''); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo ucfirst($marquee['institution']); ?></span>
                                    </td>
                                    <td>
                                        <?php if ($marquee['is_visible']): ?>
                                            <a href="index.php?page=marquee&action=toggle_marquee&id=<?php echo $marquee['id']; ?>&visibility=0&institution=<?php echo $institution; ?>" class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="Click to hide">
                                                <i class="fas fa-eye"></i> Visible
                                            </a>
                                        <?php else: ?>
                                            <a href="index.php?page=marquee&action=toggle_marquee&id=<?php echo $marquee['id']; ?>&visibility=1&institution=<?php echo $institution; ?>" class="btn btn-sm btn-secondary" data-bs-toggle="tooltip" title="Click to show">
                                                <i class="fas fa-eye-slash"></i> Hidden
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($marquee['created_at'])); ?>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info btn-action" data-bs-toggle="modal" data-bs-target="#viewMarqueeModal<?php echo $marquee['id']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="index.php?page=marquee&action=delete_marquee&id=<?php echo $marquee['id']; ?>&institution=<?php echo $institution; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirmDelete(this.href);">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                
                                <!-- View Marquee Modal -->
                                <div class="modal fade" id="viewMarqueeModal<?php echo $marquee['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-bullhorn"></i> <?php echo $marquee['title']; ?>
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <strong>Description:</strong>
                                                    <p><?php echo nl2br($marquee['description']); ?></p>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <strong>Institution:</strong>
                                                        <p><span class="badge bg-info"><?php echo ucfirst($marquee['institution']); ?></span></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Created:</strong>
                                                        <p><?php echo date('F d, Y H:i:s', strtotime($marquee['created_at'])); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No marquee updates found. Add a new update to get started!
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php ob_end_flush(); // End output buffering and send output ?>