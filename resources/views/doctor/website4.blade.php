<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $doctor->doctor_name }} | Website 4</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Outfit', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --c1: {{ optional($client->clientSetting)->primary_color ?? '#0f766e' }};
            --c2: {{ optional($client->clientSetting)->secondary_color ?? '#14b8a6' }};
            --c3: {{ optional($client->clientSetting)->button_color ?? '#f97316' }};
            --line: #d8e2ee;
            --ink: #0f172a;
            --muted: #475569;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            color: var(--ink);
            background: #f3f4f6;
            overflow-x: hidden;
        }

        .top-band {
            background: linear-gradient(92deg, var(--c1) 0%, var(--c2) 58%, var(--c3) 100%);
        }

        .hero {
            position: relative;
            isolation: isolate;
            min-height: 75vh;
            display: flex;
            align-items: center;
            overflow: hidden;
            border-bottom: 1px solid var(--line);
        }

        .hero-media {
            position: absolute;
            inset: 0;
            z-index: -2;
        }

        .hero-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: -1;
            background:
                linear-gradient(105deg, rgba(10, 17, 35, 0.78) 0%, rgba(10, 17, 35, 0.58) 45%, rgba(10, 17, 35, 0.42) 100%),
                linear-gradient(135deg, color-mix(in srgb, var(--c1) 45%, transparent), transparent 62%);
        }

        .hero-pill {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(6px);
        }

        .info-strip {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(6px);
        }

        .section-title {
            font-family: 'Outfit', sans-serif;
            letter-spacing: 0.01em;
        }

        .section-block {
            position: relative;
            z-index: 0;
            padding: 1.6rem 1rem;
            border-top: 0;
            border-radius: 0;
            --section-bg: #ffffff;
            margin: 0;
        }

        @media (min-width: 1024px) {
            .section-block {
                padding: 2rem 1rem;
            }
        }

        .section-block::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 100vw;
            transform: translateX(-50%);
            background: var(--section-bg);
            z-index: -1;
        }

        main > .section-block:nth-of-type(odd) {
            --section-bg: #ffffff;
        }

        main > .section-block:nth-of-type(even) {
            --section-bg: #f1f5f9;
        }

        .line-card {
            border: 0;
            background: transparent;
        }

        .service-row {
            display: grid;
            grid-template-columns: 2.1rem 1fr auto;
            gap: 1rem;
            padding: 1rem 0;
        }

        .service-index {
            width: 2.1rem;
            height: 2.1rem;
            border-radius: 999px;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
            background: var(--c1);
        }

        .people-grid article,
        .tips-grid article {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .testimonial-shell {
            border-radius: 1.25rem;
            overflow: hidden;
            color: #e2e8f0;
            background: linear-gradient(132deg, #0a1222 0%, #12253d 100%);
        }

        .stats-col {
            border-left: 1px solid rgba(148, 163, 184, 0.32);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.75rem;
        }

        .gallery-grid .tall {
            grid-row: span 2;
            min-height: 17rem;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 260ms ease;
        }

        .faq-item.active .faq-answer {
            max-height: 320px;
        }

        .fab {
            position: fixed;
            right: 16px;
            bottom: 18px;
            z-index: 70;
        }

        @media (max-width: 1024px) {
            .service-row {
                grid-template-columns: 2.1rem 1fr;
            }

            .stats-col {
                border-left: 0;
                border-top: 1px solid rgba(148, 163, 184, 0.32);
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body class="antialiased">
@php
    $setting = optional($client->clientSetting);
    $templateSetting = optional($client->doctorTemplateSetting);
    $address = $setting->address;
    $phone = $setting->phone;
    $email = $setting->clinic_email ?? $client->email;
    $whatsapp = $setting->whatsapp_number;
    $heroTitle = $setting->hero_title ?? $doctor->doctor_name;
    $heroSubtitle = $setting->hero_subtitle ?? ($doctor->bio ?? 'Precision care with compassionate clinical leadership.');
    $ctaText = $setting->cta_text ?? 'Book Priority Slot';
    $faqItems = isset($faqs) ? $faqs : collect();
    $testimonialItems = isset($testimonials) ? $testimonials : collect();
    $gallery = isset($galleryImages) ? $galleryImages : $client->galleryImages()->get();
    $teamItems = isset($teamMembers) ? $teamMembers : collect();

    $todayTiming = $clinicTimings->firstWhere('day', now()->format('l'));
    $isOpenNow = $todayTiming ? $todayTiming->isCurrentlyOpen() : false;
    $serviceRows = isset($services) ? $services->take(6) : collect();
    $aboutLabel = $templateSetting->about_label ?? 'About the Specialist';
    $aboutHeading = $templateSetting->about_heading ?? 'Clinical Profile';
    $servicesLabel = $templateSetting->services_label ?? 'Treatment Menu';
    $servicesHeading = $templateSetting->services_heading ?? 'Services and Procedures';
    $teamHeading = $templateSetting->team_heading ?? 'Team Members';
    $testimonialsLabel = $templateSetting->testimonials_label ?? 'Patient Voices';
    $testimonialsHeading = $templateSetting->testimonials_heading ?? 'Testimonials';
    $timingsHeading = $templateSetting->timings_heading ?? 'Clinic Timings';
    $galleryLabel = $templateSetting->gallery_label ?? 'Gallery';
    $galleryHeading = $templateSetting->gallery_heading ?? 'Clinic Visual Tour';
    $faqLabel = $templateSetting->faq_label ?? 'FAQ';
    $faqHeading = $templateSetting->faq_heading ?? 'Common Questions';
    $contactLabel = $templateSetting->contact_label ?? 'Contact and Location';
    $contactHeading = $templateSetting->contact_heading ?? 'Visit the Clinic';
@endphp

    <div class="top-band text-white">
        <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <div class="font-semibold uppercase tracking-[0.12em]">{{ $client->business_name ?? $doctor->clinic_name ?? 'Clinic' }}</div>
            <div class="flex items-center gap-4">
                @if($phone)
                    <a href="tel:{{ $phone }}" class="font-semibold">+ {{ $phone }}</a>
                @endif
                @if($email)
                    <a href="mailto:{{ $email }}">{{ $email }}</a>
                @endif
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/92 backdrop-blur-lg">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div>
                @if($setting->logo_header)
                    <img src="{{ asset('storage/' . $setting->logo_header) }}" alt="Logo" class="h-10 w-auto rounded-sm" />
                @else
                    <span class="font-display text-2xl font-bold" style="color: var(--c1);">{{ $client->business_name ?? $doctor->clinic_name ?? 'Clinic' }}</span>
                @endif
            </div>
            <nav class="hidden gap-6 text-sm font-semibold text-slate-600 md:flex">
                <a href="#about" class="hover:text-slate-900">About</a>
                <a href="#services" class="hover:text-slate-900">Services</a>
                <a href="#timings" class="hover:text-slate-900">Timings</a>
                <a href="#team" class="hover:text-slate-900">Team</a>
                <a href="#testimonials" class="hover:text-slate-900">Testimonials</a>
                <a href="#appointment" class="hover:text-slate-900">Appointment</a>
                <a href="#faq" class="hover:text-slate-900">FAQ</a>
                <a href="#contact" class="hover:text-slate-900">Contact</a>
            </nav>
            <a href="#appointment" class="rounded-full px-4 py-2 text-sm font-bold text-white" style="background: var(--c3);">{{ $ctaText }}</a>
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

    <section class="hero">
        <div class="hero-media">
            @if($setting->consult_image_1)
                <img src="{{ asset('storage/' . $setting->consult_image_1) }}" alt="Hero image">
            @else
                <img src="https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1800&q=80" alt="Hero image">
            @endif
        </div>
        <div class="hero-overlay"></div>

        <div class="mx-auto w-full max-w-7xl px-4 py-16 text-white sm:px-6 lg:px-8 lg:py-24">
            <p class="hero-pill inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.14em]">{{ $doctor->specialization ?? 'Specialized Care' }}</p>
            <h1 class="mt-5 max-w-4xl font-display text-5xl font-extrabold leading-tight sm:text-6xl">{{ $heroTitle }}</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-100 sm:text-lg">{{ $heroSubtitle }}</p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#appointment" class="rounded-xl px-5 py-3 text-sm font-bold text-white" style="background: var(--c1);">{{ $ctaText }}</a>
                @if($whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="rounded-xl px-5 py-3 text-sm font-bold text-white" style="background: var(--c3);">WhatsApp Desk</a>
                @endif
            </div>

            <div class="info-strip mt-10 grid gap-4 rounded-xl p-4 sm:grid-cols-3 sm:p-5">
                <div>
                    <p class="text-xs uppercase tracking-[0.12em] text-slate-200">Experience</p>
                    <p class="mt-1 text-lg font-bold text-white">{{ $doctor->experience }}+ Years</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.12em] text-slate-200">Status</p>
                    @if($isOpenNow)
                        <p class="mt-1 text-lg font-bold text-emerald-300">Open Now</p>
                    @else
                        <p class="mt-1 text-lg font-bold text-rose-300">Closed</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.12em] text-slate-200">Qualification</p>
                    <p class="mt-1 text-lg font-bold text-white">{{ $doctor->qualification ?? 'Specialist' }}</p>
                </div>
            </div>
        </div>
    </section>

    <main class="mx-auto w-full max-w-7xl space-y-0 px-4 pt-0 sm:px-6 lg:px-8">
        <section id="about" class="section-block grid gap-7 lg:grid-cols-[0.44fr_0.56fr] lg:items-start">
            <div class="overflow-hidden rounded-2xl">
                @if($doctor->profile_image)
                    <img src="{{ asset('storage/' . $doctor->profile_image) }}" alt="{{ $doctor->doctor_name }}" class="h-[340px] w-full object-cover">
                @else
                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=1200&q=80" alt="Doctor profile" class="h-[340px] w-full object-cover">
                @endif
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em]" style="color: var(--c3);">{{ $aboutLabel }}</p>
                <h2 class="section-title mt-2 text-4xl font-bold text-slate-900">{{ $aboutHeading }}</h2>
                <p class="mt-5 text-sm leading-8 text-slate-600">{{ $doctor->about ?? $doctor->bio ?? 'Detailed profile content will be available soon.' }}</p>
                <div class="mt-5 grid gap-3 sm:grid-cols-2 text-sm">
                    <div><span class="text-slate-500">Doctor:</span> <span class="font-semibold text-slate-900">{{ $doctor->doctor_name }}</span></div>
                    <div><span class="text-slate-500">Qualification:</span> <span class="font-semibold text-slate-900">{{ $doctor->qualification ?? '-' }}</span></div>
                    <div><span class="text-slate-500">Experience:</span> <span class="font-semibold text-slate-900">{{ $doctor->experience }}+ Years</span></div>
                    <div><span class="text-slate-500">Clinic:</span> <span class="font-semibold text-slate-900">{{ $doctor->clinic_name ?? $client->business_name ?? '-' }}</span></div>
                </div>
            </div>
        </section>

        <section id="services" class="section-block">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em]" style="color: var(--c3);">{{ $servicesLabel }}</p>
                    <h2 class="section-title mt-1 text-3xl font-extrabold text-slate-900">{{ $servicesHeading }}</h2>
                </div>
                <a href="#appointment" class="rounded-lg px-4 py-2 text-sm font-bold text-white" style="background: var(--c1);">Request Consultation</a>
            </div>

            <div class="line-card px-2 sm:px-4">
                @if($serviceRows->count() > 0)
                    @foreach($serviceRows as $idx => $service)
                        <article class="service-row">
                            <span class="service-index">{{ $idx + 1 }}</span>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">{{ $service->title }}</h3>
                                <p class="mt-1 text-sm leading-7 text-slate-600">{{ $service->description ?? 'Personalized treatment details available during consultation.' }}</p>
                            </div>
                            <div class="text-left sm:text-right">
                                <p class="text-sm font-semibold text-slate-700">{{ $service->duration ? $service->duration . ' mins' : 'Flexible' }}</p>
                                <p class="text-sm font-bold" style="color: var(--c1);">{{ $service->price ? $service->getFormattedPrice() : 'On Request' }}</p>
                            </div>
                        </article>
                    @endforeach
                @else
                    <p class="py-4 text-sm text-slate-500">No services added yet.</p>
                @endif
            </div>
        </section>

        @include('doctor.partials.appointment-section', [
            'client' => $client,
            'ctaText' => $ctaText,
            'formKey' => 'appt-clinical'
        ])

        <section id="team" class="section-block">
            <p class="text-xs font-semibold uppercase tracking-[0.16em]" style="color: var(--c3);">{{ $teamHeading }}</p>
            <div class="people-grid mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @if($teamItems->count() > 0)
                    @foreach($teamItems as $member)
                        <article>
                            <div class="mb-4 overflow-hidden rounded-xl">
                                @if($member->image)
                                    <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}" class="w-full object-cover">
                                @else
                                    <img src="https://images.unsplash.com/photo-1594824475317-d3cb7b91df0f?auto=format&fit=crop&w=700&q=80" alt="Team member" class="h-40 w-full object-cover">
                                @endif
                            </div>
                            <h3 class="text-lg font-bold text-slate-900">{{ $member->name }}</h3>
                            <p class="mt-1 text-sm font-semibold" style="color: var(--c1);">{{ $member->role }}</p>
                            @if($member->bio)
                                <p class="mt-2 text-sm leading-7 text-slate-600">{{ \Illuminate\Support\Str::limit($member->bio, 120) }}</p>
                            @endif
                        </article>
                    @endforeach
                @else
                    <article><p class="text-sm text-slate-500">No team members added yet.</p></article>
                @endif
            </div>
        </section>

                <section id="testimonials" class="section-block">
            <div class="mb-5">
                <p class="text-xs font-semibold uppercase tracking-[0.16em]" style="color: var(--c3);">{{ $testimonialsLabel }}</p>
                <h2 class="section-title mt-1 text-3xl font-extrabold text-slate-900">{{ $testimonialsHeading }}</h2>
            </div>

            <div class="testimonial-shell grid lg:grid-cols-[1fr_320px]">
                <div class="p-7">
                    <div class="overflow-hidden">
                        <div class="testimonial-track flex transition-transform duration-500 ease-out">
                            @if($testimonialItems->count() > 0)
                                @foreach($testimonialItems as $item)
                                    <article class="min-w-full pr-2">
                                        <p class="text-sm leading-8 text-slate-200">"{{ $item->title }}"</p>
                                        <div class="mt-5 flex items-center gap-3">
                                            @if($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->description }}" class="h-12 w-12 rounded-full object-cover">
                                            @endif
                                            <div>
                                                <p class="font-bold text-white">{{ $item->description ?? 'Patient' }}</p>
                                                @if($item->role)
                                                    <p class="text-xs uppercase tracking-[0.14em] text-slate-300">{{ $item->role }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            @else
                                <article class="min-w-full pr-2">
                                    <p class="text-sm leading-8 text-slate-200">"Professional consultation with clear communication and practical follow-up."</p>
                                    <p class="mt-5 font-bold text-white">Patient Review</p>
                                </article>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 flex items-center gap-3">
                        <button id="t-prev" class="rounded-full border border-slate-500 px-4 py-2 text-sm font-bold text-slate-200">Prev</button>
                        <button id="t-next" class="rounded-full px-4 py-2 text-sm font-bold text-white" style="background: var(--c3);">Next</button>
                    </div>
                </div>

                <div class="stats-col grid grid-cols-3 gap-0 p-7 lg:grid-cols-1">
                    <div class="pb-4 lg:pb-7"><p class="text-3xl font-extrabold text-white">2050+</p><p class="text-xs uppercase tracking-[0.16em] text-slate-300">Satisfied Patients</p></div>
                    <div class="pb-4 lg:pb-7"><p class="text-3xl font-extrabold text-white">15+</p><p class="text-xs uppercase tracking-[0.16em] text-slate-300">Health Sections</p></div>
                    <div><p class="text-3xl font-extrabold text-white">45+</p><p class="text-xs uppercase tracking-[0.16em] text-slate-300">Awards Won</p></div>
                </div>
            </div>
        </section>

        <section id="timings" class="section-block">
            <p class="text-xs font-semibold uppercase tracking-[0.16em]" style="color: var(--c3);">{{ $timingsHeading }}</p>
            @if($clinicTimings->count() > 0)
                <div class="line-card mt-5 grid gap-4 px-3 py-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($clinicTimings as $timing)
                        <article>
                            <p class="font-semibold text-slate-900">{{ $timing->day }}</p>
                            @if($timing->is_open)
                                <p class="mt-1 text-sm font-semibold" style="color: var(--c1);">{{ $timing->getHoursString() }}</p>
                            @else
                                <p class="mt-1 text-sm font-semibold text-rose-600">Closed</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mt-4 text-sm text-slate-500">Timings not configured yet.</p>
            @endif
        </section>

        <section id="gallery" class="section-block">
            <p class="text-xs font-semibold uppercase tracking-[0.16em]" style="color: var(--c3);">{{ $galleryLabel }}</p>
            <h2 class="section-title mt-1 text-3xl font-extrabold text-slate-900">{{ $galleryHeading }}</h2>

            <div class="gallery-grid mt-6">
                @if($gallery->count() > 0)
                    @foreach($gallery as $img)
                        <div class="{{ $loop->iteration % 5 === 1 ? 'tall' : '' }} overflow-hidden rounded-xl">
                            <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption }}" class="h-full w-full object-cover">
                        </div>
                    @endforeach
                @else
                    <div class="tall overflow-hidden rounded-xl"><img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&w=1200&q=80" alt="Clinic" class="h-full w-full object-cover"></div>
                    <div class="overflow-hidden rounded-xl"><img src="https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&fit=crop&w=900&q=80" alt="Consultation" class="h-full w-full object-cover"></div>
                    <div class="overflow-hidden rounded-xl"><img src="https://images.unsplash.com/photo-1666214280391-8ff5bd3c0bf0?auto=format&fit=crop&w=900&q=80" alt="Treatment room" class="h-full w-full object-cover"></div>
                    <div class="tall overflow-hidden rounded-xl"><img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1200&q=80" alt="Equipment" class="h-full w-full object-cover"></div>
                @endif
            </div>
        </section>

        <section id="faq" class="section-block">
            <p class="text-xs font-semibold uppercase tracking-[0.16em]" style="color: var(--c3);">{{ $faqLabel }}</p>
            <h2 class="section-title mt-1 text-3xl font-extrabold text-slate-900">{{ $faqHeading }}</h2>
            <div class="mt-6 space-y-3">
                @forelse($faqItems as $faq)
                    <article class="faq-item overflow-hidden rounded-xl border border-slate-200">
                        <button type="button" class="faq-toggle flex w-full items-center justify-between bg-slate-50 px-4 py-3 text-left text-sm font-semibold text-slate-800">
                            <span>{{ $faq->question ?? $faq->title }}</span>
                            <span class="text-lg font-bold" style="color: var(--c1);">+</span>
                        </button>
                        <div class="faq-answer px-4 text-sm leading-7 text-slate-600"><div class="pb-4 pt-2">{{ $faq->answer ?? $faq->description ?? 'Answer will be available soon.' }}</div></div>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">No FAQs available yet.</p>
                @endforelse
            </div>
        </section>

        <section id="contact" class="section-block grid gap-6 lg:grid-cols-2">
            <article>
                <p class="text-xs font-semibold uppercase tracking-[0.16em]" style="color: var(--c3);">{{ $contactLabel }}</p>
                <h2 class="section-title mt-1 text-3xl font-extrabold text-slate-900">{{ $contactHeading }}</h2>
                <dl class="mt-6 space-y-3 text-sm">
                    <div><dt class="text-slate-500">Clinic</dt><dd class="font-semibold text-slate-900">{{ $doctor->clinic_name ?? $client->business_name ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Address</dt><dd class="font-semibold text-slate-900">{{ $address ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Phone</dt><dd class="font-semibold text-slate-900">{{ $phone ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Email</dt><dd class="font-semibold text-slate-900">{{ $email ?? '-' }}</dd></div>
                </dl>
            </article>
            <article class="overflow-hidden rounded-2xl">
                @if($address)
                    <iframe class="h-[390px] w-full rounded-2xl" src="https://maps.google.com/maps?q={{ urlencode($address) }}&output=embed" loading="lazy" allowfullscreen></iframe>
                @else
                    <div class="flex h-[390px] items-center justify-center rounded-2xl bg-slate-100 text-sm text-slate-500">Add address in settings to show map.</div>
                @endif
            </article>
        </section>
    </main>

    <div class="fab">
        <div class="flex items-center gap-2 rounded-full border border-slate-200 bg-white p-2 shadow-xl">
            @if($phone)
                <a href="tel:{{ $phone }}" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-bold text-white">Call</a>
            @endif
            @if($whatsapp)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="rounded-full px-4 py-2 text-xs font-bold text-white" style="background: var(--c3);">WhatsApp</a>
            @endif
            <a href="#appointment" class="rounded-full px-4 py-2 text-xs font-bold text-white" style="background: var(--c1);">Book</a>
        </div>
    </div>

    <a href="{{ url('/client/' . $client->api_key) }}" class="inline-flex h-12 w-12 items-center justify-center rounded-full text-xs font-bold text-white" style="position: fixed; right: 18px; bottom: 86px; z-index: 70; background: var(--c1);" title="Open chatbot">Chat</a>

    <footer class="border-t border-slate-200 bg-white py-8">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-3 px-4 text-sm text-slate-500 sm:px-6 lg:flex-row lg:px-8">
            <div class="flex items-center gap-4">
                @if($setting->logo_footer)
                    <img src="{{ asset('storage/' . $setting->logo_footer) }}" alt="Footer logo" style="max-height: 36px;" />
                @endif
                <p>&copy; {{ date('Y') }} {{ $client->business_name ?? $doctor->clinic_name ?? $doctor->doctor_name }}. All rights reserved.</p>
            </div>
            <p class="font-semibold" style="color: var(--c1);">Theme Layout: website4</p>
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

            const track = document.querySelector('.testimonial-track');
            if (track) {
                const slides = track.children;
                let index = 0;

                const update = () => {
                    const width = track.parentElement.offsetWidth;
                    track.style.transform = `translateX(-${index * width}px)`;
                };

                const prev = document.getElementById('t-prev');
                const next = document.getElementById('t-next');

                if (prev) {
                    prev.addEventListener('click', function () {
                        index = Math.max(0, index - 1);
                        update();
                    });
                }

                if (next) {
                    next.addEventListener('click', function () {
                        index = Math.min(slides.length - 1, index + 1);
                        update();
                    });
                }

                window.addEventListener('resize', update);

                if (slides.length > 1) {
                    setInterval(function () {
                        index = (index + 1) % slides.length;
                        update();
                    }, 5500);
                }
            }

            document.querySelectorAll('.faq-toggle').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const item = btn.closest('.faq-item');
                    if (item) {
                        item.classList.toggle('active');
                    }
                });
            });
        })();
    </script>
</body>
</html>
