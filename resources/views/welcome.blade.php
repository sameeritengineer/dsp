<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SD Infotech - Digital Solutions for Your Business</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #1a1a1a;
            background: #ffffff;
        }

        /* Gradient Backgrounds */
        .gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .gradient-light {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Header & Navigation */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            color: #667eea;
        }

        .cta-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .cta-button-outline {
            background: transparent;
            color: #667eea;
            padding: 0.7rem 1.5rem;
            border: 2px solid #667eea;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-outline:hover {
            background: #667eea;
            color: white;
        }

        /* Hero Section */
        .hero {
            padding: 5rem 2rem;
            text-align: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-content {
            max-width: 900px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: #666;
            margin-bottom: 2rem;
            font-weight: 400;
        }

        .trust-badges {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin: 3rem 0;
            flex-wrap: wrap;
        }

        .badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        .badge-icon {
            font-size: 1.5rem;
        }

        /* Sections */
        section {
            padding: 4rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 3rem;
        }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .service-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s;
            border: 1px solid #eee;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.15);
            border-color: #667eea;
        }

        .service-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .service-card h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .service-card p {
            color: #666;
            font-size: 0.95rem;
        }

        /* Industry Solutions */
        .solutions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .solution-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
        }

        .solution-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(102, 126, 234, 0.3);
        }

        .solution-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .solution-card h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .solution-card p {
            font-size: 0.95rem;
            opacity: 0.95;
        }

        /* Features */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-item {
            display: flex;
            gap: 1.5rem;
        }

        .feature-icon {
            font-size: 2rem;
            min-width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
        }

        .feature-item h4 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .feature-item p {
            color: #666;
            font-size: 0.95rem;
        }

        /* How It Works */
        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .step {
            text-align: center;
            position: relative;
        }

        .step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .step h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .step p {
            color: #666;
            font-size: 0.95rem;
        }

        /* Portfolio */
        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
        }

        .portfolio-item {
            aspect-ratio: 16 / 10;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .portfolio-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(102, 126, 234, 0.3);
        }

        .portfolio-item-content {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
            text-align: center;
            padding: 2rem;
        }

        /* Testimonials */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .testimonial-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid #eee;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: relative;
        }

        .stars {
            color: #ffc107;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .testimonial-text {
            color: #666;
            margin-bottom: 1.5rem;
            font-style: italic;
        }

        .testimonial-author {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.25rem;
        }

        .testimonial-role {
            color: #999;
            font-size: 0.9rem;
        }

        /* Pricing */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .pricing-card {
            background: white;
            border-radius: 12px;
            padding: 2.5rem;
            border: 2px solid #eee;
            text-align: center;
            transition: all 0.3s;
            position: relative;
        }

        .pricing-card.featured {
            border-color: #667eea;
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.15);
            transform: scale(1.05);
        }

        .pricing-card:hover {
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .price-tag {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 1rem 0;
        }

        .pricing-features {
            list-style: none;
            text-align: left;
            margin: 2rem 0;
            color: #666;
        }

        .pricing-features li {
            padding: 0.7rem 0;
            border-bottom: 1px solid #eee;
        }

        .pricing-features li:last-child {
            border-bottom: none;
        }

        .pricing-features li:before {
            content: "✓ ";
            color: #667eea;
            font-weight: 800;
            margin-right: 0.5rem;
        }

        /* Call to Action Section */
        .final-cta {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 4rem 2rem;
            border-radius: 20px;
            margin: 3rem 0;
        }

        .final-cta h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .final-cta p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        /* Footer */
        footer {
            background: #1a1a1a;
            color: white;
            padding: 3rem 2rem;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
        }

        .footer-section a,
        .footer-section p {
            display: block;
            margin-bottom: 0.5rem;
            color: #bbb;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: white;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            margin-bottom: 0;
        }

        .whatsapp-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: #25d366;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            text-decoration: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transition: all 0.3s;
            z-index: 999;
        }

        .whatsapp-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #333;
            color: #999;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Mobile Menu */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #333;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 60px;
                left: 0;
                right: 0;
                background: white;
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
                box-shadow: 0 5px 10px rgba(0,0,0,0.1);
            }

            .nav-links.active {
                display: flex;
            }

            .mobile-menu-toggle {
                display: block;
            }

            .trust-badges {
                gap: 1.5rem;
            }

            .pricing-card.featured {
                transform: scale(1);
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <nav>
            <div class="logo">SD Infotech</div>
            <button class="mobile-menu-toggle" id="menuToggle">☰</button>
            <ul class="nav-links" id="navLinks">
                <li><a href="#services">Services</a></li>
                <li><a href="#industries">Industries</a></li>
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#pricing">Pricing</a></li>
                <li><a href="#contact" class="cta-button">Contact Us</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Transform Your Business with Technology</h1>
            <p class="hero-subtitle">Affordable, Custom Digital Solutions for Small Businesses, Doctors, Coaches & More</p>
            
            <div class="trust-badges">
                <div class="badge">
                    <span class="badge-icon">🏆</span>
                    <span>100+ Happy Clients</span>
                </div>
                <div class="badge">
                    <span class="badge-icon">⚡</span>
                    <span>Fast Delivery (2-5 Days)</span>
                </div>
                <div class="badge">
                    <span class="badge-icon">💰</span>
                    <span>Affordable Pricing</span>
                </div>
            </div>

            <div style="margin-top: 2rem;">
                <a href="#contact" class="cta-button" style="font-size: 1.1rem; padding: 1rem 2.5rem;">Get Free Consultation</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services">
        <h2 class="section-title">Our Services</h2>
        <p class="section-subtitle">Complete digital solutions tailored to your business needs</p>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🌐</div>
                <h3>Website Development</h3>
                <p>Professional one-page & multi-page business websites designed to convert visitors into customers</p>
            </div>
            <div class="service-card">
                <div class="service-icon">⚙️</div>
                <h3>SaaS Platform Development</h3>
                <p>Build scalable, enterprise-grade software solutions tailored to your unique business requirements</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🤖</div>
                <h3>AI Chatbot Integration</h3>
                <p>Intelligent chatbots powered by AI to automate customer support and boost engagement 24/7</p>
            </div>
            <div class="service-card">
                <div class="service-icon">📅</div>
                <h3>Appointment Booking Systems</h3>
                <p>Smart scheduling solutions for doctors, salons, gyms & coaching centers - reduce no-shows, increase revenue</p>
            </div>
            <div class="service-card">
                <div class="service-icon">💳</div>
                <h3>Payment Integration</h3>
                <p>Seamless payment processing with Stripe, Razorpay, PayPal & more - secure & reliable</p>
            </div>
            <div class="service-card">
                <div class="service-icon">📈</div>
                <h3>SEO & Digital Marketing</h3>
                <p>Get found online with targeted SEO strategies that drive organic traffic and qualified leads</p>
            </div>
            <div class="service-card">
                <div class="service-icon">🎯</div>
                <h3>CRM & Business Tools</h3>
                <p>Custom CRM systems to manage customer relationships, sales pipelines & boost productivity</p>
            </div>
            <div class="service-card">
                <div class="service-icon">📱</div>
                <h3>Mobile-Friendly Design</h3>
                <p>All solutions are responsive & optimized for seamless experience on all devices</p>
            </div>
        </div>
    </section>

    <!-- Industry Solutions -->
    <section id="industries">
        <h2 class="section-title">Solutions for Your Industry</h2>
        <p class="section-subtitle">Pre-built solutions optimized for specific business types</p>
        
        <div class="solutions-grid">
            <div class="solution-card">
                <div class="solution-icon">👨‍⚕️</div>
                <h3>For Doctors</h3>
                <p>Appointment booking, patient management system, medical records, telemedicine integration - streamline your practice</p>
            </div>
            <div class="solution-card">
                <div class="solution-icon">🎓</div>
                <h3>For Coaching Centers</h3>
                <p>Student management, attendance tracking, fee collection, progress reports - manage everything in one dashboard</p>
            </div>
            <div class="solution-card">
                <div class="solution-icon">💪</div>
                <h3>For Gyms & Salons</h3>
                <p>Membership management, automated booking, subscription billing, loyalty programs - grow your business</p>
            </div>
            <div class="solution-card">
                <div class="solution-icon">🏢</div>
                <h3>For Small Businesses</h3>
                <p>Professional websites, lead generation forms, email marketing, analytics - everything you need to grow</p>
            </div>
        </div>
    </section>

    <!-- Features / Why Choose Us -->
    <section style="background: #f9f9f9;">
        <h2 class="section-title">Why Choose SD Infotech?</h2>
        <p class="section-subtitle">Industry-leading features and benefits</p>
        
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">⚡</div>
                <div>
                    <h4>Lightning Fast Delivery</h4>
                    <p>Get your website or app live in 2-5 days. We work fast without compromising on quality.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💰</div>
                <div>
                    <h4>Affordable for Indian Businesses</h4>
                    <p>Transparent pricing with no hidden costs. Flexible payment plans to fit your budget.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🎨</div>
                <div>
                    <h4>Custom Solutions</h4>
                    <p>We don't believe in one-size-fits-all. Every solution is tailored to your unique needs.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🤖</div>
                <div>
                    <h4>AI-Powered Features</h4>
                    <p>Leverage cutting-edge AI technology to automate tasks and enhance customer experience.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📊</div>
                <div>
                    <h4>Easy-to-Manage Dashboard</h4>
                    <p>Intuitive interfaces that require no technical knowledge. Manage everything with a few clicks.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🛡️</div>
                <div>
                    <h4>Secure & Reliable</h4>
                    <p>Enterprise-grade security, regular backups, and 99.9% uptime guaranteed.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works">
        <h2 class="section-title">How It Works</h2>
        <p class="section-subtitle">Get started in 3 simple steps</p>
        
        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <h3>Choose Template</h3>
                <p>Browse our portfolio of pre-built solutions or describe your vision - we'll find the perfect starting point.</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h3>Customize with Our Team</h3>
                <p>Work closely with our experts to customize the solution to match your brand and specific requirements.</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h3>Go Live in 48 Hours</h3>
                <p>After final approval, we deploy your solution and launch it live. You can start using it immediately.</p>
            </div>
        </div>
    </section>

    <!-- Portfolio / Demo Preview -->
    <section style="background: #f9f9f9;">
        <h2 class="section-title">Portfolio & Demo Preview</h2>
        <p class="section-subtitle">See what we've built for other businesses</p>
        
        <div class="portfolio-grid">
            <div class="portfolio-item">
                <div class="portfolio-item-content">Healthcare Portal</div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-item-content">E-Learning Platform</div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-item-content">Fitness Management System</div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-item-content">Real Estate Portal</div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-item-content">Restaurant Booking App</div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-item-content">Beauty Salon Booking</div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section>
        <h2 class="section-title">What Our Clients Say</h2>
        <p class="section-subtitle">Trusted by businesses across India</p>
        
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="testimonial-text">"SD Infotech transformed our clinic's workflow completely. The appointment system alone has helped us reduce no-shows by 40%. Highly professional team!"</p>
                <div class="testimonial-author">Dr. Rajesh Patel</div>
                <div class="testimonial-role">Dental Clinic Owner, Mumbai</div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="testimonial-text">"We asked for a custom e-learning platform, and they delivered in just 4 days! The quality is exceptional and the support team is always available. 5 stars!"</p>
                <div class="testimonial-author">Priya Sharma</div>
                <div class="testimonial-role">Coaching Center Director, Delhi</div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="testimonial-text">"Best investment we made! The AI chatbot has helped us handle customer queries 24/7, and it's affordable. SD Infotech is our trusted technology partner."</p>
                <div class="testimonial-author">Amit Kumar</div>
                <div class="testimonial-role">Gym Owner, Bangalore</div>
            </div>
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="testimonial-text">"From website design to SEO, SD Infotech provided complete solutions. Our online visibility increased significantly. Definitely recommend them!"</p>
                <div class="testimonial-author">Mrs. Sneha Deshmukh</div>
                <div class="testimonial-role">Beauty Salon Owner, Pune</div>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" style="background: #f9f9f9;">
        <h2 class="section-title">Simple, Transparent Pricing</h2>
        <p class="section-subtitle">Choose a plan that fits your budget and needs</p>
        
        <div class="pricing-grid">
            <div class="pricing-card">
                <h3 style="color: #333; font-size: 1.5rem; margin-bottom: 1rem;">Basic</h3>
                <div class="price-tag">₹5,999</div>
                <p style="color: #999; margin-bottom: 2rem;">One-time payment</p>
                <ul class="pricing-features">
                    <li>Single Page Website</li>
                    <li>Mobile Responsive Design</li>
                    <li>Contact Form</li>
                    <li>3 Months Support</li>
                    <li>SSL Certificate Included</li>
                </ul>
                <a href="#contact" class="cta-button-outline">Get Started</a>
            </div>
            <div class="pricing-card featured">
                <h3 style="color: #333; font-size: 1.5rem; margin-bottom: 1rem;">Standard ⭐</h3>
                <div class="price-tag">₹14,999</div>
                <p style="color: #999; margin-bottom: 2rem;">One-time payment</p>
                <ul class="pricing-features">
                    <li>Multi-Page Website (Upto 10)</li>
                    <li>Mobile Responsive Design</li>
                    <li>Advanced Contact Forms</li>
                    <li>Blog / News Section</li>
                    <li>6 Months Support</li>
                    <li>SEO Optimization</li>
                    <li>SSL Certificate Included</li>
                </ul>
                <a href="#contact" class="cta-button">Get Started</a>
            </div>
            <div class="pricing-card">
                <h3 style="color: #333; font-size: 1.5rem; margin-bottom: 1rem;">Premium</h3>
                <div class="price-tag">₹34,999+</div>
                <p style="color: #999; margin-bottom: 2rem;">Custom requirements</p>
                <ul class="pricing-features">
                    <li>Custom Web/App Development</li>
                    <li>Database Integration</li>
                    <li>Payment Gateway Setup</li>
                    <li>User Authentication System</li>
                    <li>1 Year Premium Support</li>
                    <li>Free Maintenance (3 months)</li>
                    <li>API Integration</li>
                    <li>Unlimited Revisions</li>
                </ul>
                <a href="#contact" class="cta-button-outline">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section style="padding: 0; display: flex; align-items: center; justify-content: center;">
        <div class="final-cta" style="width: 90%; max-width: 1200px;">
            <h2>Start Your Digital Journey Today</h2>
            <p>Join 100+ satisfied businesses that have transformed their operations with SD Infotech</p>
            <a href="#contact" class="cta-button" style="background: white; color: #667eea; font-weight: 700;">Get Free Consultation Now</a>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About SD Infotech</h3>
                <p>We provide affordable, custom digital solutions to help businesses grow in the digital age.</p>
                <div class="social-links">
                    <a href="#" title="Facebook">f</a>
                    <a href="#" title="Twitter">𝕏</a>
                    <a href="#" title="LinkedIn">in</a>
                    <a href="#" title="Instagram">📷</a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Services</h3>
                <a href="#services">Website Development</a>
                <a href="#services">App Development</a>
                <a href="#services">AI Chatbots</a>
                <a href="#services">SEO & Marketing</a>
                <a href="#services">Payment Integration</a>
            </div>
            <div class="footer-section">
                <h3>Company</h3>
                <a href="#about">About Us</a>
                <a href="#blog">Blog</a>
                <a href="#careers">Careers</a>
                <a href="#contact">Contact</a>
                <a href="#privacy">Privacy Policy</a>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <p>📧 Email: <a href="mailto:info@sdinfotech.com" style="color: #bbb;">info@sdinfotech.com</a></p>
                <p>📞 Phone: <a href="tel:+919876543210" style="color: #bbb;">+91-9876543210</a></p>
                <p>📍 Location: India</p>
                <p style="margin-top: 1rem;">💬 Quick chat on WhatsApp for inquiries</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 SD Infotech. All Rights Reserved. | Designed & Developed with ❤️ for Indian Businesses</p>
        </div>
    </footer>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/919876543210" target="_blank" class="whatsapp-btn" title="Chat with us on WhatsApp">
        💬
    </a>

    <!-- Smooth Scrolling & Menu Toggle -->
    <script>
        // Mobile Menu Toggle
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // Close menu when link is clicked
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });

        // Smooth scrolling for all anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
