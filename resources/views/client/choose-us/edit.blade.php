@extends('client.layouts.app')

@section('title', 'Choose Us')

@section('content')
    <form action="{{ route('client.choose_us.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="display:grid;grid-template-columns:1fr;gap:12px;margin-bottom:12px;">
            <div class="card">
                <h3>Section Heading & Description</h3>
                <div class="form-group">
                    <label>Heading</label>
                    <input type="text" name="choose_us_heading" value="{{ old('choose_us_heading', optional($client->clientSetting)->choose_us_heading) }}" placeholder="e.g., Why Choose Us">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="choose_us_description" rows="3" placeholder="Short intro text">{{ old('choose_us_description', optional($client->clientSetting)->choose_us_description) }}</textarea>
                </div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:12px;">
            @php $chooseUs = optional($client->clientSetting)->choose_us_items ?? []; @endphp
            @for($i = 0; $i < 6; $i++)
                @php $item = $chooseUs[$i] ?? null; @endphp
                <div class="card">
                    <h3>Reason {{ $i + 1 }}</h3>
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="choose_us_items[{{ $i }}][title]" value="{{ old('choose_us_items.' . $i . '.title', $item['title'] ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="choose_us_items[{{ $i }}][description]" rows="3">{{ old('choose_us_items.' . $i . '.description', $item['description'] ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Image (optional)</label>
                        <input type="file" name="choose_us_image_{{ $i }}" accept="image/*">
                        @if(!empty($item['image']))
                            <div style="margin-top:8px;display:flex;gap:8px;align-items:center;">
                                <img src="{{ asset('storage/' . $item['image']) }}" style="max-width:120px;border-radius:6px;border:1px solid #e6eef8;">
                                <label style="display:flex;align-items:center;gap:8px;"><input type="checkbox" name="remove_choose_us_image_{{ $i }}" value="1"> Remove</label>
                            </div>
                        @endif
                    </div>
                </div>
            @endfor
        </div>

        <div style="margin-top:18px; text-align:center;">
            <button type="submit" class="button">Save Choose Us Items</button>
        </div>
    </form>
@endsection
