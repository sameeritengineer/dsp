@extends('client.layouts.app')

@section('title', 'Appointments')

@section('content')
@php
    $statusStyles = [
        'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
        'confirmed' => 'bg-sky-100 text-sky-800 border-sky-200',
        'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
    ];
@endphp

<div class="mx-auto w-full max-w-7xl px-1 pb-8">
    @if (session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-teal-800 px-6 py-7 text-white shadow-2xl">
        <div class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute -bottom-12 left-1/3 h-32 w-32 rounded-full bg-teal-300/20 blur-2xl"></div>

        <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.22em] text-teal-100">Doctor Admin</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight">Appointments Desk</h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-100/90">
                    Manage your daily booking flow with quick status updates, contact shortcuts, and clean date-range filtering.
                </p>
            </div>

            <div class="grid gap-3 sm:grid-cols-3">
                <article class="rounded-xl border border-white/20 bg-white/10 px-4 py-3 backdrop-blur-sm">
                    <p class="text-xs uppercase tracking-[0.14em] text-teal-100">Total</p>
                    <p class="mt-1 text-2xl font-bold">{{ number_format($appointments->total()) }}</p>
                </article>
                <article class="rounded-xl border border-white/20 bg-white/10 px-4 py-3 backdrop-blur-sm">
                    <p class="text-xs uppercase tracking-[0.14em] text-teal-100">Page</p>
                    <p class="mt-1 text-2xl font-bold">{{ $appointments->currentPage() }}</p>
                </article>
                <article class="rounded-xl border border-white/20 bg-white/10 px-4 py-3 backdrop-blur-sm">
                    <p class="text-xs uppercase tracking-[0.14em] text-teal-100">Showing</p>
                    <p class="mt-1 text-2xl font-bold">{{ $appointments->count() }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-5">
        <form method="GET" action="{{ route('client.doctor.appointments.index') }}" class="grid gap-3 lg:grid-cols-[1fr_1fr_220px_auto]">
            <div>
                <label for="from_date" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">From Date</label>
                <input id="from_date" type="date" name="from_date" value="{{ request('from_date') }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            </div>

            <div>
                <label for="to_date" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">To Date</label>
                <input id="to_date" type="date" name="to_date" value="{{ request('to_date') }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            </div>

            <div>
                <label for="status" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                <select id="status" name="status" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-slate-900 px-4 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Apply
                </button>
                <a href="{{ route('client.doctor.appointments.index') }}" class="inline-flex h-[42px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if ($appointments->isEmpty())
            <div class="px-6 py-14 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">No appointments found</h3>
                <p class="mt-1 text-sm text-slate-500">Try widening your date range or clearing the filters.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Patient</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Contact</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Schedule</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wide text-slate-500">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($appointments as $appointment)
                            @php
                                $statusClass = $statusStyles[$appointment->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                                $initials = strtoupper(substr($appointment->patient_name, 0, 1));
                                $timeDisplay = \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A');
                            @endphp
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-sm font-bold text-white">{{ $initials }}</span>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">{{ $appointment->patient_name }}</p>
                                            @if($appointment->email)
                                                <p class="text-xs text-slate-500">{{ $appointment->email }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="tel:{{ $appointment->patient_phone }}" class="text-sm font-semibold text-sky-700 hover:text-sky-900 hover:underline">
                                        {{ $appointment->patient_phone }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-slate-900">{{ $appointment->appointment_date->format('D, M d, Y') }}</p>
                                    <p class="text-xs text-slate-500">{{ $timeDisplay }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold capitalize {{ $statusClass }}">
                                        {{ $appointment->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('client.doctor.appointments.show', $appointment) }}" class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-slate-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($appointments->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $appointments->links() }}
                </div>
            @endif
        @endif
    </section>
</div>
@endsection
@extends('client.layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Appointments</h1>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm text-slate-500">Manage and review bookings</p>
        </div>

        <form method="GET" action="{{ route('client.doctor.appointments.index') }}" class="flex items-center gap-3">
            <div class="flex items-center gap-2 bg-white border border-slate-100 rounded-lg px-3 py-2 shadow-sm">
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="text-sm outline-none">
                <span class="text-sm text-slate-400 px-2">to</span>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="text-sm outline-none">
            </div>

            <select name="status" class="rounded-lg border border-slate-200 px-3 py-2 text-sm bg-white">
                <option value="">All status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : ''}}>Pending</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : ''}}>Confirmed</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : ''}}>Completed</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : ''}}>Cancelled</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded text-sm shadow">Filter</button>
                <a href="{{ route('client.doctor.appointments.index') }}" class="border border-slate-200 px-3 py-2 rounded text-sm bg-white">Clear</a>
            </div>
        </form>
    </div>

    @if ($appointments->isEmpty())
        <div class="bg-gray-50 border border-gray-200 rounded p-8 text-center">
            <p class="text-gray-600">No appointments found.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <div class="bg-white rounded-lg shadow-sm border">
                <table class="w-full table-auto">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Patient Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Phone</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Date & Time</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                    @foreach ($appointments as $appointment)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-medium">{{ $appointment->patient_name }}</td>
                            <td class="px-6 py-4">
                                <a href="tel:{{ $appointment->patient_phone }}" class="text-sky-600 hover:underline">
                                    {{ $appointment->patient_phone }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                <div class="font-medium">{{ $appointment->appointment_date->format('M d, Y') }}</div>
                                <div class="text-xs text-slate-400">{{ $appointment->appointment_time }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @switch($appointment->status)
                                    @case('pending')
                                        <span class="inline-flex items-center gap-2 bg-yellow-100 text-yellow-900 px-3 py-1 rounded-full text-xs font-semibold">Pending</span>
                                        @break
                                    @case('confirmed')
                                        <span class="inline-flex items-center gap-2 bg-blue-50 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">Confirmed</span>
                                        @break
                                    @case('completed')
                                        <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-800 px-3 py-1 rounded-full text-xs font-semibold">Completed</span>
                                        @break
                                    @case('cancelled')
                                        <span class="inline-flex items-center gap-2 bg-red-50 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">Cancelled</span>
                                        @break
                                @endswitch
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('client.doctor.appointments.show', $appointment) }}" class="inline-flex items-center gap-2 bg-slate-900 text-white px-3 py-1 rounded shadow-sm hover:shadow-md transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($appointments->hasPages())
            <div class="mt-6">
                {{ $appointments->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
