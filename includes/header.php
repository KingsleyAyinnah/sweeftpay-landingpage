<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Sweeft'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php?page=home" class="logo">
                    <img src="assets/images/logo.png" alt="Sweeft Logo">
                </a>
                <div class="nav-links">
                    <a href="index.php?page=services">Services</a>
                    <div class="dropdown">
                        <a href="javascript:void(0)">Company <i class="fas fa-chevron-down"></i></a>
                        <div class="dropdown-menu">
                            <a href="index.php?page=about" class="dropdown-item">
                                <i class="fas fa-info-circle"></i>
                                <div>
                                    <h5>About Us</h5>
                                    <p>Learn about our mission</p>
                                </div>
                            </a>
                            <a href="index.php?page=services" class="dropdown-item">
                                <i class="fas fa-grid-2"></i>
                                <div>
                                    <h5>Services</h5>
                                    <p>Explore what we offer</p>
                                </div>
                            </a>
                            <a href="index.php?page=security" class="dropdown-item">
                                <i class="fas fa-shield-alt"></i>
                                <div>
                                    <h5>Security</h5>
                                    <p>How we protect you</p>
                                </div>
                            </a>
                            <a href="index.php?page=contact_us" class="dropdown-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <h5>Contact Us</h5>
                                    <p>Get in touch with us</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <a href="index.php?page=about">About Us</a>
                    <!-- CTA inside menu for mobile -->
                    <a href="https://app.sweeftpay.com" class="btn btn-primary" style="display: none; margin-top: 20px;">Get Started</a>
                </div>
                <div class="header-cta">
                    <a href="https://app.sweeftpay.com" class="btn btn-primary">Get Started</a>
                </div>
                <div class="hamburger" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
        <div class="menu-overlay" id="menu-overlay"></div>
    </header>

    <script>
        // Hamburger logic
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.querySelector('.nav-links');
        const menuOverlay = document.getElementById('menu-overlay');
        const body = document.body;

        const toggleMenu = () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
            menuOverlay.classList.toggle('active');
            body.style.overflow = navLinks.classList.contains('active') ? 'hidden' : 'auto';
        };

        hamburger.addEventListener('click', toggleMenu);
        menuOverlay.addEventListener('click', toggleMenu);

        // Mobile Dropdown Toggle
        document.querySelector('.dropdown > a').addEventListener('click', function(e) {
            if (window.innerWidth <= 992) {
                e.preventDefault();
                this.parentElement.classList.toggle('active');
            }
        });

        // Auto-close menu when resizing to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth > 992 && navLinks.classList.contains('active')) {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
                menuOverlay.classList.remove('active');
                body.style.overflow = 'auto';
            }
        });

        // Reveal Animations
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        });

        // Close menu when link is clicked
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
                menuOverlay.classList.remove('active');
                body.style.overflow = 'auto';
            });
        });
    </script>
