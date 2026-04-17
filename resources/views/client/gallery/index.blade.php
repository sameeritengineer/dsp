@extends('client.layouts.app')

@section('title', 'Gallery')

@section('content')
<div class="mx-auto w-full max-w-7xl px-1 pb-8">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Clinic Visual Tour</h2>
                <p class="text-sm text-slate-500">Manage gallery images displayed on your public website.</p>
            </div>
            <a href="{{ route('client.gallery.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">Upload Image</a>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        @if($images->count() > 0)
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach($images as $img)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption }}" class="h-40 w-full object-cover">
                        <div class="p-3">
                            <p class="text-sm font-semibold text-slate-800">{{ $img->caption ?: 'Untitled image' }}</p>
                            <div class="mt-3 flex items-center gap-2">
                                <a href="{{ route('client.gallery.edit', $img) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit</a>
                                <form action="{{ route('client.gallery.destroy', $img) }}" method="POST" onsubmit="return confirm('Delete image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Delete</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-5">{{ $images->links() }}</div>
        @else
            <p class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-10 text-center text-sm text-slate-500">No gallery images yet. Upload your first image.</p>
        @endif
    </section>
</div>
@endsection
