<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiosk Stock Buddy</title>
    <link rel="stylesheet" href="lp_styles.css">
</head>
<body>
    <div class="container">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="content-wrapper">
                <!-- Logo/Icon -->
                <div class="logo-container">
                    <div class="logo-circle">
                        <svg class="icon-large" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16.5 9.4l-9-5.19M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            <polyline points="3.29 7 12 12 20.71 7"/>
                            <line x1="12" y1="22" x2="12" y2="12"/>
                        </svg>
                    </div>
                </div>

                <!-- Heading -->
                <h1 class="main-heading">Kiosk Stock Buddy</h1>
                
                <!-- Subheading -->
                <p class="subheading">
                    Your simple and efficient inventory management system designed for kiosk operations
                </p>

                <!-- CTA Buttons -->
                <div class="button-group">
                    <button class="btn btn-primary" onclick="window.location.href='register.php'">
                        Get Started
                    </button>
                    <button class="btn btn-outline" onclick="window.location.href='index.php'">
                        Sign In
                    </button>
                </div>
            </div>

            <!-- Features Section -->
            <div class="features-grid">
                <!-- Feature 1 -->
                <div class="feature-card">
                    <div class="feature-icon-container">
                        <div class="feature-icon-circle">
                            <svg class="icon-medium" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16.5 9.4l-9-5.19M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="feature-title">Easy Inventory</h3>
                    <p class="feature-description">
                        Manage your stock with simple plus and minus controls
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card">
                    <div class="feature-icon-container">
                        <div class="feature-icon-circle">
                            <svg class="icon-medium" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"/>
                                <circle cx="20" cy="21" r="1"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="feature-title">Quick Transactions</h3>
                    <p class="feature-description">
                        Fast checkout process designed for kiosk environments
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card">
                    <div class="feature-icon-container">
                        <div class="feature-icon-circle">
                            <svg class="icon-medium" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="20" x2="12" y2="10"/>
                                <line x1="18" y1="20" x2="18" y2="4"/>
                                <line x1="6" y1="20" x2="6" y2="16"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="feature-title">Track Everything</h3>
                    <p class="feature-description">
                        Keep records of all transactions and inventory changes
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-content">
                <p>© 2025 Kiosk Stock Buddy. All rights reserved.</p>
            </div>
        </footer>
    </div>
</body>
</html>
