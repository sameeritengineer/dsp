<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $doctor->doctor_name }} | Signature Clinical Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&family=Syne:wght@500;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['DM Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Syne', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --c1: {{ optional($client->clientSetting)->primary_color ?? '#0F766E' }};
            --c2: {{ optional($client->clientSetting)->secondary_color ?? '#0EA5E9' }};
            --c3: {{ optional($client->clientSetting)->button_color ?? '#F97316' }};
            --ink: #0b1220;
            --paper: #f9fafb;
        }

        html { scroll-behavior: smooth; }

        body {
            background:
                radial-gradient(circle at 8% 12%, color-mix(in srgb, var(--c1) 10%, white), transparent 40%),
                radial-gradient(circle at 92% 0%, color-mix(in srgb, var(--c2) 12%, white), transparent 36%),
                linear-gradient(180deg, #ffffff, var(--paper));
        }

        .tri-band { background: linear-gradient(110deg, var(--c1) 0%, var(--c2) 55%, var(--c3) 100%); }
        .c1 { color: var(--c1); }
        .c3 { color: var(--c3); }
        .btn-main { background: var(--c1); }
        .btn-alt { background: var(--c3); }

        .studio-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 25px 55px -38px rgba(2, 6, 23, 0.58);
        }

        .choose-us-shell {
            border: 1px solid #dbe4ef;
            background: linear-gradient(180deg, #eef2f8 0%, #eef2f8 58%, #ffffff 58%, #ffffff 100%);
            overflow: hidden;
        }

        .choose-us-title-faint {
            color: color-mix(in srgb, var(--c1) 8%, #ffffff);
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
            border: 1px solid color-mix(in srgb, var(--c3) 55%, #ffffff);
            color: var(--c3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
        }

        .metric-card {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e5e7eb;
        }

        .mosaic {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 12px;
            min-height: 510px;
        }

        .mosaic div,
        .mosaic img {
            border-radius: 18px;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .faq-answer { max-height: 0; overflow: hidden; transition: max-height 260ms ease; }
        .faq-item.active .faq-answer { max-height: 320px; }

        .float-cta {
            position: fixed;
            right: 16px;
            bottom: 18px;
            z-index: 70;
        }

        @media (max-width: 1024px) {
            .mosaic { grid-template-columns: 1fr; min-height: 460px; }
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
    $heroSubtitle = $setting->hero_subtitle ?? ($doctor->bio ?? 'Precision care with compassionate clinical leadership.');
    $ctaText = $setting->cta_text ?? 'Book Priority Slot';
    $faqItems = isset($faqs) ? $faqs : collect();
    $testimonialItems = isset($testimonials) ? $testimonials : collect();
    $firstOpenTiming = $clinicTimings->firstWhere('is_open', true);
    $timingSummary = $firstOpenTiming ? ($firstOpenTiming->day . ' ' . $firstOpenTiming->getHoursString()) : 'Please check timings';
    // Determine next available open day (starting from today) and whether clinic is open now
    $days = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
    $today = strtolower(now()->format('l'));
    $todayIndex = array_search($today, $days);
    $nextTiming = null;
    for ($i = 0; $i < 7; $i++) {
        $d = $days[($todayIndex + $i) % 7];
        $candidate = $clinicTimings->firstWhere('day', ucfirst($d));
        if ($candidate && $candidate->is_open) {
            $nextTiming = $candidate;
            break;
        }
    }

    $todayTiming = $clinicTimings->firstWhere('day', now()->format('l'));
    $isOpenNow = $todayTiming ? $todayTiming->isCurrentlyOpen() : false;
    $nextTimingSummary = $nextTiming ? ($nextTiming->day . ' ' . $nextTiming->getHoursString()) : $timingSummary;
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

    <div class="tri-band text-white">
        <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <div>
                    <p class="font-semibold uppercase tracking-[0.14em]">{{ $client->business_name ?? $doctor->clinic_name ?? 'Clinic' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-5">
                @if($phone)
                    <a href="tel:{{ $phone }}" class="font-semibold">Call {{ $phone }}</a>
                @endif
                @if($email)
                    <a href="mailto:{{ $email }}">{{ $email }}</a>
                @endif
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur-xl">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div>
                @if(optional($client->clientSetting)->logo_header)
                    <img src="{{ asset('storage/' . optional($client->clientSetting)->logo_header) }}" alt="Logo" class="h-10 w-auto rounded-sm" />
                @else
                <h1 class="font-display text-2xl c1">{{ $client->business_name ?? $doctor->clinic_name ?? 'Clinic' }}</h1>    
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

    <section class="mx-auto grid w-full max-w-7xl gap-7 px-4 pb-10 pt-10 sm:px-6 lg:grid-cols-[1fr_1fr] lg:px-8 lg:pt-14">
        <div>
            <p class="inline-flex rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold uppercase tracking-wider text-slate-600">{{ $doctor->specialization ?? 'Specialized Care' }}</p>
            <h2 class="mt-4 font-display text-5xl leading-tight text-slate-900 sm:text-6xl">{{ $heroTitle }}</h2>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">{{ $heroSubtitle }}</p>
            @if(!empty($doctor->bio) && ($doctor->bio !== optional($client->clientSetting)->hero_subtitle))
                <p class="mt-3 text-sm text-slate-500">{{ $doctor->bio }}</p>
            @endif

            <div class="mt-7 flex flex-wrap gap-3">
                <a href="#appointment" class="rounded-xl px-5 py-3 text-sm font-bold text-white btn-main">{{ $ctaText }}</a>
                @if($whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="rounded-xl px-5 py-3 text-sm font-bold text-white btn-alt">WhatsApp Desk</a>
                @endif
            </div>

            <div class="mt-8 grid gap-3 sm:grid-cols-3">
                <article class="metric-card rounded-xl p-4"><p class="text-xs uppercase tracking-wide text-slate-500">Experience</p><p class="mt-1 text-xl font-extrabold text-slate-900">{{ $doctor->experience }}+ Years</p></article>
                <article class="metric-card rounded-xl p-4">
                    <div class="flex items-center justify-between">
                        <p class="text-xs uppercase tracking-wide text-slate-500">Next Availability</p>
                        @if($isOpenNow)
                            <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-700">Open now</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">Closed</span>
                        @endif
                    </div>
                    <p class="mt-2 text-sm font-bold text-slate-900">{{ $nextTimingSummary }}</p>
                </article>
                <article class="metric-card rounded-xl p-4"><p class="text-xs uppercase tracking-wide text-slate-500">{{ optional($client->clientSetting)->consult_title ?? 'Consult Format' }}</p><p class="mt-1 text-sm font-bold text-slate-900">{{ optional($client->clientSetting)->consult_text ?? 'Primary and Follow-up' }}</p></article>
            </div>
        </div>

        <div class="mosaic">
                @if(optional($client->clientSetting)->consult_image_1)
                        <img src="{{ asset('storage/' . optional($client->clientSetting)->consult_image_1) }}" alt="Feature image 1" loading="lazy">
                @else
                        <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1400&q=80" alt="Clinical team" loading="lazy">
                @endif

                <div class="grid grid-rows-2 gap-3">
                    @if(optional($client->clientSetting)->consult_image_2)
                            <img src="{{ asset('storage/' . optional($client->clientSetting)->consult_image_2) }}" alt="Feature image 2" loading="lazy">
                    @else
                            <img src="https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&fit=crop&w=1200&q=80" alt="Doctor discussion" loading="lazy">
                    @endif
                    <div class="studio-card flex items-center rounded-2xl p-5">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Lead Consultant</p>
                            <h3 class="mt-1 text-2xl font-extrabold text-slate-900">{{ $doctor->doctor_name }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ $doctor->qualification ?? 'Specialist' }}</p>
                        </div>
                    </div>
                </div>
            </div>
    </section>

    <main class="mx-auto w-full max-w-7xl space-y-16 px-4 pb-24 sm:px-6 lg:px-8">
        <section id="about" class="studio-card rounded-3xl p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] c3">{{ $aboutLabel }}</p>
            <h3 class="mt-2 font-display text-4xl text-slate-900">{{ $aboutHeading }}</h3>
            <div class="mt-6 grid gap-6 lg:grid-cols-[0.42fr_0.58fr] lg:items-start">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                    @if($doctor->profile_image)
                        <img src="{{ asset('storage/' . $doctor->profile_image) }}" alt="{{ $doctor->doctor_name }}" class="h-[360px] w-full object-cover">
                    @else
                        <img src="https://images.unsplash.com/photo-1651008376811-b90baee60c1f?auto=format&fit=crop&w=1200&q=80" alt="Doctor profile" class="h-[360px] w-full object-cover">
                    @endif
                </div>
                <div>
                    <p class="text-sm leading-8 text-slate-600">{{ $doctor->about ?? $doctor->bio ?? 'Detailed profile content will be available soon.' }}</p>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2 text-sm">
                        <div class="rounded-xl bg-slate-50 p-3"><span class="text-slate-500">Doctor:</span> <span class="font-semibold text-slate-900">{{ $doctor->doctor_name }}</span></div>
                        <div class="rounded-xl bg-slate-50 p-3"><span class="text-slate-500">Qualification:</span> <span class="font-semibold text-slate-900">{{ $doctor->qualification ?? '-' }}</span></div>
                        <div class="rounded-xl bg-slate-50 p-3"><span class="text-slate-500">Experience:</span> <span class="font-semibold text-slate-900">{{ $doctor->experience }}+ Years</span></div>
                        <div class="rounded-xl bg-slate-50 p-3"><span class="text-slate-500">Clinic:</span> <span class="font-semibold text-slate-900">{{ $doctor->clinic_name ?? $client->business_name ?? '-' }}</span></div>
                    </div>
                </div>
            </div>
        </section>

        @php
            $expertiseCards = collect();

            // Always keep primary specialization first.
            $expertiseCards->push([
                'title' => 'Primary Specialization',
                'description' => $doctor->specialization ?? 'General Medicine',
            ]);

            // Prefer real configured services for dynamic expertise cards.
            if (isset($services) && $services->count() > 0) {
                foreach ($services->take(5) as $service) {
                    $expertiseCards->push([
                        'title' => $service->title,
                        'description' => $service->description ?: 'Detailed treatment planning available during consultation.',
                    ]);
                }
            } else {
                $expertiseCards->push([
                    'title' => 'Clinical Approach',
                    'description' => 'Evidence-based diagnosis, clear treatment planning, and patient-first communication at every stage.',
                ]);
                $expertiseCards->push([
                    'title' => 'Complex Case Handling',
                    'description' => 'Structured evaluation and progressive follow-up for chronic and advanced clinical conditions.',
                ]);
                $expertiseCards->push([
                    'title' => 'Long-term Care Pathway',
                    'description' => 'Regular review, timely intervention, and measurable outcomes for sustained patient wellness.',
                ]);
            }
        @endphp

        <section id="services">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] c3">{{ $servicesLabel }}</p>
                    <h3 class="mt-1 text-3xl font-extrabold text-slate-900">{{ $servicesHeading }}</h3>
                </div>
                <a href="#appointment" class="rounded-lg px-4 py-2 text-sm font-bold text-white btn-main">Request Consultation</a>
            </div>

            @if($services->count() > 0)
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($services as $service)
                        <article class="studio-card rounded-2xl p-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] c3">Service</p>
                            <h4 class="mt-2 text-xl font-bold c1">{{ $service->title }}</h4>
                            <p class="mt-3 text-sm leading-7 text-slate-600">{{ $service->description ?? 'Personalized treatment details available during consultation.' }}</p>
                            <div class="mt-4 flex items-center justify-between text-sm">
                                <span class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">{{ $service->duration ? $service->duration . ' mins' : 'Flexible' }}</span>
                                <span class="font-bold text-slate-900">{{ $service->price ? $service->getFormattedPrice() : 'On Request' }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="studio-card rounded-2xl border-dashed p-6 text-sm text-slate-500">No services added yet.</p>
            @endif
        </section>

        @include('doctor.partials.appointment-section', [
            'client' => $client,
            'ctaText' => $ctaText,
            'formKey' => 'appt-signature'
        ])

        <!-- Team Members: dynamically rendered from client team_members -->
        <section id="team" class="studio-card rounded-3xl p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] c3">{{ $teamHeading }}</p>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @if(isset($teamMembers) && $teamMembers->count() > 0)
                    @foreach($teamMembers as $member)
                        <article class="studio-card rounded-2xl p-6">
                            @if($member->image)
                                <div class="mb-4 overflow-hidden rounded-xl"><img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}" class="h-36 w-full object-cover"></div>
                            @endif
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] c3">Team</p>
                            <h4 class="mt-2 text-xl font-bold c1">{{ $member->name }}</h4>
                            <p class="mt-1 text-sm text-slate-600">{{ $member->role }}</p>
                            @if($member->bio)
                                <p class="mt-3 text-sm leading-7 text-slate-600">{{ \Illuminate\Support\Str::limit($member->bio, 140) }}</p>
                            @endif
                        </article>
                    @endforeach
                @else
                    <article class="studio-card rounded-2xl p-6"><p class="text-xs font-semibold uppercase tracking-[0.12em] c3">Team</p><p class="mt-3 text-sm leading-7 text-slate-600">No team members added yet.</p></article>
                @endif
            </div>
        </section>

        <section id="timings" class="studio-card rounded-3xl p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] c3">{{ $timingsHeading }}</p>
            @if($clinicTimings->count() > 0)
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($clinicTimings as $timing)
                        <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <p class="font-semibold text-slate-900">{{ $timing->day }}</p>
                            @if($timing->is_open)
                                <p class="mt-1 text-sm font-semibold c1">{{ $timing->getHoursString() }}</p>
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

        <section id="testimonials">
            <div class="mb-5">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] c3">{{ $testimonialsLabel }}</p>
                <h3 class="mt-1 text-3xl font-extrabold text-slate-900">{{ $testimonialsHeading }}</h3>
            </div>

            @php $testimonialItems = isset($testimonials) ? $testimonials : collect(); @endphp

            <div class="grid gap-6 lg:grid-cols-[1fr_340px] items-start">
                <div>
                    <div class="testimonials-slider relative rounded-3xl bg-white border border-slate-200 p-8">
                        <div class="slides overflow-hidden">
                            <div class="slides-track" style="display:flex;transition:transform .4s ease;">
                                @if($testimonialItems->count() > 0)
                                    @foreach($testimonialItems as $t)
                                        <div class="slide" style="min-width:100%;padding-right:28px;box-sizing:border-box;">
                                            <p class="text-sm leading-8 text-slate-600">"{{ $t->title }}"</p>
                                            <div class="mt-6 flex items-center gap-4">
                                                @if($t->image)
                                                    <img src="{{ asset('storage/' . $t->image) }}" alt="{{ $t->description }}" class="h-12 w-12 rounded-full object-cover">
                                                @endif
                                                <div>
                                                    <p class="font-semibold text-slate-900">{{ $t->description ?? 'Patient' }}</p>
                                                    @if($t->role)
                                                        <p class="text-sm text-slate-500">{{ $t->role }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="slide" style="min-width:100%">
                                        <p class="text-sm leading-8 text-slate-600">"Professional consultation with clear communication and practical follow-up."</p>
                                        <div class="mt-6">
                                            <p class="font-semibold text-slate-900">Patient Review</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 flex items-center gap-3">
                            <button id="testimonial-prev" class="rounded-lg px-3 py-2" style="background:var(--c3);color:white;">‹</button>
                            <button id="testimonial-next" class="rounded-lg px-3 py-2" style="background:var(--c3);color:white;">›</button>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="rounded-xl p-6 text-white" style="background:var(--c3);">
                        <div class="mb-6">
                            <div class="text-4xl font-extrabold">2050+</div>
                            <div class="text-sm">Satisfied Patient's</div>
                        </div>
                        <div class="mb-6">
                            <div class="text-3xl font-extrabold">15+</div>
                            <div class="text-sm">Health Sections</div>
                        </div>
                        <div>
                            <div class="text-3xl font-extrabold">45+</div>
                            <div class="text-sm">Awards Won</div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                (function(){
                    const track = document.querySelector('.slides-track');
                    if (!track) return;
                    const slides = track.children;
                    let index = 0;

                    function update() {
                        const w = track.parentElement.offsetWidth;
                        track.style.transform = `translateX(-${index * w}px)`;
                    }

                    document.getElementById('testimonial-prev').addEventListener('click', function(){
                        index = Math.max(0, index - 1);
                        update();
                    });
                    document.getElementById('testimonial-next').addEventListener('click', function(){
                        index = Math.min(slides.length - 1, index + 1);
                        update();
                    });

                    window.addEventListener('resize', update);
                    // simple auto rotate
                    setInterval(function(){
                        index = (index + 1) % slides.length;
                        update();
                    }, 6000);
                })();
            </script>
        </section>

        <section id="gallery" class="studio-card rounded-3xl p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] c3">{{ $galleryLabel }}</p>
            <h3 class="mt-1 text-3xl font-extrabold text-slate-900">{{ $galleryHeading }}</h3>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @php $gallery = isset($galleryImages) ? $galleryImages : $client->galleryImages()->get(); @endphp
                @if($gallery->count() > 0)
                    @foreach($gallery as $img)
                        <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption }}" class="h-60 w-full rounded-2xl object-cover">
                    @endforeach
                @else
                    <img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&w=900&q=80" alt="Clinic lobby" class="h-60 w-full rounded-2xl object-cover">
                    <img src="https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&fit=crop&w=900&q=80" alt="Consultation" class="h-48 w-full rounded-2xl object-cover">
                    <img src="https://images.unsplash.com/photo-1666214280391-8ff5bd3c0bf0?auto=format&fit=crop&w=900&q=80" alt="Treatment room" class="h-48 w-full rounded-2xl object-cover">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=900&q=80" alt="Care equipment" class="h-60 w-full rounded-2xl object-cover">
                @endif
            </div>
        </section>

        

        <section class="studio-card rounded-3xl p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] c3">Health Tips</p>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-4"><h4 class="font-bold text-slate-900">Preventive Screenings</h4><p class="mt-2 text-sm text-slate-600">How regular screening lowers long-term risks through early detection.</p></article>
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-4"><h4 class="font-bold text-slate-900">Nutrition Basics</h4><p class="mt-2 text-sm text-slate-600">Simple daily improvements for metabolic and cardiovascular wellness.</p></article>
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-4"><h4 class="font-bold text-slate-900">Stress and Sleep</h4><p class="mt-2 text-sm text-slate-600">Practical routines that improve recovery and overall quality of life.</p></article>
            </div>
        </section>

        <section id="faq" class="studio-card rounded-3xl p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] c3">{{ $faqLabel }}</p>
            <h3 class="mt-1 text-3xl font-extrabold text-slate-900">{{ $faqHeading }}</h3>
            <div class="mt-6 space-y-3">
                @forelse($faqItems as $faq)
                    <article class="faq-item overflow-hidden rounded-xl border border-slate-200">
                        <button type="button" class="faq-toggle flex w-full items-center justify-between bg-slate-50 px-4 py-3 text-left text-sm font-semibold text-slate-800">
                            <span>{{ $faq->question ?? $faq->title }}</span>
                            <span class="text-lg font-bold c1">+</span>
                        </button>
                        <div class="faq-answer px-4 text-sm leading-7 text-slate-600"><div class="pb-4 pt-2">{{ $faq->answer ?? $faq->description ?? 'Answer will be available soon.' }}</div></div>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">No FAQs available yet.</p>
                @endforelse
            </div>
        </section>

        <section id="contact" class="grid gap-6 lg:grid-cols-2">
            <article class="studio-card rounded-3xl p-8">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] c3">{{ $contactLabel }}</p>
                <h3 class="mt-1 text-3xl font-extrabold text-slate-900">{{ $contactHeading }}</h3>
                <dl class="mt-6 space-y-3 text-sm">
                    <div><dt class="text-slate-500">Clinic</dt><dd class="font-semibold text-slate-900">{{ $doctor->clinic_name ?? $client->business_name ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Address</dt><dd class="font-semibold text-slate-900">{{ $address ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Phone</dt><dd class="font-semibold text-slate-900">{{ $phone ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Email</dt><dd class="font-semibold text-slate-900">{{ $email ?? '-' }}</dd></div>
                </dl>
            </article>
            <article class="studio-card overflow-hidden rounded-3xl p-3">
                @if($address)
                    <iframe class="h-[390px] w-full rounded-2xl" src="https://maps.google.com/maps?q={{ urlencode($address) }}&output=embed" loading="lazy" allowfullscreen></iframe>
                @else
                    <div class="flex h-[390px] items-center justify-center rounded-2xl bg-slate-100 text-sm text-slate-500">Add address in settings to show map.</div>
                @endif
            </article>
        </section>
    </main>

    <div class="float-cta">
        <div class="flex items-center gap-2 rounded-full border border-slate-200 bg-white p-2 shadow-2xl">
            @if($phone)
                <a href="tel:{{ $phone }}" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-bold text-white">Call</a>
            @endif
            @if($whatsapp)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="rounded-full px-4 py-2 text-xs font-bold text-white btn-alt">WhatsApp</a>
            @endif
            <a href="#appointment" class="rounded-full px-4 py-2 text-xs font-bold text-white btn-main">Book</a>
        </div>
    </div>

    <a href="{{ url('/client/' . $client->api_key) }}" class="inline-flex h-12 w-12 items-center justify-center rounded-full text-xs font-bold text-white btn-main" style="position: fixed; right: 18px; bottom: 86px; z-index: 70;" title="Open chatbot">Chat</a>

    <footer class="border-t border-slate-200 bg-white py-8">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-2 px-4 text-sm text-slate-500 sm:px-6 lg:flex-row lg:px-8">
            <div class="flex items-center gap-4">
                @if(optional($client->clientSetting)->logo_footer)
                    <img src="{{ asset('storage/' . optional($client->clientSetting)->logo_footer) }}" alt="Footer logo" style="max-height:36px;" />
                @endif
                <p>&copy; {{ date('Y') }} {{ $client->business_name ?? $doctor->clinic_name ?? $doctor->doctor_name }}. All rights reserved.</p>
            </div>
            <p class="font-semibold text-slate-700">Theme Layout: website3</p>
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
