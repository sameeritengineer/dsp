@extends('client.layouts.app')

@section('title', 'Appointment Detail')

@section('content')
@php
    $statusStyles = [
        'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
        'confirmed' => 'bg-sky-100 text-sky-800 border-sky-200',
        'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
    ];
    $statusClass = $statusStyles[$appointment->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
    $timeDisplay = \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A');
@endphp

<div class="mx-auto w-full max-w-6xl px-1 pb-8">
    @if (session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-teal-800 px-6 py-7 text-white shadow-2xl">
        <div class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute -bottom-12 left-1/3 h-32 w-32 rounded-full bg-teal-300/20 blur-2xl"></div>

        <div class="relative z-10 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <nav class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-teal-100">
                    <a href="{{ route('client.dashboard') }}" class="hover:text-white">Dashboard</a>
                    <span class="px-2 text-teal-200">/</span>
                    <a href="{{ route('client.doctor.appointments.index') }}" class="hover:text-white">Appointments</a>
                    <span class="px-2 text-teal-200">/</span>
                    <span class="text-white">Details</span>
                </nav>
                <h2 class="text-3xl font-extrabold tracking-tight">{{ $appointment->patient_name }}</h2>
                <p class="mt-2 text-sm text-slate-100/90">Appointment scheduled for {{ $appointment->appointment_date->format('D, M d, Y') }} at {{ $timeDisplay }}</p>
            </div>

            <a href="{{ route('client.doctor.appointments.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/35 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
                Back to Appointments
            </a>
        </div>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-lg font-bold text-slate-900">Patient Information</h3>
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold capitalize {{ $statusClass }}">
                    {{ $appointment->status }}
                </span>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Patient Name</p>
                    <p class="mt-1 text-sm font-bold text-slate-900">{{ $appointment->patient_name }}</p>
                </article>

                <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Phone</p>
                    <a href="tel:{{ $appointment->patient_phone }}" class="mt-1 inline-block text-sm font-bold text-sky-700 hover:underline">
                        {{ $appointment->patient_phone }}
                    </a>
                </article>

                <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</p>
                    @if ($appointment->email)
                        <a href="mailto:{{ $appointment->email }}" class="mt-1 inline-block text-sm font-bold text-sky-700 hover:underline">
                            {{ $appointment->email }}
                        </a>
                    @else
                        <p class="mt-1 text-sm text-slate-500">Not provided</p>
                    @endif
                </article>

                <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Appointment Time</p>
                    <p class="mt-1 text-sm font-bold text-slate-900">{{ $appointment->appointment_date->format('D, M d, Y') }} at {{ $timeDisplay }}</p>
                </article>
            </div>

            @if ($appointment->notes)
                <article class="mt-5 rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Current Notes</p>
                    <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $appointment->notes }}</p>
                </article>
            @endif
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900">Update Appointment</h3>
            <p class="mt-1 text-sm text-slate-500">Change status or save notes for follow-up actions.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('client.doctor.appointments.update-status', $appointment) }}" method="POST" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="status" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                    <select id="status" name="status" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                        <option value="pending" {{ $appointment->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $appointment->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label for="notes" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Notes</label>
                    <textarea id="notes" name="notes" rows="5" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">{{ old('notes', $appointment->notes) }}</textarea>
                </div>

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Save Changes
                </button>
            </form>

            <form action="{{ route('client.doctor.appointments.destroy', $appointment) }}" method="POST" class="mt-4" onsubmit="return confirm('Are you sure you want to delete this appointment?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                    Delete Appointment
                </button>
            </form>
        </section>
    </div>
</div>
@endsection
@extends('client.layouts.app')

@section('content')
<div class="container mx-auto py-8">
        <div class="max-w-2xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <nav class="text-sm text-slate-500 mb-2">
                    <a href="{{ route('client.dashboard') }}" class="hover:underline">Dashboard</a>
                    <span class="px-2">/</span>
                    <a href="{{ route('client.doctor.appointments.index') }}" class="hover:underline">Appointments</a>
                </nav>
                <h1 class="text-3xl font-bold">Appointment Details</h1>
            </div>

            <a href="{{ route('client.doctor.appointments.index') }}" class="inline-flex items-center gap-2 bg-white border rounded px-3 py-2 text-sm hover:shadow-sm">
                ← Back
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <div class="flex items-start gap-6">
                <div class="flex-1">
                    <h2 class="text-2xl font-semibold mb-2">{{ $appointment->patient_name }}</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-slate-600">
                        <div>
                            <p class="text-xs text-slate-500">Phone</p>
                            <p class="font-medium"><a href="tel:{{ $appointment->patient_phone }}" class="text-sky-600 hover:underline">{{ $appointment->patient_phone }}</a></p>
                        </div>

                        @if ($appointment->email)
                        <div>
                            <p class="text-xs text-slate-500">Email</p>
                            <p class="font-medium"><a href="mailto:{{ $appointment->email }}" class="text-sky-600 hover:underline">{{ $appointment->email }}</a></p>
                        </div>
                        @endif

                        <div>
                            <p class="text-xs text-slate-500">Date</p>
                            <p class="font-medium">{{ $appointment->appointment_date->format('l, M d, Y') }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Time</p>
                            <p class="font-medium">{{ $appointment->appointment_time }}</p>
                        </div>
                    </div>
                </div>

                <div class="shrink-0 text-right">
                    <p class="text-xs text-slate-500">Status</p>
                    <div class="mt-2">
                        @switch($appointment->status)
                            @case('pending')
                                <span class="inline-flex items-center gap-2 bg-yellow-100 text-yellow-900 px-3 py-1 rounded-full text-sm font-semibold">Pending</span>
                                @break
                            @case('confirmed')
                                <span class="inline-flex items-center gap-2 bg-blue-50 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">Confirmed</span>
                                @break
                            @case('completed')
                                <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-800 px-3 py-1 rounded-full text-sm font-semibold">Completed</span>
                                @break
                            @case('cancelled')
                                <span class="inline-flex items-center gap-2 bg-red-50 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">Cancelled</span>
                                @break
                        @endswitch
                    </div>
                </div>
            </div>

            @if ($appointment->notes)
                <div class="border-t pt-4">
                    <h3 class="font-semibold mb-2">Notes</h3>
                    <p class="text-gray-700">{{ $appointment->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Update Status Form -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold mb-4">Update Appointment</h3>
            
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('client.doctor.appointments.update-status', $appointment) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="pending" {{ $appointment->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $appointment->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $appointment->notes }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-slate-900 text-white px-6 py-2 rounded hover:opacity-95 transition">
                        Update Appointment
                    </button>
                    
                    <form action="{{ route('client.doctor.appointments.destroy', $appointment) }}" method="POST" class="inline"
                        onsubmit="return confirm('Are you sure you want to delete this appointment?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:opacity-95 transition">
                            Delete
                        </button>
                    </form>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
