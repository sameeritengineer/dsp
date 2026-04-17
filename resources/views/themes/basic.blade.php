<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $client->business_name ?? $client->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.6; 
            color: #1a1a1a;
            scroll-behavior: smooth;
            background: linear-gradient(135deg, #f5f7fa 0%, #f0f4f8 100%);
        }
        
        a { color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }}; text-decoration: none; }
        a:hover { opacity: 0.8; }

        header {
            background: white;
            color: #333;
            padding: 18px 0;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
        }
        
        nav { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 0 20px; 
        }
        
        .logo { 
            font-size: 24px; 
            font-weight: 700;
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }
        
        nav ul { 
            display: flex; 
            list-style: none; 
            gap: 35px; 
        }
        
        nav a { 
            color: #555; 
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }
        
        nav a:hover { 
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }}; 
        }
        
        nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: {{ $client->primary_color ?? '#667eea' }};
            bottom: -5px;
            left: 0;
            transition: width 0.3s ease;
        }
        
        nav a:hover::after {
            width: 100%;
        }

        .hero {
            background: linear-gradient(135deg, {{ $client->primary_color ?? '#667eea' }} 0%, {{ $client->secondary_color ?? '#764ba2' }} 100%);
            color: white;
            padding: 100px 20px;
            text-align: center;
            min-height: 550px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: -50vh;
            right: -20vh;
            width: 60vh;
            height: 60vh;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-30px); }
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero h1 { 
            font-size: 52px; 
            margin-bottom: 25px; 
            font-weight: 800;
            animation: slideUp 0.8s ease 0.2s both;
        }
        
        .hero p { 
            font-size: 20px; 
            margin-bottom: 35px; 
            opacity: 0.95; 
            max-width: 650px;
            animation: slideUp 0.8s ease 0.4s both;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .cta-button {
            display: inline-block;
            background: white;
            color: {{ $client->primary_color ?? '#667eea' }};
            padding: 14px 40px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            animation: slideUp 0.8s ease 0.6s both;
        }
        
        .cta-button:hover { 
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        section {
            padding: 70px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        section h2 {
            font-size: 40px;
            margin-bottom: 50px;
            text-align: center;
            color: #1a1a1a;
            font-weight: 700;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .service-card {
            padding: 35px;
            background: white;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #e8ecf1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
        }
        
        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.1);
        }
        
        .service-card h3 {
            background: linear-gradient(135deg, {{ $client->primary_color ?? '#667eea' }} 0%, {{ $client->secondary_color ?? '#764ba2' }} 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            font-size: 22px;
            font-weight: 700;
        }
        
        .service-card p {
            color: #666;
            line-height: 1.8;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }
        
        .testimonial-card {
            padding: 30px;
            background: white;
            border-radius: 12px;
            border: 1px solid #e8ecf1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: 10px;
            left: 20px;
            font-size: 50px;
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
            opacity: 0.2;
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }
        
        .testimonial-card .rating {
            color: #ffc107;
            margin-bottom: 12px;
            font-size: 16px;
            letter-spacing: 2px;
        }
        
        .testimonial-card p {
            color: #555;
            margin-bottom: 18px;
            font-style: italic;
            line-height: 1.8;
        }
        
        .testimonial-card .author {
            font-weight: 700;
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
        }

        .contact-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            text-align: center;
            border-radius: 16px;
        }
        
        .contact-form {
            max-width: 550px;
            margin: 0 auto;
        }
        
        .form-group {
            margin-bottom: 22px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 700;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 130px;
        }

        footer {
            background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
            color: white;
            padding: 50px 20px 30px;
            text-align: center;
            border-top: 3px solid {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
        }
        
        footer p {
            margin-bottom: 12px;
            opacity: 0.9;
        }
        
        footer a {
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
            font-weight: 600;
        }

        @media (max-width: 768px) {
            nav ul { gap: 20px; }
            .hero h1 { font-size: 36px; }
            .hero p { font-size: 18px; }
            section h2 { font-size: 32px; }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">{{ $client->business_name ?? $client->name }}</div>
            <ul>
                <li><a href="#services">Services</a></li>
                <li><a href="#testimonials">Reviews</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>{{ optional($client->clientSetting)->hero_title ?? $client->hero_title ?? 'Welcome to ' . ($client->business_name ?? $client->name) }}</h1>
            <p>{{ optional($client->clientSetting)->hero_subtitle ?? $client->hero_subtitle ?? 'Experience premium service with our expert team.' }}</p>
            <button class="cta-button" onclick="document.getElementById('contact').scrollIntoView({behavior: 'smooth'});">
                {{ optional($client->clientSetting)->cta_text ?? $client->cta_text ?? 'Get Started' }}
            </button>
        </div>
    </section>

    @if(!empty($client->niche))
    <section id="services">
        <h2>Our Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <h3>Professional Service</h3>
                <p>{{ optional($client->clientSetting)->tagline ?? $client->tagline ?? 'Expert service tailored to your needs.' }}</p>
            </div>
            <div class="service-card">
                <h3>Expert Team</h3>
                <p>Dedicated professionals committed to your success.</p>
            </div>
            <div class="service-card">
                <h3>24/7 Support</h3>
                <p>Always available to help you achieve your goals.</p>
            </div>
        </div>
    </section>
    @endif

    @if($faqs->count() > 0)
    <section>
        <h2>Frequently Asked Questions</h2>
        <div class="services-grid">
            @foreach($faqs as $faq)
            <div class="service-card">
                <h3>{{ $faq->question }}</h3>
                <p>{{ $faq->answer }}</p>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <section id="testimonials">
        <h2>What Clients Say</h2>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="rating">★ ★ ★ ★ ★</div>
                <p>"Excellent service and professional team. Highly recommended!"</p>
                <div class="author">Sarah Johnson</div>
            </div>
            <div class="testimonial-card">
                <div class="rating">★ ★ ★ ★ ★</div>
                <p>"Amazing experience. Truly satisfied with the results."</p>
                <div class="author">Michael Chen</div>
            </div>
            <div class="testimonial-card">
                <div class="rating">★ ★ ★ ★ ★</div>
                <p>"Best in the business. Professional and dedicated!"</p>
                <div class="author">Emily Rodriguez</div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <h2>Get In Touch</h2>
            <div class="contact-form">
            <form>
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" required placeholder="Your name">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" required placeholder="your@email.com">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea required placeholder="Your message..."></textarea>
                </div>
                <button type="submit" class="cta-button">Send Message</button>
            </form>
            @if(optional($client->clientSetting)->whatsapp_number || $client->whatsapp_number)
            <p style="margin-top: 25px; color: #555;">
                <a href="https://wa.me/{{ preg_replace('/\D/', '', optional($client->clientSetting)->whatsapp_number ?? $client->whatsapp_number) }}" target="_blank" style="display: inline-block; background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%); color: white; padding: 10px 25px; border-radius: 25px; font-weight: 600;">
                    💬 Chat on WhatsApp
                </a>
            </p>
            @endif
        </div>
    </section>

    <footer>
        <p><strong>{{ $client->business_name ?? $client->name }}</strong></p>
        @if(optional($client->clientSetting)->address || $client->address)
        <p>📍 {{ optional($client->clientSetting)->address ?? $client->address }}</p>
        @endif
        @if(optional($client->clientSetting)->phone || $client->phone)
        <p>📞 {{ optional($client->clientSetting)->phone ?? $client->phone }}</p>
        @endif
        @if($client->email)
        <p>📧 {{ $client->email }}</p>
        @endif
        <p style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px;">
            &copy; {{ date('Y') }} {{ $client->business_name ?? $client->name }}. All rights reserved.
        </p>
    </footer>

    @if(!empty($client->api_key))
    <script>
        // Chatbot script will be injected here
        // window.chatbotApiKey = '{{ $client->api_key }}';
    </script>
    @endif
</body>
</html>
