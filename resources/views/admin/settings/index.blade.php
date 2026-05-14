@extends('layouts.admin')

@section('content')
<h4 class="mb-4">Settings</h4>

{{-- Logo --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <label class="form-label fw-semibold">Logo</label>
        @if(!empty($settings['logo']))
            <div class="mb-2">
                <img src="{{ asset('storage/' . $settings['logo']) }}" height="50">
            </div>
        @endif
        <form method="POST" action="{{ route('admin.settings.logo') }}" enctype="multipart/form-data">
            @csrf
            <div class="input-group">
                <input type="file" name="logo" class="form-control" accept="image/*">
                <button type="submit" class="btn btn-primary">Upload</button>
            </div>
            @if(session('success_logo'))
                <div class="text-success mt-1" style="font-size:13px;">{{ session('success_logo') }}</div>
            @endif
        </form>
    </div>
</div>

{{-- Contact Info --}}
<h6 class="text-muted mt-4 mb-2">Contact Information</h6>

@foreach([
    'email'   => 'Email',
    'contact' => 'Contact Number',
    'ivr1'    => 'IVR 1',
    'ivr2'    => 'IVR 2',
] as $key => $label)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.save') }}">
            @csrf
            <input type="hidden" name="key" value="{{ $key }}">
            <label class="form-label fw-semibold">{{ $label }}</label>
            <div class="input-group">
                <input type="text" name="value" class="form-control"
                       value="{{ $settings[$key] ?? '' }}"
                       placeholder="Enter {{ $label }}">
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            @if(session('success_' . $key))
                <div class="text-success mt-1" style="font-size:13px;">{{ session('success_' . $key) }}</div>
            @endif
        </form>
    </div>
</div>
@endforeach

{{-- Address --}}
<h6 class="text-muted mt-4 mb-2">Address</h6>

@foreach([
    'office_address_1' => 'Office Address 1',
    'office_address_2' => 'Office Address 2',
    'home_address'     => 'Home Address',
    'google_map'       => 'Google Map Link',
] as $key => $label)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.save') }}">
            @csrf
            <input type="hidden" name="key" value="{{ $key }}">
            <label class="form-label fw-semibold">{{ $label }}</label>
            <div class="input-group">
                <input type="text" name="value" class="form-control"
                       value="{{ $settings[$key] ?? '' }}"
                       placeholder="Enter {{ $label }}">
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            @if(session('success_' . $key))
                <div class="text-success mt-1" style="font-size:13px;">{{ session('success_' . $key) }}</div>
            @endif
        </form>
    </div>
</div>
@endforeach

{{-- Social Media --}}
<h6 class="text-muted mt-4 mb-2">Social Media</h6>

@foreach([
    'facebook'  => 'Facebook URL',
    'twitter'   => 'Twitter URL',
    'instagram' => 'Instagram URL',
    'linkedin'  => 'LinkedIn URL',
    'youtube'   => 'YouTube URL',
] as $key => $label)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.save') }}">
            @csrf
            <input type="hidden" name="key" value="{{ $key }}">
            <label class="form-label fw-semibold">{{ $label }}</label>
            <div class="input-group">
                <input type="text" name="value" class="form-control"
                       value="{{ $settings[$key] ?? '' }}"
                       placeholder="Enter {{ $label }}">
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            @if(session('success_' . $key))
                <div class="text-success mt-1" style="font-size:13px;">{{ session('success_' . $key) }}</div>
            @endif
        </form>
    </div>
</div>
@endforeach

{{-- Other --}}
<h6 class="text-muted mt-4 mb-2">Other</h6>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.save') }}">
            @csrf
            <input type="hidden" name="key" value="copyright">
            <label class="form-label fw-semibold">Copyright Text</label>
            <div class="input-group">
                <input type="text" name="value" class="form-control"
                       value="{{ $settings['copyright'] ?? '' }}"
                       placeholder="e.g. © 2025 Globus Infocom. All rights reserved.">
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            @if(session('success_copyright'))
                <div class="text-success mt-1" style="font-size:13px;">{{ session('success_copyright') }}</div>
            @endif
        </form>
    </div>
</div>

@endsection