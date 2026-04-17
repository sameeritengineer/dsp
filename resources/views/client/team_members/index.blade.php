@extends('client.layouts.app')

@section('title', 'Team Members')

@section('content')
    <div class="mx-auto w-full max-w-7xl px-1 pb-8">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Your Team Members</h2>
                    <p class="text-sm text-slate-500">Manage profiles shown in your team section.</p>
                </div>
                <a href="{{ route('client.team_members.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">+ Add Member</a>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
            @endif

            @if($items->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Role</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Bio</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Active</th>
                                <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($items as $item)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $item->name }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-600">{{ $item->role }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($item->bio, 120) }}</td>
                                    <td class="px-4 py-3">
                                        @if($item->active)
                                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">Yes</span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">No</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('client.team_members.edit', $item) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit</a>
                                        <form action="{{ route('client.team_members.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $items->links() }}</div>
            @else
                <p class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-10 text-center text-sm text-slate-500">No team members yet. <a href="{{ route('client.team_members.create') }}" class="font-semibold text-sky-700 hover:underline">Create your first member</a></p>
            @endif
        </section>
    </div>
@endsection
