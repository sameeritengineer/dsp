<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $doctor->doctor_name }} | Premium Care</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Cormorant Garamond', 'serif']
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --primary: {{ optional($client->clientSetting)->primary_color ?? '#0B7285' }};
            --secondary: {{ optional($client->clientSetting)->secondary_color ?? '#0E7490' }};
            --button: {{ optional($client->clientSetting)->button_color ?? optional($client->clientSetting)->primary_color ?? '#0B7285' }};
            --accent: {{ optional($client->clientSetting)->button_color ?? '#f59e0b' }};
            --ink: #0f172a;
            --muted: #475569;
        }

        html { scroll-behavior: smooth; }

        body {
            background:
                radial-gradient(circle at 5% 8%, color-mix(in srgb, var(--primary) 16%, #fff) 0, transparent 42%),
                radial-gradient(circle at 85% 0, color-mix(in srgb, var(--secondary) 14%, #fff) 0, transparent 36%),
                linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        }

        .brand-gradient { background-image: linear-gradient(125deg, var(--primary), var(--secondary)); }
        .brand-button { background: var(--button); }
        .brand-text { color: var(--primary); }
        .accent-text { color: var(--accent); }
        .tri-gradient { background-image: linear-gradient(125deg, var(--primary) 0%, var(--secondary) 55%, var(--accent) 100%); }

        .utility-bar {
            background: linear-gradient(90deg, #0f172a 0%, color-mix(in srgb, var(--primary) 32%, #0f172a) 100%);
            color: #e2e8f0;
        }

        .authority-line {
            border-left: 3px solid var(--accent);
            padding-left: 12px;
        }

        .glass {
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.32);
            backdrop-filter: blur(14px);
        }

        .premium-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 40px -30px rgba(15, 23, 42, 0.6);
        }

        .ring-accent {
            box-shadow: 0 0 0 1px color-mix(in srgb, var(--primary) 20%, #e2e8f0), 0 8px 30px -24px rgba(15, 23, 42, 0.5);
        }

        .choose-us-shell {
            border: 1px solid #e2e8f0;
            background: linear-gradient(180deg, #eef2f8 0%, #eef2f8 58%, #ffffff 58%, #ffffff 100%);
            overflow: hidden;
        }

        .choose-us-title-faint {
            color: color-mix(in srgb, var(--primary) 7%, #ffffff);
            letter-spacing: 0.08em;
        }

        .choose-us-art {
            width: 100%;
            max-width: 350px;
            margin-left: auto;
            border-radius: 1.5rem;
            border: 1px solid #dbe4ef;
            box-shadow: 0 28px 55px -40px rgba(15, 23, 42, 0.75);
        }

        .choose-us-card {
            border: 1px solid #d8e1eb;
            background: #ffffff;
            box-shadow: 0 18px 40px -36px rgba(15, 23, 42, 0.75);
        }

        .choose-us-icon {
            width: 46px;
            height: 46px;
            border-radius: 0.9rem;
            border: 1px solid color-mix(in srgb, var(--accent) 55%, #ffffff);
            color: var(--accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
        }

        .stagger {
            opacity: 0;
            transform: translateY(18px);
            animation: rise 700ms ease forwards;
        }

        .stagger:nth-child(2) { animation-delay: 120ms; }
        .stagger:nth-child(3) { animation-delay: 240ms; }
        .stagger:nth-child(4) { animation-delay: 360ms; }
        .stagger:nth-child(5) { animation-delay: 480ms; }

        @keyframes rise {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 260ms ease;
        }

        .faq-item.active .faq-answer { max-height: 400px; }
        .faq-item.active .faq-icon { transform: rotate(45deg); }

        .action-dock {
            position: fixed;
            left: 50%;
            bottom: 12px;
            transform: translateX(-50%);
            z-index: 60;
        }

        .chatbot-float {
            position: fixed;
            right: 18px;
            bottom: 84px;
            z-index: 60;
            animation: pulse 2.2s infinite;
        }

        .hero-image-shell {
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem;
            min-height: 460px;
            border: 1px solid rgba(255,255,255,.35);
            box-shadow: 0 35px 65px -40px rgba(15,23,42,.85);
        }

        .hero-image-shell img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-image-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(2,6,23,0.06), rgba(2,6,23,0.55));
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 color-mix(in srgb, var(--button) 50%, transparent); }
            70% { box-shadow: 0 0 0 18px color-mix(in srgb, var(--button) 0%, transparent); }
            100% { box-shadow: 0 0 0 0 color-mix(in srgb, var(--button) 0%, transparent); }
        }

        @media (min-width: 1024px) {
            .action-dock {
                left: auto;
                right: 18px;
                bottom: 18px;
                transform: none;
            }
        }
    </style>
</head>
<body class="text-slate-800 antialiased">
@php
    $setting = optional($client->clientSetting);
    $templateSetting = optional($client->doctorTemplateSetting);
    $address = $setting->address;
    $phone = $setting->phone;
    $email = $setting->clinic_email ?? $client->email;
    $whatsapp = $setting->whatsapp_number;
    $heroTitle = $setting->hero_title ?? $doctor->doctor_name;
    $heroSubtitle = $setting->hero_subtitle ?? ($doctor->bio ?? 'Personalized healthcare with premium comfort and trusted outcomes.');
    $ctaText = $setting->cta_text ?? 'Book Appointment';
    $tagline = $setting->tagline;
    $faqItems = isset($faqs) ? $faqs : collect();
    $testimonialItems = isset($testimonials) ? $testimonials : collect();
    $teamHeading = $templateSetting->team_heading ?? 'Our Team';
    $firstOpenTiming = $clinicTimings->firstWhere('is_open', true);
    $timingSummary = $firstOpenTiming ? ($firstOpenTiming->day . ' ' . $firstOpenTiming->getHoursString()) : 'Check clinic timings';
@endphp

    <div class="utility-bar">
        <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <p class="font-semibold uppercase tracking-[0.12em]">Chairman Level Care | Advanced Clinical Expertise</p>
            <div class="flex items-center gap-4">
                @if($phone)
                    <a href="tel:{{ $phone }}" class="font-semibold text-white">Appointment: {{ $phone }}</a>
                @endif
                @if($email)
                    <a href="mailto:{{ $email }}" class="text-slate-200">{{ $email }}</a>
                @endif
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/80 backdrop-blur-xl">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">Premium Signature</p>
                <h1 class="text-xl font-bold brand-text">{{ $client->business_name ?? $doctor->clinic_name ?? 'Clinic' }}</h1>
            </div>
            <nav class="hidden items-center gap-7 text-sm font-semibold text-slate-600 md:flex">
                <a href="#about" class="hover:text-slate-900">About</a>
                <a href="#services" class="hover:text-slate-900">Services</a>
                <a href="#timings" class="hover:text-slate-900">Timings</a>
                <a href="#team" class="hover:text-slate-900">Team</a>
                <a href="#testimonials" class="hover:text-slate-900">Testimonials</a>
                <a href="#appointment" class="hover:text-slate-900">Appointment</a>
                <a href="#faq" class="hover:text-slate-900">FAQ</a>
                <a href="#contact" class="hover:text-slate-900">Contact</a>
            </nav>
        </div>
        <div class="border-t border-slate-200 bg-white md:hidden">
            <div class="mx-auto grid w-full max-w-7xl grid-cols-3 gap-2 px-4 py-3 text-xs font-semibold text-slate-600 sm:px-6">
                <a href="#about" class="rounded-lg bg-slate-50 px-2 py-2 text-center">About</a>
                <a href="#services" class="rounded-lg bg-slate-50 px-2 py-2 text-center">Services</a>
                <a href="#timings" class="rounded-lg bg-slate-50 px-2 py-2 text-center">Timings</a>
                <a href="#team" class="rounded-lg bg-slate-50 px-2 py-2 text-center">Team</a>
                <a href="#testimonials" class="rounded-lg bg-slate-50 px-2 py-2 text-center">Testimonials</a>
                <a href="#appointment" class="rounded-lg bg-slate-50 px-2 py-2 text-center">Appointment</a>
                <a href="#faq" class="rounded-lg bg-slate-50 px-2 py-2 text-center">FAQ</a>
                <a href="#contact" class="rounded-lg bg-slate-50 px-2 py-2 text-center">Contact</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=2000&q=80" alt="Hero background" class="absolute inset-0 h-full w-full object-cover opacity-35">
        <div class="absolute inset-0 tri-gradient opacity-90"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_10%_20%,rgba(255,255,255,.26),transparent_45%),radial-gradient(circle_at_90%_0%,rgba(255,255,255,.16),transparent_40%)]"></div>
        <div class="relative mx-auto grid w-full max-w-7xl gap-8 px-4 py-16 sm:px-6 lg:grid-cols-[1.15fr_0.85fr] lg:px-8 lg:py-20">
            <div class="text-white">
                <p class="stagger inline-flex rounded-full border border-white/40 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider">{{ $doctor->specialization ?? 'Specialist Care' }}</p>
                <h2 class="stagger mt-4 font-display text-5xl leading-tight sm:text-6xl">{{ $heroTitle }}</h2>
                <p class="stagger authority-line mt-4 max-w-2xl text-sm font-semibold uppercase tracking-[0.14em] text-white/90">{{ $doctor->qualification ?? 'Senior Specialist' }} | {{ $doctor->experience }}+ Years Experience</p>
                <p class="stagger mt-5 max-w-2xl text-base leading-8 text-white/90 sm:text-lg">{{ $heroSubtitle }}</p>
                @if(!empty($doctor->bio) && ($doctor->bio !== optional($client->clientSetting)->hero_subtitle))
                    <p class="mt-3 text-sm text-white/80">{{ $doctor->bio }}</p>
                @endif
                @if($tagline)
                    <p class="stagger mt-3 text-xs font-semibold uppercase tracking-[0.2em] text-white/80">{{ $tagline }}</p>
                @endif
                <div class="stagger mt-8 flex flex-wrap gap-3">
                    <a href="#appointment" class="rounded-xl px-5 py-3 text-sm font-bold text-white shadow-xl transition hover:opacity-95 brand-button">{{ $ctaText }}</a>
                    @if($whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="rounded-xl border border-white/45 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">WhatsApp Concierge</a>
                    @endif
                </div>
                <div class="stagger mt-8 grid max-w-2xl gap-3 sm:grid-cols-3">
                    <div class="glass rounded-xl p-3">
                        <p class="text-xs uppercase tracking-wider text-white/70">Experience</p>
                        <p class="mt-1 text-xl font-bold">{{ $doctor->experience }}+ Years</p>
                    </div>
                    <div class="glass rounded-xl p-3">
                        <p class="text-xs uppercase tracking-wider text-white/70">Advanced Care</p>
                        <p class="mt-1 text-xl font-bold">Minimally Invasive</p>
                    </div>
                    <div class="glass rounded-xl p-3">
                        <p class="text-xs uppercase tracking-wider text-white/70">Trusted Outcomes</p>
                        <p class="mt-1 text-sm font-bold">Evidence Based Plans</p>
                    </div>
                </div>
            </div>
            <div class="premium-card rounded-3xl p-6 text-slate-900 ring-accent">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Doctor Intro</p>
                <div class="mt-4 flex items-center gap-4">
                    <div class="h-24 w-24 overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                        @if($doctor->profile_image)
                            <img src="{{ asset('storage/' . $doctor->profile_image) }}" alt="{{ $doctor->doctor_name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-3xl font-bold brand-text">Dr</div>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-2xl font-extrabold text-slate-900">{{ $doctor->doctor_name }}</h3>
                        <p class="text-sm text-slate-600">{{ $doctor->qualification ?? 'Consultant' }}</p>
                    </div>
                </div>
                <div class="mt-6 space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3"><span class="text-slate-500">Specialization</span><span class="text-right font-bold">{{ $doctor->specialization ?? 'General Practice' }}</span></div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3"><span class="text-slate-500">Location</span><span class="text-right font-bold">{{ $address ?? 'Clinic Address' }}</span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Contact</span><span class="text-right font-bold">{{ $phone ?? 'Add phone in settings' }}</span></div>
                </div>
                <a href="#appointment" class="mt-6 inline-flex w-full items-center justify-center rounded-xl px-4 py-3 text-sm font-bold text-white brand-button">Priority Booking</a>
            </div>
        </div>
    </section>

    <section class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto grid w-full max-w-7xl gap-4 md:grid-cols-3">
            <article class="premium-card rounded-2xl p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] accent-text">Unmatched Experience</p>
                <h3 class="mt-2 text-xl font-bold text-slate-900">{{ $doctor->experience }}+ Years in Clinical Practice</h3>
                <p class="mt-2 text-sm leading-7 text-slate-600">A long track record of handling complex patient cases with consistent follow-through.</p>
            </article>
            <article class="premium-card rounded-2xl p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] accent-text">Global Techniques</p>
                <h3 class="mt-2 text-xl font-bold text-slate-900">Modern Procedures and Current Protocols</h3>
                <p class="mt-2 text-sm leading-7 text-slate-600">Modern care pathways, focused on precision, safety, and better patient comfort.</p>
            </article>
            <article class="premium-card rounded-2xl p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] accent-text">Patient-First Outcomes</p>
                <h3 class="mt-2 text-xl font-bold text-slate-900">Clear Guidance from First Visit</h3>
                <p class="mt-2 text-sm leading-7 text-slate-600">Detailed consultation, practical planning, and transparent communication at every step.</p>
            </article>
        </div>
    </section>

    <!-- Quick Info Strip -->
    <section class="pt-8">
        <div class="mx-auto grid w-full max-w-7xl gap-4 px-4 sm:px-6 lg:grid-cols-4 lg:px-8">
            <div class="premium-card rounded-2xl p-4"><p class="text-xs uppercase tracking-wider text-slate-500">Qualification</p><p class="mt-1 text-lg font-extrabold text-slate-900">{{ $doctor->qualification ?? '-' }}</p></div>
            <div class="premium-card rounded-2xl p-4"><p class="text-xs uppercase tracking-wider text-slate-500">Available</p><p class="mt-1 text-lg font-extrabold text-slate-900">{{ $timingSummary }}</p></div>
            <div class="premium-card rounded-2xl p-4"><p class="text-xs uppercase tracking-wider text-slate-500">Consult Type</p><p class="mt-1 text-lg font-extrabold text-slate-900">In-Person / Follow-up</p></div>
            <div class="premium-card rounded-2xl p-4"><p class="text-xs uppercase tracking-wider text-slate-500">Support</p><p class="mt-1 text-lg font-extrabold text-slate-900">Call + WhatsApp</p></div>
        </div>
    </section>

    <main class="mx-auto w-full max-w-7xl space-y-16 px-4 py-14 sm:px-6 lg:px-8">
        <!-- About + Specializations -->
        <section id="about" class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <article class="premium-card rounded-3xl p-8">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">About Doctor</h3>
                <h2 class="mt-2 font-display text-5xl leading-tight text-slate-900">{{ $doctor->doctor_name }}</h2>
                <p class="mt-5 text-sm leading-8 text-slate-600">{{ $doctor->about ?? $doctor->bio ?? 'Doctor profile details will be updated soon.' }}</p>
            </article>
            <article class="premium-card rounded-3xl p-8">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Specializations / Expertise</h3>
                <ul class="mt-5 space-y-3 text-sm text-slate-700">
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-3">{{ $doctor->specialization ?? 'General Practice' }}</li>
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-3">Preventive diagnostics and proactive health planning</li>
                    <li class="rounded-xl border border-slate-200 bg-slate-50 p-3">Chronic care continuity with periodic review protocols</li>
                </ul>
            </article>
        </section>

        <!-- Services / Treatments -->
        <section id="services">
            <div class="mb-6 flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Services / Treatments</h3>
                    <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Comprehensive Care Portfolio</h2>
                </div>
                <a href="#appointment" class="rounded-lg px-4 py-2 text-xs font-bold text-white brand-button">Book a Service</a>
            </div>
            @if($services->count() > 0)
                <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($services as $service)
                        <article class="premium-card relative overflow-hidden rounded-2xl p-6 transition hover:-translate-y-1">
                            <div class="absolute inset-x-0 top-0 h-1 brand-gradient"></div>
                            <h3 class="text-xl font-bold brand-text">{{ $service->title }}</h3>
                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $service->description ?? 'Personalized treatment plan available during consultation.' }}</p>
                            <div class="mt-5 flex items-center justify-between text-sm">
                                <span class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">{{ $service->duration ? $service->duration . ' mins' : 'Flexible' }}</span>
                                <span class="font-bold text-slate-900">{{ $service->price ? $service->getFormattedPrice() : 'On Request' }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="premium-card rounded-2xl border-dashed p-6 text-sm text-slate-500">No services added yet.</p>
            @endif
        </section>

        <!-- Premium Visual Highlights -->
        <section class="premium-card rounded-3xl p-8">
            <div class="mb-5">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Premium Visual Experience</h3>
                <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Comfort, Care, and Confidence</h2>
            </div>
            <div class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
                <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1400&q=80" alt="Modern clinic interior" class="h-72 w-full rounded-2xl object-cover">
                <div class="grid gap-4">
                    <img src="https://images.unsplash.com/photo-1581056771107-24ca5f033842?auto=format&fit=crop&w=1000&q=80" alt="Doctor consultation" class="h-34 w-full rounded-2xl object-cover">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1000&q=80" alt="Medical technology" class="h-34 w-full rounded-2xl object-cover">
                </div>
            </div>
        </section>

        <section id="team" class="premium-card rounded-3xl p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] brand-text">{{ $teamHeading }}</p>
            <h3 class="mt-2 text-3xl font-extrabold text-slate-900">Meet Our Team</h3>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @if(isset($teamMembers) && $teamMembers->count() > 0)
                    @foreach($teamMembers as $member)
                        <article class="premium-card rounded-2xl p-5 ring-accent">
                            @if($member->image)
                                <div class="mb-4 overflow-hidden rounded-xl">
                                    <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}" class="h-40 w-full object-cover">
                                </div>
                            @endif
                            <h4 class="text-lg font-bold text-slate-900">{{ $member->name }}</h4>
                            <p class="mt-1 text-sm font-semibold brand-text">{{ $member->role }}</p>
                            @if($member->bio)
                                <p class="mt-3 text-sm leading-7 text-slate-600">{{ \Illuminate\Support\Str::limit($member->bio, 140) }}</p>
                            @endif
                        </article>
                    @endforeach
                @else
                    <article class="premium-card rounded-2xl p-6"><p class="text-sm text-slate-500">No team members added yet.</p></article>
                @endif
            </div>
        </section>

        @include('doctor.partials.appointment-section', [
            'client' => $client,
            'ctaText' => $ctaText,
            'formKey' => 'appt-premium'
        ])

        <!-- Clinic Timings -->
        <section id="timings" class="premium-card rounded-3xl p-8">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Clinic Timings</h3>
            @if($clinicTimings->count() > 0)
                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($clinicTimings as $timing)
                        <div class="ring-accent rounded-xl bg-white p-4">
                            <p class="font-semibold text-slate-900">{{ $timing->day }}</p>
                            @if($timing->is_open)
                                <p class="mt-1 text-sm font-semibold brand-text">{{ $timing->getHoursString() }}</p>
                            @else
                                <p class="mt-1 text-sm font-semibold text-rose-600">Closed</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-4 text-sm text-slate-500">Timings not configured yet.</p>
            @endif
        </section>

        <!-- Emergency Call Banner -->
        <section class="relative overflow-hidden rounded-3xl border border-rose-200 bg-rose-50 p-6">
            <div class="absolute inset-y-0 right-0 w-44 bg-gradient-to-l from-rose-100/80 to-transparent"></div>
            <div class="relative flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Emergency Support</p>
                    <h3 class="mt-1 text-2xl font-extrabold text-rose-900">Need Urgent Medical Help?</h3>
                    <p class="mt-1 text-sm text-rose-800">Call immediately for emergency triage guidance and first-response instructions.</p>
                </div>
                @if($phone)
                    <a href="tel:{{ $phone }}" class="rounded-xl bg-rose-600 px-5 py-3 text-sm font-bold text-white shadow">Call {{ $phone }}</a>
                @else
                    <span class="rounded-xl bg-rose-200 px-5 py-3 text-sm font-bold text-rose-900">Emergency line not configured</span>
                @endif
            </div>
        </section>

        <!-- Testimonials / Patient Reviews -->
        <section id="testimonials">
            <div class="mb-5">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Testimonials / Patient Reviews</h3>
                <h2 class="mt-1 text-3xl font-extrabold text-slate-900">What Patients Value Most</h2>
            </div>

            @php $testimonialItems = isset($testimonials) ? $testimonials : collect(); @endphp

            <div class="testimonials-slider relative rounded-3xl bg-white border border-slate-200 p-6">
                <div class="slides overflow-hidden">
                    <div class="slides-track" style="display:flex;transition:transform .4s ease;">
                        @if($testimonialItems->count() > 0)
                            @foreach($testimonialItems as $t)
                                <div class="slide" style="min-width:100%;padding-right:20px;box-sizing:border-box;">
                                    <div class="mb-3 flex items-center gap-3">
                                        @if($t->image)
                                            <img src="{{ asset('storage/' . $t->image) }}" alt="avatar" class="h-10 w-10 rounded-full object-cover">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=120&q=80" alt="avatar" class="h-10 w-10 rounded-full object-cover">
                                        @endif
                                        <p class="text-xs font-semibold uppercase tracking-wider accent-text">5 Star Trusted</p>
                                    </div>
                                    <p class="mt-3 text-sm leading-7 text-slate-600">"{{ $t->title }}"</p>
                                    <p class="mt-4 text-sm font-semibold text-slate-900">{{ $t->description ?? 'Patient' }}</p>
                                </div>
                            @endforeach
                        @else
                            <div class="slide" style="min-width:100%">
                                <div class="mb-3 flex items-center gap-3"><img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=120&q=80" alt="Patient avatar" class="h-10 w-10 rounded-full object-cover"><p class="text-xs font-semibold uppercase tracking-wider accent-text">5 Star Trusted</p></div>
                                <p class="text-sm leading-7 text-slate-600">"The consultation was detailed and the care plan was clear and practical."</p>
                                <p class="mt-4 text-sm font-semibold text-slate-900">Aarohi Sharma</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <button id="testimonial-prev-2" class="rounded-lg px-3 py-2" style="background:var(--button);color:white;">‹</button>
                    <button id="testimonial-next-2" class="rounded-lg px-3 py-2" style="background:var(--button);color:white;">›</button>
                </div>
            </div>

            <script>
                (function(){
                    const track = document.querySelector('#testimonials .slides-track');
                    if (!track) return;
                    const slides = track.children;
                    let index = 0;

                    function update() {
                        const w = track.parentElement.offsetWidth;
                        track.style.transform = `translateX(-${index * w}px)`;
                    }

                    document.getElementById('testimonial-prev-2').addEventListener('click', function(){
                        index = Math.max(0, index - 1);
                        update();
                    });
                    document.getElementById('testimonial-next-2').addEventListener('click', function(){
                        index = Math.min(slides.length - 1, index + 1);
                        update();
                    });

                    window.addEventListener('resize', update);
                    setInterval(function(){
                        index = (index + 1) % slides.length;
                        update();
                    }, 6000);
                })();
            </script>
        </section>

        <!-- FAQ Section (Accordion) -->
        <section id="faq" class="premium-card rounded-3xl p-8">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">FAQ Section</h3>
            <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Common Questions</h2>
            <div class="mt-6 space-y-3">
                @forelse($faqItems as $faq)
                    <article class="faq-item overflow-hidden rounded-xl border border-slate-200 bg-white">
                        <button type="button" class="faq-toggle flex w-full items-center justify-between bg-slate-50 px-4 py-3 text-left font-semibold text-slate-800">
                            <span>{{ $faq->question ?? $faq->title }}</span>
                            <span class="faq-icon text-xl font-bold brand-text transition">+</span>
                        </button>
                        <div class="faq-answer px-4 text-sm leading-7 text-slate-600">
                            <div class="pb-4 pt-1">{{ $faq->answer ?? $faq->description ?? 'Answer will be updated soon.' }}</div>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">No FAQs available yet.</p>
                @endforelse
            </div>
        </section>

        <!-- Gallery (Clinic Photos) -->
        <section id="gallery" class="premium-card rounded-3xl p-8">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Gallery (Clinic Photos)</h3>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&w=900&q=80" alt="Clinic lobby" class="h-60 w-full rounded-2xl object-cover">
                <img src="https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&fit=crop&w=900&q=80" alt="Consultation" class="h-48 w-full rounded-2xl object-cover">
                <img src="https://images.unsplash.com/photo-1666214280391-8ff5bd3c0bf0?auto=format&fit=crop&w=900&q=80" alt="Treatment room" class="h-48 w-full rounded-2xl object-cover">
                <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=900&q=80" alt="Care equipment" class="h-60 w-full rounded-2xl object-cover">
            </div>
        </section>

        <!-- Before / After -->
        <section class="premium-card rounded-3xl p-8">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Before / After</h3>
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Before</p>
                    <img src="https://images.unsplash.com/photo-1612277795421-9bc7706a4a41?auto=format&fit=crop&w=1200&q=80" alt="Before care" class="h-56 w-full rounded-2xl object-cover">
                </div>
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">After</p>
                    <img src="https://images.unsplash.com/photo-1631815589968-fdb09a223b1e?auto=format&fit=crop&w=1200&q=80" alt="After care" class="h-56 w-full rounded-2xl object-cover">
                </div>
            </div>
        </section>

        <!-- Team Members -->
        <section class="premium-card rounded-3xl p-8">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Team Members</h3>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <article class="ring-accent rounded-xl bg-white p-4"><p class="font-bold text-slate-900">{{ $doctor->doctor_name }}</p><p class="text-sm text-slate-600">Lead Consultant</p></article>
                <article class="ring-accent rounded-xl bg-white p-4"><p class="font-bold text-slate-900">Nursing Team</p><p class="text-sm text-slate-600">Patient care and follow-up</p></article>
                <article class="ring-accent rounded-xl bg-white p-4"><p class="font-bold text-slate-900">Diagnostics</p><p class="text-sm text-slate-600">Lab and reports support</p></article>
                <article class="ring-accent rounded-xl bg-white p-4"><p class="font-bold text-slate-900">Front Desk</p><p class="text-sm text-slate-600">Appointments and coordination</p></article>
            </div>
        </section>

        <!-- Insurance / Payment Info -->
        <section class="premium-card rounded-3xl p-8">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Insurance / Payment Info</h3>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div class="ring-accent rounded-xl bg-white p-4 text-sm">Accepted: cash, card, UPI and online transfer methods.</div>
                <div class="ring-accent rounded-xl bg-white p-4 text-sm">Insurance assistance available for eligible plans. Contact front desk for verification.</div>
            </div>
        </section>

        <!-- Health Tips / Blog Section -->
        <section class="premium-card rounded-3xl p-8">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Health Tips / Blog Section</h3>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                <article class="ring-accent rounded-xl bg-white p-4"><h4 class="font-bold text-slate-900">Preventive Screenings</h4><p class="mt-2 text-sm text-slate-600">How regular screening lowers long-term risks through early detection.</p></article>
                <article class="ring-accent rounded-xl bg-white p-4"><h4 class="font-bold text-slate-900">Nutrition Basics</h4><p class="mt-2 text-sm text-slate-600">Simple daily improvements for metabolic and cardiovascular wellness.</p></article>
                <article class="ring-accent rounded-xl bg-white p-4"><h4 class="font-bold text-slate-900">Stress and Sleep</h4><p class="mt-2 text-sm text-slate-600">Practical routines that improve recovery and overall quality of life.</p></article>
            </div>
        </section>

        <!-- Trust Badges / Certifications -->
        <section class="premium-card rounded-3xl p-8">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Trust Badges / Certifications</h3>
            <div class="mt-5 flex flex-wrap gap-3 text-sm">
                <span class="rounded-full border border-slate-300 bg-slate-50 px-4 py-2 font-semibold text-slate-700">Licensed Practice</span>
                <span class="rounded-full border border-slate-300 bg-slate-50 px-4 py-2 font-semibold text-slate-700">Verified Specialist</span>
                <span class="rounded-full border border-slate-300 bg-slate-50 px-4 py-2 font-semibold text-slate-700">Hygiene Protocol Compliant</span>
                <span class="rounded-full border border-slate-300 bg-slate-50 px-4 py-2 font-semibold text-slate-700">Patient Safety Focused</span>
            </div>
        </section>

        <!-- Contact Section (Map + Phone + Address) -->
        <section id="contact" class="grid gap-6 lg:grid-cols-2">
            <article class="premium-card rounded-3xl p-8">
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Contact Section</h3>
                <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Map + Phone + Address</h2>
                <dl class="mt-6 space-y-4 text-sm">
                    <div><dt class="text-slate-500">Clinic Name</dt><dd class="font-semibold text-slate-900">{{ $doctor->clinic_name ?? $client->business_name ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Address</dt><dd class="font-semibold text-slate-900">{{ $address ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Phone</dt><dd class="font-semibold text-slate-900">{{ $phone ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Email</dt><dd class="font-semibold text-slate-900">{{ $email ?? '-' }}</dd></div>
                </dl>
            </article>
            <article class="premium-card overflow-hidden rounded-3xl p-3">
                @if($address)
                    <iframe class="h-[420px] w-full rounded-2xl" src="https://maps.google.com/maps?q={{ urlencode($address) }}&output=embed" loading="lazy" allowfullscreen></iframe>
                @else
                    <div class="flex h-[420px] items-center justify-center rounded-2xl bg-slate-100 text-sm text-slate-500">Add address in settings to show map.</div>
                @endif
            </article>
        </section>
    </main>

    <!-- Sticky Action Buttons -->
    <div class="action-dock">
        <div class="flex items-center gap-2 rounded-full border border-slate-200 bg-white p-2 shadow-2xl">
            @if($phone)
                <a href="tel:{{ $phone }}" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-bold text-white">Call</a>
            @endif
            @if($whatsapp)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="rounded-full bg-emerald-500 px-4 py-2 text-xs font-bold text-white">WhatsApp</a>
            @endif
            <a href="#appointment" class="rounded-full px-4 py-2 text-xs font-bold text-white brand-button">Book</a>
        </div>
    </div>

    <!-- Chatbot Button -->
    <a href="{{ url('/client/' . $client->api_key) }}" class="chatbot-float inline-flex h-12 w-12 items-center justify-center rounded-full text-xs font-bold text-white brand-button" title="Open chatbot">Chat</a>

    <footer class="border-t border-slate-200 bg-white py-8">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-3 px-4 text-sm text-slate-500 sm:px-6 lg:flex-row lg:px-8">
            <p>&copy; {{ date('Y') }} {{ $client->business_name ?? $doctor->clinic_name ?? $doctor->doctor_name }}. All rights reserved.</p>
            <p class="font-semibold capitalize text-slate-700">Theme: {{ $setting->theme ?? 'premium' }}</p>
        </div>
    </footer>

    <script>
        (function () {
            const header = document.querySelector('header.sticky');

            function scrollToAnchor(hash) {
                const target = document.querySelector(hash);
                if (!target) {
                    return;
                }

                const headerHeight = header ? header.getBoundingClientRect().height : 0;
                const top = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 8;

                window.scrollTo({
                    top: Math.max(0, top),
                    behavior: 'smooth'
                });
            }

            document.querySelectorAll('a[href^="#"]').forEach(function (link) {
                link.addEventListener('click', function (event) {
                    const hash = link.getAttribute('href');
                    if (!hash || hash === '#') {
                        return;
                    }

                    const target = document.querySelector(hash);
                    if (!target) {
                        return;
                    }

                    event.preventDefault();
                    scrollToAnchor(hash);
                    history.replaceState(null, '', hash);
                });
            });

            document.querySelectorAll('.faq-toggle').forEach((btn) => {
                btn.addEventListener('click', () => {
                    btn.closest('.faq-item')?.classList.toggle('active');
                });
            });
        })();
    </script>
</body>
</html>
