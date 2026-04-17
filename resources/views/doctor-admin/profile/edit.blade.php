@extends('client.layouts.app')

@section('content')
<div style="max-width:1100px;margin:0 auto;padding:28px 20px;">
    <div style="display:flex;gap:24px;align-items:flex-start;">
        <div style="flex:1;">
            <h1 style="font-size:28px;font-weight:700;margin-bottom:12px;color:#0f172a;">Doctor Profile</h1>
            <p style="color:#475569;margin-bottom:18px;">Update your professional and clinic information. These details are shown on your public clinic website.</p>
        </div>
    </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
                <strong>Please fix the following errors:</strong>
                <ul class="mt-2 ml-4 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('client.doctor.profile.update') }}" method="POST" enctype="multipart/form-data" style="background:#fff;padding:20px;border-radius:12px;box-shadow:0 8px 30px rgba(2,6,23,0.06);">
            @csrf
            @method('PUT')

            <!-- Profile Image -->
            <div style="display:flex;gap:18px;align-items:center;margin-bottom:18px;">
                <div style="width:120px;height:120px;border-radius:12px;overflow:hidden;background:#f3f4f6;display:flex;align-items:center;justify-content:center;border:1px solid #e6eef8;">
                    @if ($profile->profile_image)
                        <img id="profilePreview" src="{{ asset('storage/' . $profile->profile_image) }}" alt="Profile" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <img id="profilePreview" src="/images/avatar-placeholder.png" alt="Profile" style="width:100%;height:100%;object-fit:cover;">
                    @endif
                </div>
                <div style="flex:1;">
                    <label style="display:block;font-weight:600;margin-bottom:8px;color:#111;">Profile Picture</label>
                    <input type="file" name="profile_image" id="profile_image" accept="image/*" style="display:block;padding:10px;border-radius:8px;border:1px solid #e6eef8;background:white;" />
                    <div style="color:#64748b;font-size:13px;margin-top:6px;">Max 2MB. JPG, PNG, GIF</div>
                    @if ($profile->profile_image)
                        <div style="margin-top:8px; display:flex; gap:12px; align-items:center;">
                            <label style="display:flex;align-items:center;gap:8px"><input type="checkbox" name="remove_profile_image" value="1"> Remove profile image</label>
                        </div>
                    @endif
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;">
                <div>
                    <label style="display:block;font-weight:600;margin-bottom:8px;color:#111;">Doctor Name *</label>
                    <input type="text" name="doctor_name" required value="{{ old('doctor_name', $profile->doctor_name) }}" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef8;" />
                </div>

                <div>
                    <label style="display:block;font-weight:600;margin-bottom:8px;color:#111;">Specialization *</label>
                    <input type="text" name="specialization" required placeholder="e.g., Cardiologist" value="{{ old('specialization', $profile->specialization) }}" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef8;" />
                </div>

                <div>
                    <label style="display:block;font-weight:600;margin-bottom:8px;color:#111;">Qualification *</label>
                    <input type="text" name="qualification" required placeholder="e.g., MD" value="{{ old('qualification', $profile->qualification) }}" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef8;" />
                </div>

                <div>
                    <label style="display:block;font-weight:600;margin-bottom:8px;color:#111;">Years of Experience *</label>
                    <input type="number" name="experience" required min="0" value="{{ old('experience', $profile->experience) }}" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef8;" />
                </div>

                <div style="grid-column:1 / -1;">
                    <label style="display:block;font-weight:600;margin-bottom:8px;color:#111;">Short Bio</label>
                    <textarea name="bio" rows="3" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef8;">{{ old('bio', $profile->bio) }}</textarea>
                </div>
            </div>


            <!-- Clinic Details -->
            <div style="margin-top:22px;border-top:1px solid #eef2f7;padding-top:18px;">
                <h3 style="font-size:16px;font-weight:700;margin-bottom:12px;color:#0f172a;">Clinic Information</h3>

                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;">
                    <div>
                        <label style="display:block;font-weight:600;margin-bottom:8px;color:#111;">Clinic Name *</label>
                        <input type="text" name="clinic_name" required value="{{ old('clinic_name', $profile->clinic_name) }}" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef8;" />
                    </div>

                    <div style="grid-column:1 / -1;background:#f8fafc;border:1px solid #e2e8f0;padding:12px;border-radius:10px;">
                        <div style="font-weight:600;color:#0f172a;margin-bottom:4px;">Contact & Website Fields</div>
                        <p style="margin:0;color:#475569;font-size:14px;">Phone, address, clinic email, tagline, hero text, and colors are managed from Client Settings. Theme is managed from Main Admin panel.</p>
                        <a href="{{ route('client.settings.edit') }}" style="display:inline-block;margin-top:10px;padding:8px 12px;border-radius:8px;background:#0f172a;color:#fff;text-decoration:none;font-size:13px;">Open Client Settings</a>
                    </div>

                    <div style="grid-column:1 / -1;">
                        <label style="display:block;font-weight:600;margin-bottom:8px;color:#111;">Detailed About</label>
                        <textarea name="about" rows="5" style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef8;">{{ old('about', $profile->about) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:18px;">
                <a href="{{ route('client.dashboard') }}" style="padding:10px 16px;border-radius:10px;background:#eef2f7;color:#334155;text-decoration:none;">Cancel</a>
                <button type="submit" style="padding:10px 16px;border-radius:10px;background:linear-gradient(90deg,#667eea,#764ba2);color:#fff;border:none;box-shadow:0 8px 24px rgba(102,126,234,0.18);">Save Changes</button>
            </div>
        </form>
    </div>
    </div>
</div>

<script>
    // Preview selected profile image
    document.getElementById('profile_image')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(ev) {
            const img = document.getElementById('profilePreview');
            if (img) img.src = ev.target.result;
        }
        reader.readAsDataURL(file);
    });
</script>

@endsection
