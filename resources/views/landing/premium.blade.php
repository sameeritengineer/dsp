<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $client->business_name ?? $client->name }} - Premium Services</title>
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
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #ffffff;
            color: #1a1a1a;
            line-height: 1.6;
        }

        a {
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
            text-decoration: none;
            transition: all 0.3s ease;
        }

        a:hover {
            opacity: 0.8;
        }

        header {
            background: white;
            border-bottom: 1px solid #e8e8e8;
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 18px 0;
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
            font-weight: 800;
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 35px;
        }

        nav a {
            color: #666;
            font-weight: 500;
        }

        nav a:hover {
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
        }

        .hero {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 20px;
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -40vh;
            right: -10vh;
            width: 50vh;
            height: 50vh;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            text-align: center;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.95;
        }

        .hero button {
            background: white;
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
            border: none;
            padding: 14px 40px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .hero button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
        }

        .services {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 40px;
            font-weight: 800;
            margin-bottom: 60px;
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border-top: 3px solid;
            border-image: linear-gradient(90deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }}, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }}) 1;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .service-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #1a1a1a;
        }

        .service-card p {
            color: #666;
            line-height: 1.8;
        }

        .testimonials {
            background: #f9f9f9;
            padding: 80px 20px;
        }

        .testimonials-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .testimonials .section-title {
            margin-bottom: 60px;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .testimonial-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
            padding-left: 50px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            font-size: 60px;
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
            opacity: 0.2;
            top: -10px;
            left: 15px;
        }

        .testimonial-card p {
            color: #666;
            margin-bottom: 20px;
            font-style: italic;
        }

        .testimonial-author {
            font-weight: 600;
            background: linear-gradient(135deg, {{ $client->primary_color ?? '#667eea' }} 0%, {{ $client->secondary_color ?? '#764ba2' }} 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .contact {
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }

        .contact-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .contact h2 {
            font-size: 40px;
            margin-bottom: 30px;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .contact-form input,
        .contact-form textarea {
            padding: 12px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 8px;
            font-size: 16px;
            background: rgba(255,255,255,0.1);
            color: white;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .contact-form input::placeholder,
        .contact-form textarea::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: none;
            border-color: white;
            background: rgba(255,255,255,0.2);
            box-shadow: 0 0 20px rgba(255,255,255,0.2);
        }

        .contact-form button {
            background: white;
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .contact-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .whatsapp-btn {
            display: inline-block;
            background: #25D366;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            margin-top: 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .whatsapp-btn:hover {
            background: #1FAE50;
            transform: translateY(-2px);
        }

        footer {
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            color: white;
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 36px; }
            .hero p { font-size: 16px; }
            .section-title { font-size: 32px; }
            nav ul { gap: 15px; }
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
            <h1>Welcome to {{ $client->business_name ?? $client->name }}</h1>
            <p>Premium solutions designed for your success</p>
            <button onclick="document.querySelector('.chat-widget-button')?.click()">Start Chat Now</button>
        </div>
    </section>

    <section class="services" id="services">
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <h3>💼 Professional</h3>
                <p>Expert service tailored to your needs</p>
            </div>
            <div class="service-card">
                <h3>⚡ Fast Response</h3>
                <p>Quick support with dedicated professionals</p>
            </div>
            <div class="service-card">
                <h3>🎯 Quality Results</h3>
                <p>Guaranteed excellence in everything we do</p>
            </div>
        </div>
    </section>

    <section class="testimonials" id="testimonials">
        <div class="testimonials-container">
            <h2 class="section-title">What Clients Say</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <p>"Excellent service and professional team. Highly recommended!"</p>
                    <div class="testimonial-author">Sarah Johnson</div>
                </div>
                <div class="testimonial-card">
                    <p>"Amazing experience. Truly satisfied with the results."</p>
                    <div class="testimonial-author">Michael Chen</div>
                </div>
                <div class="testimonial-card">
                    <p>"Best in the business. Professional and dedicated!"</p>
                    <div class="testimonial-author">Emily Rodriguez</div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact" id="contact">
        <div class="contact-container">
            <h2>Get In Touch</h2>
            <form class="contact-form" onsubmit="event.preventDefault(); alert('Thank you for contacting us!'); this.reset();">
                <input type="text" placeholder="Your Name" required>
                <input type="email" placeholder="Your Email" required>
                <textarea placeholder="Your Message" rows="4" required></textarea>
                <button type="submit">Send Message</button>
            </form>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', optional($client->clientSetting)->whatsapp_number ?? $client->whatsapp_number ?? $client->phone ?? '') }}?text=Hello" class="whatsapp-btn" target="_blank" rel="noopener">
                💬 Chat on WhatsApp
            </a>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 {{ $client->business_name ?? $client->name }}. All rights reserved.</p>
    </footer>
</body>
</html>
