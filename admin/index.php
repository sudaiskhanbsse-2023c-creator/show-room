<?php
/**
 * Vehicle Showroom - Admin Dashboard
 * Manage vehicles, upload images, mark as sold
 * 
 * @author Vehicle Showroom Team
 * @version 1.0
 */

session_start();
require_once __DIR__ . '/../includes/config.php';

// Simple authentication (change password in config.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['login_time'] = time();
    } else {
        $loginError = 'Invalid password. Please try again.';
    }
}

// Check if logged in
$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit();
}

// If not logged in, show login form
if (!$isLoggedIn):
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1.5rem;
            padding: 3rem;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        .login-card h2 {
            color: #fff;
            margin-bottom: 2rem;
            text-align: center;
            background: linear-gradient(135deg, #fff 0%, #ffc107 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 0.85rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #ffc107;
            color: #fff;
            box-shadow: 0 0 15px rgba(255, 193, 7, 0.2);
        }
        
        .alert {
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <h2><i class="fas fa-lock"></i> Admin Login</h2>
            
            <?php if (isset($loginError)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $loginError; ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label text-light">Admin Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter password" required autofocus>
                </div>
                
                <button type="submit" name="login" class="btn btn-primary w-100" style="padding: 0.75rem;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <hr style="border-color: rgba(255, 255, 255, 0.1); margin: 2rem 0;">
            
            <p class="text-center text-muted small">
                <i class="fas fa-info-circle"></i> Default password: admin123<br>
                <small>Change this in config.php immediately!</small>
            </p>
            
            <div class="text-center mt-3">
                <a href="../" class="text-decoration-none text-warning">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
    exit();
endif;

// Fetch all vehicles
$query = "SELECT * FROM vehicles ORDER BY created_at DESC";
$result = $conn->query($query);
$vehicles = $result->fetch_all(MYSQLI_ASSOC);
$vehicleCount = count($vehicles);
$canAddMore = $vehicleCount < MAX_VEHICLES;

// Fetch stats
$totalVehicles = count($vehicles);
$availableCount = count(array_filter($vehicles, function($v) { return $v['status'] === 'available'; }));
$soldCount = count(array_filter($vehicles, function($v) { return $v['status'] === 'sold'; }));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo APP_NAME; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    
    <style>
        .sidebar {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .sidebar-item {
            padding: 0.75rem 1.5rem;
            color: #e0e0e0;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            margin-bottom: 0.5rem;
        }
        
        .sidebar-item:hover,
        .sidebar-item.active {
            background: rgba(255, 193, 7, 0.1);
            border-left-color: #ffc107;
            color: #ffc107;
        }
        
        .content-area {
            padding: 2rem;
        }
        
        .stat-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
            box-shadow: 0 10px 30px rgba(255, 193, 7, 0.15);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--accent);
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: var(--text-light);
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .form-section {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-dark" style="background: rgba(255, 255, 255, 0.05); border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
        <div class="container-fluid">
            <a class="navbar-brand" href="../">
                <i class="fas fa-car-side"></i> <?php echo APP_NAME; ?> - Admin
            </a>
            <div>
                <span class="text-light me-3">
                    <i class="fas fa-user-shield"></i> Admin Panel
                </span>
                <a href="?logout" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="sidebar-item active" onclick="switchTab('dashboard')">
                    <i class="fas fa-chart-line"></i> Dashboard
                </div>
                <div class="sidebar-item" onclick="switchTab('add-vehicle')">
                    <i class="fas fa-plus-circle"></i> Add Vehicle
                </div>
                <div class="sidebar-item" onclick="switchTab('manage-vehicles')">
                    <i class="fas fa-list"></i> Manage Vehicles
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content-area">
                <!-- Alert Container -->
                <div id="alert-container"></div>

                <!-- Dashboard Tab -->
                <div id="dashboard" class="tab-content active">
                    <h2 class="mb-4"><i class="fas fa-chart-line"></i> Dashboard</h2>
                    
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $totalVehicles; ?></div>
                                <div class="stat-label">Total Vehicles</div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $availableCount; ?></div>
                                <div class="stat-label">Available</div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $soldCount; ?></div>
                                <div class="stat-label">Sold</div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Inventory Limit:</strong> You can have a maximum of <?php echo MAX_VEHICLES; ?> active vehicles. 
                        Currently showing <?php echo $vehicleCount; ?> vehicle<?php echo $vehicleCount !== 1 ? 's' : ''; ?>.
                    </div>

                    <h3 class="mt-5 mb-3">Recent Vehicles</h3>
                    <div class="vehicles-grid">
                        <?php foreach (array_slice($vehicles, 0, 6) as $vehicle): ?>
                            <div class="vehicle-admin-card">
                                <img src="<?php echo htmlspecialchars($vehicle['image']); ?>" alt="<?php echo htmlspecialchars($vehicle['name']); ?>" class="vehicle-admin-image" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                                <div class="vehicle-admin-info">
                                    <h4><?php echo htmlspecialchars($vehicle['name']); ?></h4>
                                    <p><strong><?php echo htmlspecialchars($vehicle['brand']); ?></strong> | <?php echo $vehicle['model_year']; ?></p>
                                    <p><?php echo formatCurrency($vehicle['demand_price']); ?></p>
                                    <p>
                                        <span class="badge" style="background: <?php echo $vehicle['status'] === 'available' ? 'linear-gradient(135deg, #00d4ff 0%, #0099ff 100%)' : 'linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%)'; ?>">
                                            <?php echo strtoupper($vehicle['status']); ?>
                                        </span>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Add Vehicle Tab -->
                <div id="add-vehicle" class="tab-content">
                    <h2 class="mb-4"><i class="fas fa-plus-circle"></i> Add New Vehicle</h2>
                    
                    <?php if (!$canAddMore): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Inventory Full!</strong> You have reached the maximum limit of <?php echo MAX_VEHICLES; ?> vehicles. 
                            Please delete or mark a vehicle as sold before adding a new one.
                        </div>
                    <?php endif; ?>

                    <div class="form-section">
                        <form id="add-vehicle-form" enctype="multipart/form-data" method="POST" action="../api/admin-vehicle.php">
                            <input type="hidden" name="action" value="add">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Vehicle Name *</label>
                                    <input type="text" class="form-control" name="name" placeholder="e.g., Honda City 2023" required <?php echo !$canAddMore ? 'disabled' : ''; ?>>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Brand/Make *</label>
                                    <input type="text" class="form-control" name="brand" placeholder="e.g., Honda" required <?php echo !$canAddMore ? 'disabled' : ''; ?>>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Model Year *</label>
                                    <input type="number" class="form-control" name="model_year" min="1990" max="<?php echo date('Y') + 1; ?>" required <?php echo !$canAddMore ? 'disabled' : ''; ?>>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mileage (KM) *</label>
                                    <input type="number" class="form-control" name="mileage" min="0" required <?php echo !$canAddMore ? 'disabled' : ''; ?>>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fuel Type *</label>
                                    <select class="form-control" name="fuel_type" required <?php echo !$canAddMore ? 'disabled' : ''; ?>>
                                        <option value="">Select Fuel Type</option>
                                        <option value="Petrol">Petrol</option>
                                        <option value="Diesel">Diesel</option>
                                        <option value="Hybrid">Hybrid</option>
                                        <option value="Electric">Electric</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Transmission *</label>
                                    <select class="form-control" name="transmission" required <?php echo !$canAddMore ? 'disabled' : ''; ?>>
                                        <option value="">Select Transmission</option>
                                        <option value="Manual">Manual</option>
                                        <option value="Automatic">Automatic</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Demand Price (PKR) *</label>
                                    <input type="number" class="form-control" name="demand_price" min="0" step="100" required <?php echo !$canAddMore ? 'disabled' : ''; ?>>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Vehicle Image *</label>
                                    <input type="file" class="form-control" name="image" accept="image/*" required onchange="previewImage(event)" <?php echo !$canAddMore ? 'disabled' : ''; ?>>
                                    <small class="text-muted">Max 5MB (JPG, PNG, GIF)</small>
                                </div>
                            </div>

                            <!-- Image Preview -->
                            <div class="mb-3">
                                <img id="image-preview" style="max-width: 300px; border-radius: 0.5rem; display: none; border: 1px solid rgba(255, 255, 255, 0.2);">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="4" placeholder="Enter vehicle description..." <?php echo !$canAddMore ? 'disabled' : ''; ?>></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary" <?php echo !$canAddMore ? 'disabled' : ''; ?>>
                                <i class="fas fa-plus"></i> Add Vehicle
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Manage Vehicles Tab -->
                <div id="manage-vehicles" class="tab-content">
                    <h2 class="mb-4"><i class="fas fa-list"></i> Manage Vehicles</h2>

                    <?php if (empty($vehicles)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No vehicles found. Add your first vehicle!
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover" style="background: rgba(255, 255, 255, 0.02);">
                                <thead style="border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                                    <tr>
                                        <th>Image</th>
                                        <th>Vehicle</th>
                                        <th>Year</th>
                                        <th>Demand Price</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vehicles as $vehicle): ?>
                                    <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                                        <td>
                                            <img src="<?php echo htmlspecialchars($vehicle['image']); ?>" alt="<?php echo htmlspecialchars($vehicle['name']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 0.5rem;">
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($vehicle['name']); ?></strong><br>
                                            <small style="color: #ffc107;"><?php echo htmlspecialchars($vehicle['brand']); ?></small>
                                        </td>
                                        <td><?php echo $vehicle['model_year']; ?></td>
                                        <td><?php echo formatCurrency($vehicle['demand_price']); ?></td>
                                        <td>
                                            <span class="badge" style="background: <?php echo $vehicle['status'] === 'available' ? 'linear-gradient(135deg, #00d4ff 0%, #0099ff 100%)' : 'linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%)'; ?>;">
                                                <?php echo strtoupper($vehicle['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 0.5rem;">
                                                <button type="button" class="btn btn-sm btn-edit" onclick="editVehicle(<?php echo $vehicle['id']; ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <?php if ($vehicle['status'] === 'available'): ?>
                                                <button type="button" class="btn btn-sm btn-mark-sold" onclick="markAsSold(<?php echo $vehicle['id']; ?>)">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-sm btn-delete" onclick="deleteVehicle(<?php echo $vehicle['id']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/script.js"></script>

    <script>
        /**
         * Switch between admin tabs
         */
        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Deactivate all sidebar items
            document.querySelectorAll('.sidebar-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            
            // Activate clicked sidebar item
            event.target.closest('.sidebar-item').classList.add('active');
        }

        /**
         * Handle add vehicle form submission
         */
        document.getElementById('add-vehicle-form')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('../api/admin-vehicle.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showAlert('✓ Vehicle added successfully!', 'success');
                    document.getElementById('add-vehicle-form').reset();
                    document.getElementById('image-preview').style.display = 'none';
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(data.message || 'Error adding vehicle.', 'danger');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Error adding vehicle.', 'danger');
            }
        });

        /**
         * Edit vehicle (placeholder - can be extended)
         */
        function editVehicle(vehicleId) {
            alert('Edit functionality coming soon! Vehicle ID: ' + vehicleId);
        }
    </script>
</body>
</html>
