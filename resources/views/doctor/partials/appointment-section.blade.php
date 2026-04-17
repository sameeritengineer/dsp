@php
    $templateSetting = optional($client->doctorTemplateSetting);
    $appointmentLabel = $templateSetting->appointment_label ?? 'Book Appointment';
    $appointmentHeading = $templateSetting->appointment_heading ?? 'Priority Appointment Desk';
    $appointmentDescription = $templateSetting->appointment_description ?? 'Submit your details, then choose an available time slot for your selected date. The clinic team will confirm your appointment.';
    $appointmentPoint1 = $templateSetting->appointment_point_1 ?? 'Fast response and confirmation.';
    $appointmentPoint2 = $templateSetting->appointment_point_2 ?? 'Guided pre-visit communication.';
    $appointmentPoint3 = $templateSetting->appointment_point_3 ?? 'Only available slots are selectable.';
    $appointmentSubmitText = $templateSetting->appointment_submit_text ?? ($ctaText ?? 'Book Appointment');
    $formKey = $formKey ?? 'doctor-appointment';
@endphp

<style>
    .appt-shell {
        --appt-primary: var(--c1, var(--primary, #0f766e));
        --appt-accent: var(--c3, var(--button, #f97316));
    }

    .appt-card {
        background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        border-radius: 1.5rem;
        box-shadow: 0 22px 40px -30px rgba(15, 23, 42, 0.6);
    }

    .appt-badge {
        background: color-mix(in srgb, var(--appt-accent) 12%, white);
        color: color-mix(in srgb, var(--appt-accent) 80%, #111827);
        border: 1px solid color-mix(in srgb, var(--appt-accent) 30%, #d1d5db);
    }

    .appt-step-dot {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        background: #fff;
    }

    .appt-step-dot.active {
        color: #fff;
        background: var(--appt-primary);
        border-color: var(--appt-primary);
    }

    .appt-slot {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 600;
        background: #fff;
        color: #0f172a;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .appt-slot:hover {
        border-color: var(--appt-primary);
        color: var(--appt-primary);
    }

    .appt-slot.selected {
        background: color-mix(in srgb, var(--appt-primary) 16%, white);
        border-color: var(--appt-primary);
        color: color-mix(in srgb, var(--appt-primary) 84%, #111827);
    }

    .appt-slot.disabled {
        background: #f1f5f9;
        border-color: #e2e8f0;
        color: #94a3b8;
        cursor: not-allowed;
    }

    .appt-next,
    .appt-back,
    .appt-submit {
        border-radius: 12px;
        padding: 11px 14px;
        font-size: 14px;
        font-weight: 700;
        border: none;
        cursor: pointer;
    }

    .appt-next,
    .appt-submit {
        background: var(--appt-primary);
        color: #fff;
    }

    .appt-back {
        background: #e2e8f0;
        color: #1e293b;
    }

    .appt-hidden {
        display: none;
    }
</style>

<section id="appointment" class="appt-shell grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
    <article class="appt-card p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] appt-badge inline-flex rounded-full px-3 py-1">{{ $appointmentLabel }}</p>
        <h3 class="mt-3 text-3xl font-extrabold text-slate-900">{{ $appointmentHeading }}</h3>
        <p class="mt-4 text-sm leading-7 text-slate-600">{{ $appointmentDescription }}</p>

        <div class="mt-6 space-y-3 text-sm text-slate-700">
            <article class="rounded-xl border border-slate-200 bg-white px-4 py-3">{{ $appointmentPoint1 }}</article>
            <article class="rounded-xl border border-slate-200 bg-white px-4 py-3">{{ $appointmentPoint2 }}</article>
            <article class="rounded-xl border border-slate-200 bg-white px-4 py-3">{{ $appointmentPoint3 }}</article>
        </div>

        <div class="mt-6 flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">
            <span id="{{ $formKey }}-dot-1" class="appt-step-dot active">1</span>
            <span>Client Details</span>
            <span class="text-slate-300">/</span>
            <span id="{{ $formKey }}-dot-2" class="appt-step-dot">2</span>
            <span>Slot Selection</span>
        </div>

        @if(session('success'))
            <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                <p class="font-semibold">Please fix these errors:</p>
                <ul class="mt-2 list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </article>

    <form action="{{ route('doctor.website.appointment', $client->api_key) }}" method="POST" class="appt-card p-8" id="{{ $formKey }}-form">
        @csrf

        <div id="{{ $formKey }}-step-1">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="{{ $formKey }}-patient_name">Name</label>
                    <input id="{{ $formKey }}-patient_name" name="patient_name" value="{{ old('patient_name') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2" style="--tw-ring-color: color-mix(in srgb, var(--appt-primary) 35%, white);">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="{{ $formKey }}-patient_phone">Phone</label>
                    <input id="{{ $formKey }}-patient_phone" name="patient_phone" value="{{ old('patient_phone') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2" style="--tw-ring-color: color-mix(in srgb, var(--appt-primary) 35%, white);">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="{{ $formKey }}-email">Email</label>
                    <input id="{{ $formKey }}-email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2" style="--tw-ring-color: color-mix(in srgb, var(--appt-primary) 35%, white);">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="{{ $formKey }}-notes">Notes</label>
                    <textarea id="{{ $formKey }}-notes" name="notes" rows="4" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2" style="--tw-ring-color: color-mix(in srgb, var(--appt-primary) 35%, white);">{{ old('notes') }}</textarea>
                </div>
            </div>
            <button type="button" class="appt-next mt-5 w-full" id="{{ $formKey }}-next">Continue to Slot Selection</button>
        </div>

        <div id="{{ $formKey }}-step-2" class="appt-hidden">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="{{ $formKey }}-appointment_date">Select Date</label>
                    <input id="{{ $formKey }}-appointment_date" name="appointment_date" type="date" min="{{ date('Y-m-d') }}" value="{{ old('appointment_date') }}" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2" style="--tw-ring-color: color-mix(in srgb, var(--appt-primary) 35%, white);">
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Select Time Slot</label>
                    <div id="{{ $formKey }}-slots" class="grid grid-cols-2 gap-2 sm:grid-cols-3"></div>
                    <p id="{{ $formKey }}-slot-msg" class="mt-2 text-xs text-slate-500">Pick a date to view available slots.</p>
                </div>
            </div>

            <input type="hidden" id="{{ $formKey }}-appointment_time" name="appointment_time" value="{{ old('appointment_time') }}">

            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <button type="button" class="appt-back" id="{{ $formKey }}-back">Back to Details</button>
                <button type="submit" class="appt-submit">{{ $appointmentSubmitText }}</button>
            </div>
        </div>
    </form>
</section>

<script>
    (function () {
        const formKey = @json($formKey);
        const step1 = document.getElementById(`${formKey}-step-1`);
        const step2 = document.getElementById(`${formKey}-step-2`);
        const nextBtn = document.getElementById(`${formKey}-next`);
        const backBtn = document.getElementById(`${formKey}-back`);
        const dateInput = document.getElementById(`${formKey}-appointment_date`);
        const timeInput = document.getElementById(`${formKey}-appointment_time`);
        const slotsWrap = document.getElementById(`${formKey}-slots`);
        const slotMsg = document.getElementById(`${formKey}-slot-msg`);
        const dot1 = document.getElementById(`${formKey}-dot-1`);
        const dot2 = document.getElementById(`${formKey}-dot-2`);
        const nameInput = document.getElementById(`${formKey}-patient_name`);
        const phoneInput = document.getElementById(`${formKey}-patient_phone`);
        const form = document.getElementById(`${formKey}-form`);

        const slotsBaseUrl = @json(url('/doctor/' . $client->api_key . '/slots'));

        function setStep(step) {
            const isStep2 = step === 2;
            step1.classList.toggle('appt-hidden', isStep2);
            step2.classList.toggle('appt-hidden', !isStep2);
            dot1.classList.toggle('active', !isStep2);
            dot2.classList.toggle('active', isStep2);
        }

        function clearSelectedSlot() {
            timeInput.value = '';
            slotsWrap.querySelectorAll('.appt-slot').forEach((btn) => btn.classList.remove('selected'));
        }

        function renderSlots(slots) {
            slotsWrap.innerHTML = '';

            if (!Array.isArray(slots) || slots.length === 0) {
                slotMsg.textContent = 'No slots available for this date.';
                clearSelectedSlot();
                return;
            }

            slotMsg.textContent = 'Available slots are selectable. Booked slots are greyed out.';

            slots.forEach((slot) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'appt-slot';
                btn.textContent = slot.label || slot.time;
                btn.dataset.time = slot.time;

                if (!slot.available) {
                    btn.classList.add('disabled');
                    btn.disabled = true;
                }

                if (timeInput.value && timeInput.value === slot.time && slot.available) {
                    btn.classList.add('selected');
                }

                btn.addEventListener('click', function () {
                    if (btn.disabled) {
                        return;
                    }

                    slotsWrap.querySelectorAll('.appt-slot').forEach((el) => el.classList.remove('selected'));
                    btn.classList.add('selected');
                    timeInput.value = btn.dataset.time;
                });

                slotsWrap.appendChild(btn);
            });

            if (timeInput.value) {
                const active = slotsWrap.querySelector(`.appt-slot[data-time="${timeInput.value}"]`);
                if (!active || active.disabled) {
                    timeInput.value = '';
                }
            }
        }

        async function loadSlots(dateValue) {
            if (!dateValue) {
                slotsWrap.innerHTML = '';
                slotMsg.textContent = 'Pick a date to view available slots.';
                clearSelectedSlot();
                return;
            }

            slotMsg.textContent = 'Loading slots...';

            try {
                const response = await fetch(`${slotsBaseUrl}/${dateValue}`);
                const data = await response.json();
                renderSlots(data.slots || []);
            } catch (e) {
                slotsWrap.innerHTML = '';
                slotMsg.textContent = 'Unable to load slots. Please try again.';
                clearSelectedSlot();
            }
        }

        nextBtn.addEventListener('click', function () {
            if (!nameInput.value.trim()) {
                nameInput.focus();
                return;
            }
            if (!phoneInput.value.trim()) {
                phoneInput.focus();
                return;
            }

            setStep(2);
            if (dateInput.value) {
                loadSlots(dateInput.value);
            }
        });

        backBtn.addEventListener('click', function () {
            setStep(1);
        });

        dateInput.addEventListener('change', function () {
            clearSelectedSlot();
            loadSlots(this.value);
        });

        form.addEventListener('submit', function (e) {
            if (!timeInput.value) {
                e.preventDefault();
                slotMsg.textContent = 'Please select an available time slot before booking.';
                slotMsg.classList.add('text-rose-600');
            }
        });

        if (dateInput.value || timeInput.value) {
            setStep(2);
            loadSlots(dateInput.value);
        }
    })();
</script>
