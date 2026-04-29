<?php
/**
 * Vehicle Showroom - Home Page
 * Main landing page displaying available and sold vehicles
 * 
 * @author Vehicle Showroom Team
 * @version 1.0
 */

require_once __DIR__ . '/includes/config.php';

// Fetch all vehicles ordered by newest first
$query = "SELECT * FROM vehicles ORDER BY created_at DESC";
$result = $conn->query($query);

if (!$result) {
    die("Query Error: " . $conn->error);
}

$vehicles = [];
while ($row = $result->fetch_assoc()) {
    $vehicles[] = $row;
}

// Fetch stats
$totalVehicles = count($vehicles);
$availableCount = count(array_filter($vehicles, function($v) { return $v['status'] === 'available'; }));
$soldCount = count(array_filter($vehicles, function($v) { return $v['status'] === 'sold'; }));

// Convert PHP array to JSON for JavaScript
$vehiclesJSON = json_encode($vehicles);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Premium vehicle showroom displaying luxury and quality cars">
    <meta name="keywords" content="vehicles, cars, showroom, automotive">
    <title><?php echo APP_NAME; ?> - Premium Vehicle Showroom</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/style.css">
    
    <style>
        /* Hero image gradient overlay */
        .hero {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.8) 0%, rgba(255, 193, 7, 0.15) 100%),
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><defs><pattern id="pattern" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M0 50 Q25 40 50 50 T100 50" stroke="%23ffffff" stroke-width="0.5" fill="none" opacity="0.05"/></pattern></defs><rect width="1200" height="600" fill="%230f0f0f"/><rect width="1200" height="600" fill="url(%23pattern)"/></svg>');
            background-size: cover, auto;
            background-position: center, center;
            background-attachment: fixed;
        }
        
        /* Stats badges */
        .stats-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.5rem;
            background: rgba(255, 193, 7, 0.1);
            border: 1px solid rgba(255, 193, 7, 0.3);
            border-radius: 50px;
            color: #ffc107;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .stats-badge:hover {
            background: rgba(255, 193, 7, 0.2);
            border-color: rgba(255, 193, 7, 0.5);
            transform: translateY(-2px);
        }
        
        .stats-container {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#home">
                <i class="fas fa-car-side"></i> <?php echo APP_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#vehicles">Vehicles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Welcome to <?php echo APP_NAME; ?></h1>
            <p>Discover premium quality vehicles at competitive prices. Browse our carefully selected inventory.</p>
            <button class="btn btn-primary" onclick="smoothScroll('vehicles')">
                <i class="fas fa-arrow-down"></i> View Vehicles
            </button>
            <a href="#contact" class="btn btn-secondary">
                <i class="fas fa-envelope"></i> Contact Us
            </a>
        </div>
    </section>

    <!-- Alert Container -->
    <div id="alert-container" class="position-fixed top-0 start-50 translate-middle-x mt-3" style="z-index: 2000; width: 90%; max-width: 500px;"></div>

    <!-- Main Content -->
    <div class="container-custom">
        <!-- Vehicles Section -->
        <section class="vehicles-section" id="vehicles">
            <div class="section-title">
                <h2>Available Vehicles</h2>
                <p>Handpicked selection of premium vehicles</p>
                
                <div class="stats-container">
                    <div class="stats-badge">
                        <i class="fas fa-car"></i>
                        <span><?php echo $totalVehicles; ?> Total</span>
                    </div>
                    <div class="stats-badge">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $availableCount; ?> Available</span>
                    </div>
                    <div class="stats-badge">
                        <i class="fas fa-handshake"></i>
                        <span><?php echo $soldCount; ?> Sold</span>
                    </div>
                </div>
            </div>

            <!-- Filters Section -->
            <div class="filters-section">
                <div class="filter-group">
                    <div class="filter-item">
                        <label class="filter-label">Search by Name/Brand</label>
                        <input type="text" id="search-input" class="filter-input" placeholder="e.g., Honda, Toyota...">
                    </div>
                    <div class="filter-item">
                        <label class="filter-label">Min Price (PKR)</label>
                        <input type="number" id="price-min" class="filter-input" placeholder="Minimum price">
                    </div>
                    <div class="filter-item">
                        <label class="filter-label">Max Price (PKR)</label>
                        <input type="number" id="price-max" class="filter-input" placeholder="Maximum price">
                    </div>
                    <div class="filter-item">
                        <label class="filter-label">Status</label>
                        <select id="status-filter" class="filter-select">
                            <option value="all">All Vehicles</option>
                            <option value="available">Available Only</option>
                            <option value="sold">Sold Only</option>
                        </select>
                    </div>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem; justify-content: center;">
                    <button class="btn btn-primary" id="filter-btn" style="width: 200px;">
                        <i class="fas fa-filter"></i> Apply Filters
                    </button>
                    <button class="btn btn-secondary" id="reset-btn" style="width: 200px;">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>

            <!-- Vehicles Grid -->
            <div class="row" id="vehicles-container">
                <div class="col-12 text-center py-5">
                    <div class="spinner"></div>
                    <p class="text-light mt-3">Loading vehicles...</p>
                </div>
            </div>

            <!-- Vehicles Data (JSON) -->
            <script id="vehicles-data" type="application/json">
                <?php echo $vehiclesJSON; ?>
            </script>
        </section>

        <!-- Recently Sold Section -->
        <?php 
        $recentlySold = array_filter($vehicles, function($v) { return $v['status'] === 'sold'; });
        $recentlySold = array_slice($recentlySold, 0, 4); // Get first 4 sold vehicles
        
        if (!empty($recentlySold)):
        ?>
        <section class="vehicles-section" style="margin-top: 4rem; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 3rem;">
            <div class="section-title">
                <h2>Recently Sold</h2>
                <p>Successfully delivered to our valued customers</p>
            </div>
            
            <div class="row">
                <?php foreach ($recentlySold as $vehicle): ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="vehicle-card sold">
                        <div style="position: relative;">
                            <img src="<?php echo htmlspecialchars($vehicle['image']); ?>" alt="<?php echo htmlspecialchars($vehicle['name']); ?>" class="vehicle-image" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22250%22%3E%3Crect fill=%22%232d2d2d%22 width=%22400%22 height=%22250%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 font-size=%2224%22 fill=%22%23777%22 text-anchor=%22middle%22 dy=%22.3em%22%3EImage Not Found%3C/text%3E%3C/svg%3E'">
                            <div class="status-badge badge-sold">SOLD</div>
                        </div>
                        
                        <div class="card-body">
                            <div class="vehicle-brand"><?php echo htmlspecialchars($vehicle['brand']); ?></div>
                            <h3 class="vehicle-name"><?php echo htmlspecialchars($vehicle['name']); ?></h3>
                            
                            <div class="vehicle-specs">
                                <div class="spec-item">
                                    <div class="spec-label">Year</div>
                                    <div class="spec-value"><?php echo $vehicle['model_year']; ?></div>
                                </div>
                                <div class="spec-item">
                                    <div class="spec-label">Mileage</div>
                                    <div class="spec-value"><?php echo number_format($vehicle['mileage']); ?> km</div>
                                </div>
                                <div class="spec-item">
                                    <div class="spec-label">Fuel</div>
                                    <div class="spec-value"><?php echo htmlspecialchars($vehicle['fuel_type']); ?></div>
                                </div>
                                <div class="spec-item">
                                    <div class="spec-label">Transmission</div>
                                    <div class="spec-value"><?php echo htmlspecialchars($vehicle['transmission']); ?></div>
                                </div>
                            </div>
                            
                            <div class="price-section">
                                <div class="price-label">Demand</div>
                                <div class="price-value"><?php echo formatCurrency($vehicle['demand_price']); ?></div>
                                <?php if ($vehicle['sold_price']): ?>
                                <div class="sold-price">💰 Sold For: <?php echo formatCurrency($vehicle['sold_price']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Contact Section -->
        <section class="contact-section" id="contact">
            <div class="section-title">
                <h2>Get in Touch</h2>
                <p>Have questions? Send us a message and we'll get back to you shortly</p>
            </div>

            <div class="contact-form">
                <form id="contact-form">
                    <div class="form-group">
                        <label class="form-label">Your Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container-custom">
            <div class="footer-content">
                <!-- About Section -->
                <div class="footer-section">
                    <h4>About Us</h4>
                    <p><?php echo APP_NAME; ?> is a trusted vehicle showroom dedicated to providing premium quality vehicles at competitive prices. With years of experience, we bring you the finest selection of cars.</p>
                    <div class="social-links">
                        <a href="https://facebook.com" target="_blank" class="social-icon" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" class="social-icon" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://whatsapp.com" target="_blank" class="social-icon" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://twitter.com" target="_blank" class="social-icon" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul style="list-style: none; padding: 0;">
                        <li><a href="#vehicles">Browse Vehicles</a></li>
                        <li><a href="#contact">Contact Us</a></li>
                        <li><a href="admin/">Admin Login</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <p>
                        <i class="fas fa-map-marker-alt"></i>
                        <strong>Address:</strong> Lahore, Punjab, Pakistan
                    </p>
                    <p>
                        <i class="fas fa-phone"></i>
                        <strong>Phone:</strong> <a href="tel:+923001234567">+92 300 123 4567</a>
                    </p>
                    <p>
                        <i class="fas fa-envelope"></i>
                        <strong>Email:</strong> <a href="mailto:info@showroom.com">info@showroom.com</a>
                    </p>
                    <p>
                        <i class="fas fa-clock"></i>
                        <strong>Hours:</strong> 9:00 AM - 6:00 PM (Mon-Sun)
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved. | Designed & Developed with <i class="fas fa-heart" style="color: #ff6b6b;"></i> by Our Team</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/script.js"></script>
</body>
</html>
