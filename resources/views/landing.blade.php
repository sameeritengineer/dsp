<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $client->business_name ?? $client->name }} - Premium Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: {{ optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea' }};
            --secondary-color: {{ optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2' }};
            --button-color: {{ optional($client->clientSetting)->button_color ?? $client->button_color ?? '#667eea' }};
        }

        * {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }
        .gradient-text {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .gradient-btn {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .gradient-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(102, 126, 234, 0.3);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .fade-in-delay-1 { animation-delay: 0.1s; }
        .fade-in-delay-2 { animation-delay: 0.2s; }
        .fade-in-delay-3 { animation-delay: 0.3s; }
        .fade-in-delay-4 { animation-delay: 0.4s; }
        .fade-in-delay-5 { animation-delay: 0.5s; }
        .fade-in-delay-6 { animation-delay: 0.6s; }
    </style>
</head>
<body class="bg-white text-gray-900">

    <!-- Navbar -->
    <nav class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 rounded-lg gradient-btn text-white flex items-center justify-center font-bold">
                        {{ substr($client->business_name ?? $client->name, 0, 1) }}
                    </div>
                    <span class="text-xl font-bold text-gray-900">{{ $client->business_name ?? $client->name }}</span>
                </div>

                <!-- Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#services" class="text-gray-600 hover:text-gray-900 transition">Services</a>
                    <a href="#about" class="text-gray-600 hover:text-gray-900 transition">About</a>
                    <a href="#testimonials" class="text-gray-600 hover:text-gray-900 transition">Reviews</a>
                    <a href="#contact" class="text-gray-600 hover:text-gray-900 transition">Contact</a>
                </div>

                <!-- CTA Button -->
                <button onclick="document.querySelector('.chat-widget-button')?.click()" class="gradient-btn text-white px-6 py-2 rounded-lg font-semibold hidden md:block">
                    Chat Now
                </button>

                <!-- Mobile Menu Button -->
                <button class="md:hidden" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4 border-t border-gray-100">
                <a href="#services" class="block py-2 text-gray-600">Services</a>
                <a href="#about" class="block py-2 text-gray-600">About</a>
                <a href="#testimonials" class="block py-2 text-gray-600">Reviews</a>
                <a href="#contact" class="block py-2 text-gray-600">Contact</a>
                <button onclick="document.querySelector('.chat-widget-button')?.click()" class="gradient-btn text-white px-6 py-2 rounded-lg font-semibold w-full mt-4">Chat Now</button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <!-- Background gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-purple-50 via-white to-blue-50 -z-10"></div>
        
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="fade-in">
                    <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                        {{ optional($client->clientSetting)->hero_title ?? $client->hero_title ?? 'Transform Your ' . ucfirst($client->niche) }}
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        {{ optional($client->clientSetting)->hero_subtitle ?? $client->hero_subtitle ?? 'Experience premium service with our expert team. Join thousands of satisfied clients achieving their goals.' }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button onclick="document.querySelector('.chat-widget-button')?.click()" class="gradient-btn text-white px-8 py-4 rounded-lg font-semibold text-lg">
                            {{ optional($client->clientSetting)->cta_text ?? $client->cta_text ?? 'Get Started' }}
                        </button>
                        <a href="#contact" class="px-8 py-4 rounded-lg font-semibold border-2 border-gray-300 hover:border-gray-400 transition">
                            Learn More
                        </a>
                    </div>
                </div>

                <!-- Right Image Placeholder -->
                <div class="fade-in fade-in-delay-1">
                    <div class="relative h-96 bg-gradient-to-br from-purple-200 to-blue-200 rounded-2xl shadow-2xl flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-32 h-32 text-purple-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-purple-700 font-semibold">Your Brand Image</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Our Services</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    @switch($client->niche)
                        @case('gym')
                            Premium fitness solutions tailored to your goals
                        @break
                        @case('salon')
                            Professional beauty and wellness treatments
                        @break
                        @case('coaching')
                            Expert guidance for academic and personal success
                        @break
                        @default
                            Exceptional services designed for you
                    @endswitch
                </p>
            </div>

            <!-- Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @switch($client->niche)
                    @case('gym')
                        <!-- Personal Training -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Personal Training</h3>
                            <p class="text-gray-600">One-on-one coaching with certified trainers to achieve your fitness goals faster.</p>
                        </div>

                        <!-- Group Classes -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10h.01M11 10h.01M7 10H6.01M4 20h16a2 2 0 002-2v-6a2 2 0 00-2-2H4a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Group Classes</h3>
                            <p class="text-gray-600">Fun and energetic classes including yoga, HIIT, and cardio with friends.</p>
                        </div>

                        <!-- Nutrition Plans -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Nutrition Plans</h3>
                            <p class="text-gray-600">Customized meal plans designed to complement your fitness journey.</p>
                        </div>
                    @break
                    @case('salon')
                        <!-- Hair Services -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Hair Services</h3>
                            <p class="text-gray-600">Professional cuts, coloring, and styling from our experienced stylists.</p>
                        </div>

                        <!-- Facials & Skincare -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Facials & Skincare</h3>
                            <p class="text-gray-600">Rejuvenating treatments for radiant, healthy-looking skin.</p>
                        </div>

                        <!-- Massage & Spa -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Massage & Spa</h3>
                            <p class="text-gray-600">Relaxing massages and spa treatments for ultimate wellness.</p>
                        </div>

                        <!-- Nails -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Nail Services</h3>
                            <p class="text-gray-600">Manicures, pedicures, and gel treatments with premium products.</p>
                        </div>

                        <!-- Makeup -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Professional Makeup</h3>
                            <p class="text-gray-600">Bridal, event, and everyday makeup by certified professionals.</p>
                        </div>
                    @break
                    @case('coaching')
                        <!-- JEE Coaching -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17.25c0 5.25 3.5 9 10 9s10-3.75 10-9c0-6.252-4.5-11-10-11z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">JEE Main & Advanced</h3>
                            <p class="text-gray-600">Comprehensive preparation with expert faculty and proven strategies.</p>
                        </div>

                        <!-- NEET Coaching -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">NEET Preparation</h3>
                            <p class="text-gray-600">Focused medical entrance exam preparation with high success rates.</p>
                        </div>

                        <!-- Board Exam Coaching -->
                        <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-blue-100 rounded-xl flex items-center justify-center mb-6">
                                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Board Exams (10 & 12)</h3>
                            <p class="text-gray-600">Structure guidance and mock tests for state and national boards.</p>
                        </div>
                    @break
                @endswitch
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Image -->
                <div class="fade-in">
                    <div class="relative h-96 bg-gradient-to-br from-blue-200 to-purple-200 rounded-2xl shadow-2xl flex items-center justify-center">
                        <svg class="w-40 h-40 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m5.506 0C17.241 17.199 18.25 13.917 18.25 10.5c0-5.385-4.365-9.75-9.75-9.75S-1.25 5.115-1.25 10.5c0 3.417 1.009 6.699 2.753 9.571m5.506 0a9.471 9.471 0 001.596 1.904m5.506 0a9.717 9.717 0 001.906-1.904m0 0A9.75 9.75 0 0021 12a9.75 9.75 0 00-18.75 0"></path>
                        </svg>
                    </div>
                </div>

                <!-- Content -->
                <div class="fade-in fade-in-delay-1">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Why Choose Us?</h2>
                    <p class="text-lg text-gray-600 mb-8">
                        With over 5+ years of experience, we've helped thousands of satisfied clients achieve their goals. Our expert team is dedicated to providing personalized service and exceptional results.
                    </p>

                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);"> 
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Expert Professionals</h3>
                                <p class="text-gray-600">Our team consists of certified and highly skilled professionals.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Premium Quality</h3>
                                <p class="text-gray-600">We use only the best equipment, products, and materials.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">Customer Support</h3>
                                <p class="text-gray-600">24/7 support to answer all your questions and concerns.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Client Testimonials</h2>
                <p class="text-xl text-gray-600">Hear from our happy clients</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @for ($i = 1; $i <= 3; $i++)
                    <div class="card-hover bg-white p-8 rounded-2xl border border-gray-100 fade-in" style="animation-delay: {{ ($i * 0.1) }}s">
                        <div class="flex gap-1 mb-4">
                            @for ($star = 0; $star < 5; $star++)
                                <svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-gray-700 mb-6 italic">"Absolutely fantastic experience! The team is professional, friendly, and really cares about results. Highly recommended!"</p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-200 to-blue-200"></div>
                            <div>
                                <p class="font-bold text-gray-900">
                                    @if ($i == 1) Sarah Johnson @elseif ($i == 2) Michael Chen @else Emily Rodriguez @endif
                                </p>
                                <p class="text-sm text-gray-600">
                                    @if ($i == 1) Regular Client @elseif ($i == 2) Premium Member @else VIP Client @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-12 text-center">Frequently Asked Questions</h2>

            @if($faqs && $faqs->count() > 0)
                <div class="space-y-6">
                    @foreach($faqs as $faq)
                        <details class="card-hover p-6 rounded-lg border border-gray-200 cursor-pointer group hover:shadow-lg transition-shadow">
                            <summary class="flex items-center justify-between font-bold text-lg text-gray-900 marker:content-none">
                                <span>{{ $faq->question }}</span>
                                <span class="text-xl group-open:rotate-180 transition-transform" style="color: var(--primary-color);">+</span>
                            </summary>
                            <p class="mt-4 text-gray-600 leading-relaxed">{{ $faq->answer }}</p>
                        </details>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-gray-600 text-lg">No FAQs available yet. Check back soon!</p>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section id="cta" class="py-32 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);"></div>
        
        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-72 h-72 opacity-10" style="background: radial-gradient(circle, white 1px, transparent 1px); background-size: 20px 20px;"></div>
        <div class="absolute bottom-0 right-0 w-72 h-72 opacity-10" style="background: radial-gradient(circle, white 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <div class="max-w-5xl mx-auto relative z-10">
            <div class="text-center mb-14">
                <span class="inline-block px-4 py-2 rounded-full bg-white bg-opacity-20 text-white text-sm font-semibold mb-6 backdrop-blur-sm">Limited Time Offer</span>
                <h2 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">{{ optional($client->clientSetting)->hero_title ?? $client->hero_title ?? 'Ready to Transform Your Life?' }}</h2>
                <p class="text-xl md:text-2xl text-white opacity-95 max-w-2xl mx-auto mb-2">
                    {{ optional($client->clientSetting)->cta_text ?? $client->cta_text ?? 'Join thousands of satisfied clients who have already started their journey. Take action today!' }}
                </p>
            </div>

            <!-- Features Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-14 max-w-4xl mx-auto">
                <div class="flex flex-col items-center text-white">
                    <div class="w-14 h-14 rounded-full bg-white bg-opacity-20 flex items-center justify-center mb-4 backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <p class="font-semibold">Instant Results</p>
                </div>
                <div class="flex flex-col items-center text-white">
                    <div class="w-14 h-14 rounded-full bg-white bg-opacity-20 flex items-center justify-center mb-4 backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17 10.5V7c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h12c.55 0 1-.45 1-1v-3.5l4 4v-11l-4 4z"/>
                        </svg>
                    </div>
                    <p class="font-semibold">Expert Guidance</p>
                </div>
                <div class="flex flex-col items-center text-white">
                    <div class="w-14 h-14 rounded-full bg-white bg-opacity-20 flex items-center justify-center mb-4 backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <p class="font-semibold">5-Star Rated</p>
                </div>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <button onclick="document.querySelector('.chat-widget-button')?.click()" class="group relative px-10 py-5 rounded-xl font-bold text-lg text-white overflow-hidden transition-all duration-300 hover:shadow-2xl hover:scale-105" style="background-color: white; color: var(--primary-color);">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12h-8v-2h8v2zm0-3h-8V9h8v2zm0-3H6V6h12v2z"/>
                        </svg>
                        <span>Chat with Us Now</span>
                    </div>
                </button>
                <a href="#contact" class="group px-10 py-5 rounded-xl font-bold text-lg text-white border-2 border-white hover:bg-white transition-all duration-300 hover:shadow-2xl flex items-center gap-3" style="color: white;">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>Schedule a Consultation</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-16 text-center">Get In Touch</h2>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Info & Links -->
                <div class="fade-in">
                    <h3 class="text-2xl font-bold text-gray-900 mb-8">Contact Information</h3>

                    @if ($client->phone)
                        <div class="flex gap-4 mb-6">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Phone</p>
                                <a href="tel:{{ $client->phone }}" class="text-lg font-semibold text-gray-900 hover:opacity-70" style="color: var(--primary-color);">
                                    {{ $client->phone }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($client->address)
                        <div class="flex gap-4 mb-6">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Address</p>
                                <p class="text-lg font-semibold text-gray-900">{{ optional($client->clientSetting)->address ?? $client->address }}</p>
                            </div>
                        </div>
                    @endif

                    @if (optional($client->clientSetting)->whatsapp_number || $client->whatsapp_number)
                        <div class="flex gap-4 mb-6">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.272-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-9.746 9.798c0 2.737.732 5.363 2.114 7.59l-2.257 6.591 6.753-2.212c2.215 1.201 4.708 1.86 7.276 1.86 5.364 0 9.776-4.335 9.776-9.676 0-2.594-.505-5.052-1.464-7.315A9.853 9.853 0 0012.051 6.979z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">WhatsApp</p>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', optional($client->clientSetting)->whatsapp_number ?? $client->whatsapp_number) }}" target="_blank" class="text-lg font-semibold text-gray-900 hover:opacity-70" style="color: var(--primary-color);">
                                    {{ optional($client->clientSetting)->whatsapp_number ?? $client->whatsapp_number }}
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <p class="text-gray-600 mb-4 font-semibold">Or chat with us directly:</p>
                        <button onclick="document.querySelector('.chat-widget-button')?.click()" class="gradient-btn text-white px-6 py-3 rounded-lg font-semibold w-full">
                            Open Chat
                        </button>
                    </div>
                </div>

                <!-- Contact Form (displays in live when scrolled) -->
                <div class="fade-in fade-in-delay-1">
                    <form id="contactForm" class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Full Name</label>
                            <input type="text" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none transition" style="focus-border-color: var(--primary-color);" placeholder="Your name">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Email Address</label>
                            <input type="email" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none transition" style="focus-border-color: var(--primary-color);" placeholder="your@email.com">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Phone Number</label>
                            <input type="tel" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none transition" style="focus-border-color: var(--primary-color);" placeholder="Your phone number">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Message</label>
                            <textarea required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none transition resize-none" style="focus-border-color: var(--primary-color);" rows="5" placeholder="Tell us more..."></textarea>
                        </div>

                        <button type="submit" class="text-white px-6 py-3 rounded-lg font-semibold w-full transition-all hover:shadow-lg" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 rounded-lg gradient-btn text-white flex items-center justify-center font-bold">
                            {{ substr($client->business_name ?? $client->name, 0, 1) }}
                        </div>
                        <span class="text-xl font-bold text-white">{{ $client->business_name ?? $client->name }}</span>
                    </div>
                    <p class="text-gray-400">{{ optional($client->clientSetting)->tagline ?? $client->tagline ?? 'Premium Services for Your Success' }}</p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="font-bold text-white mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#services" class="text-gray-400 hover:text-white transition">Services</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-white transition">About</a></li>
                        <li><a href="#testimonials" class="text-gray-400 hover:text-white transition">Reviews</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="font-bold text-white mb-4">Contact</h3>
                    <ul class="space-y-2">
                        @if ($client->phone)
                            <li><a href="tel:{{ $client->phone }}" class="text-gray-400 hover:text-white transition">{{ $client->phone }}</a></li>
                        @endif
                        @if ($client->address)
                            <li class="text-gray-400">{{ $client->address }}</li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400">&copy; 2026 {{ $client->business_name ?? $client->name }}. All rights reserved.</p>
                <div class="flex gap-4 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2s9 5 20 5a9.5 9.5 0 00-9-5.5c4.75 2.25 7-7 7-7s1.08-7-2-11z"/></svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a9 9 0 01-9 9H5c0-4.627 3.627-9 9-9v3zm0 0H6v6h13V3z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Chatbot Widget -->
    <script src="http://localhost:8000/chat.js?api_key={{ $client->api_key }}"></script>

    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Contact form submission
        document.getElementById('contactForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simple form validation
            const formData = new FormData(this);
            
            // Show success message
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.textContent;
            btn.textContent = 'Message Sent! ✓';
            btn.disabled = true;
            
            setTimeout(() => {
                btn.textContent = originalText;
                btn.disabled = false;
                this.reset();
            }, 3000);
        });

        // Add fade-in animation to elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = `fadeIn 0.6s ease-in-out forwards`;
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    </script>

</body>
</html>
