<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $client->business_name ?? $client->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }

        header {
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,.1);
        }
        nav { display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .logo { font-size: 24px; font-weight: bold; }
        nav ul { display: flex; list-style: none; gap: 30px; }
        nav a { color: white; }

        .hero {
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            color: white;
            padding: 100px 20px;
            text-align: center;
            min-height: 500px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .hero h1 { font-size: 48px; margin-bottom: 20px; }
        .hero p { font-size: 20px; margin-bottom: 30px; opacity: .95; max-width: 600px; }
        .cta-button {
            display: inline-block;
            background: white;
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
            padding: 14px 32px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            border: none;
            font-size: 16px;
            margin-top: 20px;
        }
        .cta-button:hover { transform: translateY(-2px); box-shadow: 0 8px 16px rgba(0,0,0,.2); }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .section { padding: 80px 20px; }
        .section h2 { font-size: 36px; margin-bottom: 40px; text-align: center; color: #1f2937; }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .service-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,.07);
            transition: all .3s ease;
        }
        .service-card:hover { transform: translateY(-8px); box-shadow: 0 12px 24px rgba(0,0,0,.1); }
        .service-card h3 { margin-bottom: 12px; color: #667eea; }

        .about-section { background: #f9fafb; }
        .about-content { max-width: 800px; margin: 0 auto; text-align: center; line-height: 1.8; }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .feature { padding: 20px; text-align: center; }
        .feature-icon { font-size: 40px; margin-bottom: 15px; }

        .faqs-section { background: #f9fafb; }
        .faq-item { background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .faq-question { font-weight: bold; color: #667eea; margin-bottom: 10px; }
        .faq-answer { color: #6b7280; }

        .contact-section {
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            color: white;
            text-align: center;
            padding: 60px 20px;
        }
        .contact-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-top: 40px; }
        .contact-item h3 { margin-bottom: 10px; }

        footer {
            background: #1f2937;
            color: #9ca3af;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 32px; }
            .hero p { font-size: 18px; }
            nav ul { gap: 15px; }
            .section h2 { font-size: 28px; }
            .services-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">{{ $client->business_name ?? $client->name }}</div>
            <ul>
                <li><a href="#services">Services</a></li>
                <li><a href="#faqs">FAQs</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1>{{ optional($client->clientSetting)->hero_title ?? $client->hero_title ?? 'Welcome to ' . ($client->business_name ?? $client->name) }}</h1>
        <p>{{ optional($client->clientSetting)->hero_subtitle ?? $client->hero_subtitle ?? match($client->niche) {
            'coaching' => 'Join our comprehensive courses and get expert guidance',
            'salon' => 'Experience premium beauty and wellness services',
            'gym' => 'Transform your body and mind with our fitness programs',
            default => 'We are here to serve you'
        } }}</p>
        <button class="cta-button" onclick="document.getElementById('chat-widget')?.scrollIntoView({behavior: 'smooth'})">
            {{ optional($client->clientSetting)->cta_text ?? $client->cta_text ?? match($client->niche) {
                'coaching' => 'Book Free Demo',
                'salon' => 'Book Appointment',
                'gym' => 'Start Free Trial',
                default => 'Get Started'
            } }}
        </button>
    </section>

    <!-- About Section -->
    <section class="section about-section">
        <div class="container">
            <h2>About Us</h2>
            <div class="about-content">
                <p>
                    {{ match($client->niche) {
                        'coaching' => 'We provide world-class coaching in various academic disciplines. Our expert faculty members are committed to helping students achieve their goals through personalized mentoring and comprehensive study materials.',
                        'salon' => 'We are a premier salon dedicated to providing exceptional beauty and wellness services. Our team of certified professionals uses premium products to ensure you leave feeling refreshed and rejuvenated.',
                        'gym' => 'Our state-of-the-art fitness facility offers a wide range of equipment, classes, and personalized training programs. Whether you are a beginner or an advanced athlete, we have programs tailored to your goals.',
                        default => 'We are committed to providing the highest quality services to our valued customers.'
                    } }}
                </p>
            </div>
        </div>
    </section>

    <!-- Services / Courses / Plans Section -->
    <section class="section" id="services">
        <div class="container">
            <h2>
                @switch($client->niche)
                    @case('coaching')
                        Courses
                    @break
                    @case('salon')
                        Services
                    @break
                    @case('gym')
                        Plans
                    @break
                @endswitch
            </h2>

            <div class="services-grid">
                @switch($client->niche)
                    @case('coaching')
                        <div class="service-card">
                            <h3>JEE Preparation</h3>
                            <p>Comprehensive course for JEE Main and Advanced exams with expert faculty and proven methodology.</p>
                        </div>
                        <div class="service-card">
                            <h3>NEET Preparation</h3>
                            <p>Complete medical entrance exam coaching with practice tests and personalized guidance.</p>
                        </div>
                        <div class="service-card">
                            <h3>Board Exam Classes</h3>
                            <p>Structured curriculum for 10th and 12th board exams with regular assessments.</p>
                        </div>
                    @break

                    @case('salon')
                        <div class="service-card">
                            <h3>Hair Cutting & Styling</h3>
                            <p>Professional hair cutting and styling services for all hair types and face shapes.</p>
                        </div>
                        <div class="service-card">
                            <h3>Facial Treatments</h3>
                            <p>Premium facial treatments using organic products for glowing and healthy skin.</p>
                        </div>
                        <div class="service-card">
                            <h3>Massage & Spa</h3>
                            <p>Relaxing massage and spa treatments to rejuvenate your body and mind.</p>
                        </div>
                        <div class="service-card">
                            <h3>Nail Services</h3>
                            <p>Manicure and pedicure services with premium nail care products.</p>
                        </div>
                    @break

                    @case('gym')
                        <div class="service-card">
                            <h3>Basic Membership</h3>
                            <p>Access to all gym equipment and facilities. Perfect for beginners.</p>
                        </div>
                        <div class="service-card">
                            <h3>Premium Membership</h3>
                            <p>Includes personal training sessions and access to group classes.</p>
                        </div>
                        <div class="service-card">
                            <h3>Elite Membership</h3>
                            <p>Full access plus nutrition consultation and customized workout plans.</p>
                        </div>
                    @break
                @endswitch
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" style="background: #f9fafb;">
        <div class="container">
            <h2>Why Choose Us</h2>
            <div class="features-grid">
                <div class="feature">
                    <div class="feature-icon">⭐</div>
                    <h3>Expert Team</h3>
                    <p>Highly qualified and experienced professionals.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">🎯</div>
                    <h3>Results Oriented</h3>
                    <p>Proven track record of success and customer satisfaction.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">💎</div>
                    <h3>Premium Experience</h3>
                    <p>High-quality services and products for your benefit.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">🤝</div>
                    <h3>Customer Support</h3>
                    <p>24/7 support to answer your questions and concerns.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQs Section -->
    @if($faqs->isNotEmpty())
        <section class="section faqs-section" id="faqs">
            <div class="container">
                <h2>Frequently Asked Questions</h2>
                @foreach($faqs as $faq)
                    <div class="faq-item">
                        <div class="faq-question">Q: {{ $faq->question }}</div>
                        <div class="faq-answer">A: {{ $faq->answer }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Contact Section -->
    <section class="section contact-section" id="contact">
        <div class="container">
            <h2>Get In Touch</h2>
            <div class="contact-info">
                @if(optional($client->clientSetting)->phone || $client->phone)
                    <div class="contact-item">
                        <h3>📞 Phone</h3>
                        <p><a href="tel:{{ optional($client->clientSetting)->phone ?? $client->phone }}" style="color: white;">{{ optional($client->clientSetting)->phone ?? $client->phone }}</a></p>
                    </div>
                @endif

                @if(optional($client->clientSetting)->address || $client->address)
                    <div class="contact-item">
                        <h3>📍 Address</h3>
                        <p>{{ optional($client->clientSetting)->address ?? $client->address }}</p>
                    </div>
                @endif

                @if(optional($client->clientSetting)->whatsapp_number || $client->whatsapp_number)
                    <div class="contact-item">
                        <h3>💬 WhatsApp</h3>
                            <p><a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', optional($client->clientSetting)->whatsapp_number ?? $client->whatsapp_number) }}" style="color: white;" target="_blank">Chat Now</a></p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; {{ date('Y') }} {{ $client->business_name ?? $client->name }}. All rights reserved.</p>
    </footer>

    <!-- Chatbot Script -->
    <script src="http://localhost:8000/chat.js?api_key={{ $client->api_key }}"></script>
</body>
</html>
