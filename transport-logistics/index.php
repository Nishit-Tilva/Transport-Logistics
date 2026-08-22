<?php
$pageTitle = 'Home';
require_once 'includes/header.php';

// Get statistics for homepage
try {
    $totalBookings = getTotalBookings();
    $totalCustomers = getTotalUsers('customer');
    $totalDrivers = getTotalUsers('driver');
    $deliveredBookings = getTotalBookings('Delivered');
} catch (Exception $e) {
    $totalBookings = 0;
    $totalCustomers = 0;
    $totalDrivers = 0;
    $deliveredBookings = 0;
}
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title fade-in">Reliable Transport & Logistics Solutions</h1>
                <p class="hero-subtitle fade-in">
                    We provide efficient, secure, and timely transportation services for all your logistics needs. 
                    From goods transportation to warehousing, we've got you covered.
                </p>
                <div class="hero-buttons fade-in">
                    <?php if (!isLoggedIn()): ?>
                        <a href="register.php" class="btn btn-light btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Get Started
                        </a>
                        <a href="login.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    <?php else: ?>
                        <?php if (getUserRole() === 'customer'): ?>
                            <a href="create_booking.php" class="btn btn-light btn-lg">
                                <i class="fas fa-plus-circle me-2"></i>Create Booking
                            </a>
                            <a href="dashboard.php" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        <?php elseif (getUserRole() === 'driver'): ?>
                            <a href="driver/dashboard.php" class="btn btn-light btn-lg">
                                <i class="fas fa-tachometer-alt me-2"></i>Driver Dashboard
                            </a>
                        <?php elseif (getUserRole() === 'admin'): ?>
                            <a href="admin/dashboard.php" class="btn btn-light btn-lg">
                                <i class="fas fa-cog me-2"></i>Admin Panel
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="text-center">
                    <i class="fas fa-truck-moving" style="font-size: 15rem; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number"><?php echo number_format($totalBookings); ?>+</div>
                    <div class="stat-label">Total Bookings</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number"><?php echo number_format($totalCustomers); ?>+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number"><?php echo number_format($totalDrivers); ?>+</div>
                    <div class="stat-label">Professional Drivers</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number"><?php echo number_format($deliveredBookings); ?>+</div>
                    <div class="stat-label">Deliveries</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Us</h2>
            <p>We offer comprehensive logistics solutions tailored to your needs</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card slide-up">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h4 class="feature-title">Fast Delivery</h4>
                    <p class="feature-description">
                        Quick and efficient delivery services ensuring your goods reach their destination on time, every time.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card slide-up" style="animation-delay: 0.1s;">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4 class="feature-title">Secure Transport</h4>
                    <p class="feature-description">
                        Your goods are handled with utmost care and security throughout the transportation process.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card slide-up" style="animation-delay: 0.2s;">
                    <div class="feature-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4 class="feature-title">Real-time Tracking</h4>
                    <p class="feature-description">
                        Track your shipments in real-time and stay updated on the status of your deliveries.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card slide-up">
                    <div class="feature-icon">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <h4 class="feature-title">Warehousing</h4>
                    <p class="feature-description">
                        Safe and secure warehousing facilities for short-term and long-term storage needs.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card slide-up" style="animation-delay: 0.1s;">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4 class="feature-title">24/7 Support</h4>
                    <p class="feature-description">
                        Our dedicated support team is available round the clock to assist you with any queries.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card slide-up" style="animation-delay: 0.2s;">
                    <div class="feature-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h4 class="feature-title">Competitive Pricing</h4>
                    <p class="feature-description">
                        Affordable rates without compromising on the quality of our services.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview Section -->
<section class="services-section">
    <div class="container">
        <div class="section-title">
            <h2>Our Services</h2>
            <p>Comprehensive logistics solutions for all your transportation needs</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-image">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="service-content">
                        <h4 class="service-title">Goods Transportation</h4>
                        <p class="service-description">
                            Reliable transportation services for all types of goods, from small packages to large cargo.
                        </p>
                        <a href="services.php" class="btn btn-outline-primary btn-sm">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-image" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <div class="service-content">
                        <h4 class="service-title">Warehousing</h4>
                        <p class="service-description">
                            Secure storage facilities with inventory management and distribution services.
                        </p>
                        <a href="services.php" class="btn btn-outline-primary btn-sm">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-image" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="service-content">
                        <h4 class="service-title">Fast Delivery</h4>
                        <p class="service-description">
                            Express delivery services for time-sensitive shipments with guaranteed delivery times.
                        </p>
                        <a href="services.php" class="btn btn-outline-primary btn-sm">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="mb-3">Ready to Get Started?</h2>
                <p class="lead text-muted mb-4">
                    Join thousands of satisfied customers who trust us with their logistics needs. 
                    Create an account today and experience seamless transportation services.
                </p>
                <?php if (!isLoggedIn()): ?>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="register.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Register Now
                        </a>
                        <a href="contact.php" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-envelope me-2"></i>Contact Us
                        </a>
                    </div>
                <?php else: ?>
                    <a href="contact.php" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-envelope me-2"></i>Contact Us
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
