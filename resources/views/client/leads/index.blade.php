@extends('client.layouts.app')

@section('title', 'Leads')

@section('content')
    <div class="mx-auto w-full max-w-7xl px-1 pb-8">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Leads from Chatbot</h2>
                    <p class="text-sm text-slate-500">All captured inquiries from your website chat.</p>
                </div>
                <span class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">{{ $leads->total() }} total</span>
            </div>

            @if($leads->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Phone</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Message</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Received</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($leads as $lead)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $lead->name ?? 'Not provided' }}</td>
                                    <td class="px-4 py-3"><span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">{{ $lead->phone }}</span></td>
                                    <td class="px-4 py-3 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($lead->message, 120) }}</td>
                                    <td class="px-4 py-3 text-xs text-slate-500">{{ $lead->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $leads->links() }}</div>
            @else
                <p class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-10 text-center text-sm text-slate-500">No leads yet. Share your chatbot link to start capturing leads.</p>
            @endif
        </section>
    </div>
@endsection
