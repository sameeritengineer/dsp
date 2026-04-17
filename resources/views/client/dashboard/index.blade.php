@extends('client.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mx-auto w-full max-w-7xl px-1 pb-8">
        <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-teal-800 px-6 py-7 text-white shadow-2xl">
            <div class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-white/10 blur-2xl"></div>
            <div class="absolute -bottom-12 left-1/3 h-32 w-32 rounded-full bg-teal-300/20 blur-2xl"></div>
            <div class="relative z-10">
                <p class="text-xs uppercase tracking-[0.22em] text-teal-100">Client Admin</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight">Welcome, {{ $client->business_name ?? $client->name }}</h2>
                <p class="mt-2 text-sm text-slate-100/90">Manage your website content, leads, and chatbot assets from one premium dashboard.</p>
            </div>
        </section>

        <section class="mt-6 grid gap-4 md:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total FAQs</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['faqs_count'] }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Leads</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['leads_count'] }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Website URL</p>
                <a href="{{ url('site/' . $client->api_key) }}" target="_blank" class="mt-2 block break-all text-sm font-semibold text-sky-700 hover:underline">{{ url('site/' . $client->api_key) }}</a>
            </article>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900">Recent Leads</h3>
                <a href="{{ route('client.leads.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">View All</a>
            </div>

            @if($stats['recent_leads']->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Phone</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Message</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($stats['recent_leads'] as $lead)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $lead->name ?? 'Unknown' }}</td>
                                    <td class="px-4 py-3"><span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">{{ $lead->phone }}</span></td>
                                    <td class="px-4 py-3 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($lead->message, 90) }}</td>
                                    <td class="px-4 py-3 text-xs text-slate-500">{{ $lead->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">No leads yet. Your chatbot will capture leads here.</p>
            @endif
        </section>

        <section class="mt-6 grid gap-4 md:grid-cols-3">
            <a href="{{ route('client.faqs.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">+ Add FAQ</a>
            <a href="{{ route('client.settings.edit') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Edit Profile</a>
            <a href="{{ url('site/' . $client->api_key) }}" target="_blank" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View Website</a>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900">API Key</h3>
            <p class="mt-1 text-sm text-slate-500">Use this key to integrate your chatbot widget.</p>
            <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-mono text-xs text-slate-700 break-all">{{ $client->api_key }}</div>
        </section>
    </div>
@endsection
