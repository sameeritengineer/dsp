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
            background: #ffffff;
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
            color: #333;
            padding: 20px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        nav { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }
        
        .logo { 
            font-size: 26px; 
            font-weight: 800;
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }
        
        nav ul { 
            display: flex; 
        }
        
        .logo { 
            font-size: 24px; 
            font-weight: 700;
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
        .hero::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -15%;
            width: 500px;
            height: 500px;
            background00px 20px;
            text-align: center;
            min-height: 500px;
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
            top: -40vh;
            right: -10vh;
            width: 50vh;
            height: 50vh;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero h1 { 
            font-size: 52px; 
            margin-bottom: 20px; 
            font-weight: 800;
        }
        
        .hero p { 
            font-size: 20px; 
            margin-bottom: 35px; 
            opacity: 0.95;
            max-width: 600px;
        }
        
        .cta-button {
            display: inline-block;
            background: white;
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
            padding: 14px 40px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .cta-button:hover { 
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.2ent;
            background-clip: text;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .service-card {
            padding: 45px;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(102, 126, 234, 0.15);
            border-radius: 16px;
            text-align: center;
            backdrop-filter: blur(20px);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .service-card::before {
            content: '';
            position:70px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        section h2 {
            font-size: 40px;
            margin-bottom: 50px;
            text-align: center;
            font-weight: 700;
            color: #1a1a1a;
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
            border: 1px solid #e8e8e8;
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
            background: linear-gradient(90deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }}, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }});
        }
        
        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.1);
        }
        
        .service-card h3 {
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            font-size: 22px;
            font-weight: 700;
        }
        
        .service-card p {
            color: #666;
            line-height: 1.8rating {
            color: #ffc107;
            margin-bottom: 16px;
            font-size: 18px;
            letter-spacing: 3px;
        }
        
        .testimonial-card p {
            color: #c0c0c0;
            margin-bottom: 22px;
            font-style: italic;
            line-height: 1.9;
            font-size: 16px;
        }
        
        .testimonial-card .author {
            font-weight: 700;
            background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;00px, 1fr));
            gap: 25px;
        }
        
        .testimonial-card {
            padding: 30px;
            background: white;
            border-radius: 12px;
            border: 1px solid #e8e8e8;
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
            color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }}rgba(102, 126, 234, 0.15);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 140px;
        }

        footer {
            background: rgba(10, 14, 39, 0.5);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(102, 126, 234, 0.1);
            color: #b0b0b0;
            padding: 70plinear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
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
            section h2 { font-size: 32px;v class="testimonials-grid">
            <div class="testimonial-card">
                <div class="rating">★ ★ ★ ★ ★</div>
                <p>"Outstanding service. Transformed our entire business with their expertise."</p>
                <div class="author">Alexandra Chen</div>
            </div>
            <div class="testimonial-card">
                <div class="rating">★ ★ ★ ★ ★</div>
                <p>"Exceptional quality and unwavering commitment to success."</p>
                <div class="author">Marcus Johnson</div>
            </div>
            <div class="testimonial-card">
                <div class="rating">★ ★ ★ ★ ★</div>
                <p>"True professionals. Results exceeded all expectations."</p>
                <div class="author">Victoria Rodriguez</div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <h2>Start Your Journey</h2>
        <div class="contact-form">
            <form>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" required placeholder="Enter your name">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" required placeholder="your@email.com">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea required placeholder="Tell us about your needs..."></textarea>
                </div>
                <button type="submit" class="cta-button">Send Message</button>
            </form>
            @if(optional($client->clientSetting)->whatsapp_number || $client->whatsapp_number)
            <div class="social-links" style="margin-top: 35px;">
                <p style="margin-bottom: 20px; font-weight: 700; color: #e0e0e0;">Or reach out instantly:</p>
                <a href="https://wa.me/{{ preg_replace('/\D/', '', optional($client->clientSetting)->whatsapp_number ?? $client->whatsapp_number) }}" target="_blank" style="display: inline-block; color: white; background: linear-gradient(135deg, {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }} 0%, {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }} 100%); padding: 13px 35px; border-radius: 50px; font-weight: 700; text-decoration: none; text-transform: uppercase; letter-spacing: 1px; font-size: 14px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);">
                    💬 WhatsApp Chat
                </a>
            </div>
            @endif
        </div>
    </section>

    <footer>
        <p><strong style="font-size: 18px; color: #ffffff;">{{ $client->business_name ?? $client->name }}</strong></p>
        @if(optional($client->clientSetting)->address || $client->address)
        <p>📍 {{ optional($client->clientSetting)->address ?? $client->address }}</p>
        @endif
        @if(optional($client->clientSetting)->phone || $client->phone)
        <p>📞 {{ optional($client->clientSetting)->phone ?? $client->phone }}</p>
        @endif
        @if($client->email)
        <p>📧 {{ $client->email }}</p>
        @endif
        <div class="social-links">
            <p style="border: none; padding: 0; margin: 20px 0 0 0; font-size: 14px;">
                &copy; {{ date('Y') }} {{ $client->business_name ?? $client->name }}. All rights reserved.
            </p>
        </div>
    </footer>

    @if(!empty($client->api_key))
    <script>
        // Chatbot script will be injected here
        // window.chatbotApiKey = '{{ $client->api_key }}';
    </script>
    @endif
</body>
</html>
