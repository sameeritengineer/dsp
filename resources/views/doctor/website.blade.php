<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $doctor->doctor_name }} | {{ $doctor->specialization }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --primary: {{ optional($client->clientSetting)->primary_color ?? '#2D9CDB' }};
            --secondary: {{ optional($client->clientSetting)->secondary_color ?? '#2F80ED' }};
            --button: {{ optional($client->clientSetting)->button_color ?? optional($client->clientSetting)->primary_color ?? '#2D9CDB' }};
        }
        .brand-gradient {
            background-image: linear-gradient(135deg, var(--primary), var(--secondary));
        }
        .brand-ring:focus {
            outline: none;
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 25%, white);
            border-color: var(--primary);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <header class="sticky top-0 z-50 border-b border-white/20 bg-white/80 backdrop-blur-xl">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Doctor Clinic</p>
                <h1 class="text-lg font-bold" style="color: var(--primary);">{{ $client->business_name ?? $doctor->clinic_name ?? $doctor->doctor_name }}</h1>
            </div>
            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                <a href="#about" class="hover:text-slate-900">About</a>
                <a href="#services" class="hover:text-slate-900">Services</a>
                <a href="#timings" class="hover:text-slate-900">Timings</a>
                <a href="#appointment" class="hover:text-slate-900">Appointment</a>
                <a href="#contact" class="hover:text-slate-900">Contact</a>
            </nav>
        </div>
        <div class="border-t border-slate-200 bg-white md:hidden">
            <div class="mx-auto grid w-full max-w-7xl grid-cols-3 gap-2 px-4 py-3 text-xs font-semibold text-slate-600 sm:px-6">
                <a href="#about" class="rounded-lg bg-slate-50 px-2 py-2 text-center">About</a>
                <a href="#services" class="rounded-lg bg-slate-50 px-2 py-2 text-center">Services</a>
                <a href="#timings" class="rounded-lg bg-slate-50 px-2 py-2 text-center">Timings</a>
                <a href="#appointment" class="rounded-lg bg-slate-50 px-2 py-2 text-center">Appointment</a>
                <a href="#contact" class="rounded-lg bg-slate-50 px-2 py-2 text-center">Contact</a>
            </div>
        </div>
    </header>

    <section class="relative overflow-hidden">
        <div class="brand-gradient absolute inset-0"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(255,255,255,0.24),transparent_40%),radial-gradient(circle_at_80%_0%,rgba(255,255,255,0.2),transparent_35%)]"></div>
        <div class="relative mx-auto grid w-full max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-[1.2fr_0.8fr] lg:px-8 lg:py-24">
            <div>
                <p class="mb-3 inline-flex rounded-full border border-white/30 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white/90">{{ $doctor->specialization }}</p>
                <h2 class="text-4xl font-black leading-tight text-white sm:text-5xl lg:text-6xl">{{ optional($client->clientSetting)->hero_title ?? $doctor->doctor_name }}</h2>
                <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/90 sm:text-lg">{{ optional($client->clientSetting)->hero_subtitle ?? ($doctor->bio ?? 'Compassionate and evidence-based care for every patient.') }}</p>
                @if(!empty($doctor->bio) && ($doctor->bio !== optional($client->clientSetting)->hero_subtitle))
                    <p class="mt-3 text-sm text-white/80">{{ $doctor->bio }}</p>
                @endif
                @if(optional($client->clientSetting)->tagline)
                    <p class="mt-4 text-sm font-medium uppercase tracking-wide text-white/80">{{ optional($client->clientSetting)->tagline }}</p>
                @endif
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#appointment" class="rounded-xl px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:-translate-y-0.5" style="background: var(--button);">
                        {{ optional($client->clientSetting)->cta_text ?? 'Book Appointment' }}
                    </a>
                    @if(optional($client->clientSetting)->whatsapp_number)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', optional($client->clientSetting)->whatsapp_number) }}" target="_blank" class="rounded-xl border border-white/40 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">Chat on WhatsApp</a>
                    @endif
                </div>
            </div>
            <div class="rounded-3xl border border-white/30 bg-white/10 p-6 backdrop-blur-md">
                <div class="flex items-center gap-4">
                    <div class="h-20 w-20 overflow-hidden rounded-2xl bg-white/20 ring-2 ring-white/30">
                        @if($doctor->profile_image)
                            <img src="{{ asset('storage/' . $doctor->profile_image) }}" alt="{{ $doctor->doctor_name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-2xl font-bold text-white">Dr</div>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm text-white/80">Consulting Doctor</p>
                        <h3 class="text-xl font-bold text-white">{{ $doctor->doctor_name }}</h3>
                        <p class="text-sm text-white/90">{{ $doctor->qualification }}</p>
                    </div>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-xl bg-white/15 p-3">
                        <p class="text-white/70">Experience</p>
                        <p class="mt-1 font-bold text-white">{{ $doctor->experience }}+ years</p>
                    </div>
                    <div class="rounded-xl bg-white/15 p-3">
                        <p class="text-white/70">Specialization</p>
                        <p class="mt-1 font-bold text-white">{{ $doctor->specialization }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="mx-auto w-full max-w-7xl space-y-16 px-4 py-14 sm:px-6 lg:px-8">
        <section id="about" class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr]">
            <article class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">About Doctor</h3>
                <h2 class="mt-2 text-3xl font-extrabold text-slate-900">{{ $doctor->doctor_name }}</h2>
                <p class="mt-4 leading-8 text-slate-600">{{ $doctor->about ?? $doctor->bio ?? 'This doctor profile will be updated soon with detailed information.' }}</p>
            </article>
            <aside class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Professional Snapshot</h3>
                <dl class="mt-5 space-y-4 text-sm">
                    <div>
                        <dt class="text-slate-500">Clinic Name</dt>
                        <dd class="font-semibold text-slate-900">{{ $doctor->clinic_name ?? $client->business_name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Qualification</dt>
                        <dd class="font-semibold text-slate-900">{{ $doctor->qualification ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Experience</dt>
                        <dd class="font-semibold text-slate-900">{{ $doctor->experience ? $doctor->experience . '+ years' : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Theme</dt>
                        <dd class="font-semibold capitalize text-slate-900">{{ optional($client->clientSetting)->theme ?? 'basic' }}</dd>
                    </div>
                </dl>
            </aside>
        </section>

        @if($services->count() > 0)
            <section id="services">
                <div class="mb-6 flex items-end justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Services</h3>
                        <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Treatments & Consultations</h2>
                    </div>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($services as $service)
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <h3 class="text-lg font-bold" style="color: var(--primary);">{{ $service->title }}</h3>
                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $service->description ?? 'Personalized treatment plan available during consultation.' }}</p>
                            <div class="mt-5 flex items-center justify-between text-sm">
                                <span class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">{{ $service->duration ? $service->duration . ' mins' : 'Flexible' }}</span>
                                <span class="font-bold text-slate-900">{{ $service->price ? $service->getFormattedPrice() : 'On Request' }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if($clinicTimings->count() > 0)
            <section id="timings" class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Availability</h3>
                <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Clinic Timings</h2>
                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($clinicTimings as $timing)
                        <div class="rounded-xl border border-slate-200 p-4">
                            <p class="font-semibold text-slate-900">{{ $timing->day }}</p>
                            @if($timing->is_open)
                                <p class="mt-1 text-sm font-medium" style="color: var(--primary);">{{ $timing->getHoursString() }}</p>
                            @else
                                <p class="mt-1 text-sm font-medium text-rose-600">Closed</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @include('doctor.partials.appointment-section', [
            'client' => $client,
            'ctaText' => optional($client->clientSetting)->cta_text ?? 'Book Appointment',
            'formKey' => 'appt-basic'
        ])

        @if($testimonials->count() > 0)
            <section id="testimonials">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Patient Stories</h3>
                <h2 class="mt-1 text-3xl font-extrabold text-slate-900">What Patients Say</h2>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($testimonials as $testimonial)
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-bold tracking-wide" style="color: var(--primary);">5.0 Rating</p>
                            <p class="mt-3 text-sm leading-7 text-slate-600">"{{ $testimonial->title }}"</p>
                            <p class="mt-4 text-sm font-semibold text-slate-900">{{ $testimonial->description ?? 'Patient' }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="contact" class="grid gap-6 lg:grid-cols-2">
            <article class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Contact</h3>
                <h2 class="mt-1 text-3xl font-extrabold text-slate-900">Clinic Details</h2>
                <dl class="mt-6 space-y-4 text-sm">
                    <div>
                        <dt class="text-slate-500">Clinic</dt>
                        <dd class="font-semibold text-slate-900">{{ $doctor->clinic_name ?? $client->business_name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Address</dt>
                        <dd class="font-semibold text-slate-900">{{ optional($client->clientSetting)->address ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Phone</dt>
                        <dd>
                            @if(optional($client->clientSetting)->phone)
                                <a href="tel:{{ optional($client->clientSetting)->phone }}" class="font-semibold" style="color: var(--primary);">{{ optional($client->clientSetting)->phone }}</a>
                            @else
                                <span class="font-semibold text-slate-900">-</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Email</dt>
                        <dd>
                            @if(optional($client->clientSetting)->clinic_email)
                                <a href="mailto:{{ optional($client->clientSetting)->clinic_email }}" class="font-semibold" style="color: var(--primary);">{{ optional($client->clientSetting)->clinic_email }}</a>
                            @else
                                <span class="font-semibold text-slate-900">-</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">WhatsApp</dt>
                        <dd class="font-semibold text-slate-900">{{ optional($client->clientSetting)->whatsapp_number ?? '-' }}</dd>
                    </div>
                </dl>
            </article>

            <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white p-3 shadow-sm">
                @if(optional($client->clientSetting)->address)
                    <iframe class="h-[420px] w-full rounded-2xl" src="https://maps.google.com/maps?q={{ urlencode(optional($client->clientSetting)->address) }}&output=embed" loading="lazy" allowfullscreen></iframe>
                @else
                    <div class="flex h-[420px] items-center justify-center rounded-2xl bg-slate-100 text-sm text-slate-500">Add clinic address in settings to display map.</div>
                @endif
            </article>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white/70 py-8">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-3 px-4 text-sm text-slate-500 sm:px-6 lg:flex-row lg:px-8">
            <p>&copy; {{ date('Y') }} {{ $client->business_name ?? $doctor->clinic_name ?? $doctor->doctor_name }}. All rights reserved.</p>
            <p>Theme: <span class="font-semibold capitalize text-slate-700">{{ optional($client->clientSetting)->theme ?? 'basic' }}</span></p>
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
        })();
    </script>
</body>
</html>
