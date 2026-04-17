@extends('client.layouts.app')

@section('content')
<div class="mx-auto w-full max-w-7xl px-1 pb-8">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-slate-900">Clinic Timings</h2>
            <p class="text-sm text-slate-500">Set opening hours for each day of the week.</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($days as $day)
                @php $timing = $timings[$day]; @endphp
                <article class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <form action="{{ route('client.doctor.timings.update', $day) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-bold text-slate-900">{{ $day }}</h3>
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-600">
                                <input type="checkbox" name="is_open" value="1" {{ old('is_open', $timing->is_open ?? true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300">
                                <span>Open</span>
                            </label>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Opening Time</label>
                                <input type="time" name="open_time" value="{{ old('open_time', $timing->open_time ? \Carbon\Carbon::createFromFormat('H:i:s', $timing->open_time)->format('H:i') : '09:00') }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Closing Time</label>
                                <input type="time" name="close_time" value="{{ old('close_time', $timing->close_time ? \Carbon\Carbon::createFromFormat('H:i:s', $timing->close_time)->format('H:i') : '18:00') }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">Save</button>
                        </div>
                    </form>
                </article>
            @endforeach
        </div>

        <div class="mt-5">
            <a href="{{ route('client.dashboard') }}" class="text-sm font-semibold text-slate-700 hover:underline">← Back to Dashboard</a>
        </div>
    </section>
</div>
@endsection
