@extends('client.layouts.app')

@section('content')
<div class="mx-auto w-full max-w-7xl px-1 pb-8">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Services & Treatments</h2>
                <p class="text-sm text-slate-500">Manage services visible on your doctor website.</p>
            </div>
            <a href="{{ route('client.doctor.services.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">+ Add Service</a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        @if ($services->isEmpty())
            <p class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-10 text-center text-sm text-slate-500">No services added yet. Create your first service to get started.</p>
        @else
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($services as $service)
                    <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">{{ $service->title }}</h3>
                                @if ($service->description)
                                    <p class="mt-1 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($service->description, 120) }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-slate-500">{{ $service->duration ? $service->duration . ' mins' : '-' }}</p>
                                <p class="text-sm font-bold text-slate-900">{{ $service->getFormattedPrice() }}</p>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-end gap-2">
                            <a href="{{ route('client.doctor.services.edit', $service) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit</a>
                            <form action="{{ route('client.doctor.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this service?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Delete</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
