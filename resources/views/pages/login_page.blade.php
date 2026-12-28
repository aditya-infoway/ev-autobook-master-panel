@extends('layouts.app')
@section('title', 'Login Page')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}?v={{ filemtime(public_path('assets/css/login.css')) }}">
@endpush
@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="main-wrapper purchase-entry">
        <div class="section-title">Login Page</div>
        <p class="mb-3">Changes apply to Masterbook and Superadmin on the next page load. OTP settings apply to Masterbook only.</p>
        @if(session('saved'))
            <div class="alert alert-success">{{ session('saved') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach
                Please reselect any files before saving.
            </div>
        @endif
        <form method="POST" action="{{ route('login.page.save') }}" enctype="multipart/form-data">
            @csrf
            @php
                $sizes = [
                    'background'=>'1200 × 1200', 'logo'=>'800 × 200', 'company'=>'1200 × 1200',
                    'car'=>'840 × 280', 'gif'=>'750 × 240', 'otp'=>'1200 × 1200',
                    'role_banner'=>'1500 × 500',
                ];
                $groups = [
                    'Login artwork' => ['background'=>'Right panel (square image)', 'logo'=>'Logo'],
                    'Company selection · Superadmin' => [
                        'company'=>'Company & financial year background (square image)',
                        'company_title'=>'Financial year heading',
                        'company_note'=>'Financial year description',
                    ],
                    'Role selection · Superadmin' => [
                        'role_banner'=>'Banner graphic (3:1 transparent PNG recommended)',
                        'role_admin'=>'Admin','role_sales'=>'Sales','role_service'=>'Service',
                        'role_spare'=>'Spare','role_account'=>'Account',
                    ],
                    'Animation above logo' => ['animation'=>'Animation style','start_year'=>'From year','end_year'=>'To year','car'=>'Car image (transparent PNG recommended)','gif'=>'Custom GIF'],
                    'Support links' => ['heading'=>'Support heading','call_label'=>'Call label','phone'=>'Phone with country code','email_label'=>'Email label','email'=>'Support email','chat_label'=>'WhatsApp label','whatsapp'=>'WhatsApp with country code'],
                    'Footer' => ['brand'=>'Product name','credit'=>'Company credit','website'=>'Website URL (optional)','copyright'=>'Copyright line'],
                    'OTP verification' => ['otp'=>'OTP background (square image)','otp_title'=>'Heading','otp_note'=>'Instructions'],
                ];
            @endphp
            @foreach($groups as $title => $fields)
                <section class="card shadow-sm mb-3">
                    <div class="card-header"><h5 class="mb-0 text-white fw-semibold">{{ $title }}</h5></div>
                    <div class="card-body row g-3 pt-2 mx-0">
                        @foreach($fields as $key => $label)
                            @php
                                $file = str_starts_with($key, 'role_') || in_array($key, ['logo','background','otp','gif','car','company']);
                                $wide = in_array($key, ['heading','copyright','otp_note','company_title','company_note']);
                            @endphp
                            <div class="{{ $wide ? 'col-12' : (($file && !str_starts_with($key, 'role_')) || $title === 'Support links' ? 'col-md-6' : 'col-md-6 col-xl-4') }}">
                                <label for="lp-{{ $key }}" class="form-label">{{ $label }}</label>
                                @if($file)
                                    <div class="border rounded bg-light mb-2 p-2 text-center">
                                        <img id="preview-{{ $key }}" class="login-art-preview"
                                            @if($key !== 'gif' || isset($page['images']['gif'])) src="{{ \App\LoginPage::url($page,$key) }}" @else hidden @endif alt="{{ $label }}">
                                        @if($key === 'gif' && !isset($page['images']['gif']))<div class="py-5">No GIF uploaded</div>@endif
                                    </div>
                                    <input class="form-control form-control-solid" type="file" id="lp-{{ $key }}" name="{{ $key }}"
                                        accept="{{ $key === 'gif' ? 'image/gif' : 'image/jpeg,image/png,image/webp,image/gif' }}">
                                    <small class="text-muted d-block mt-1">Recommended {{ $sizes[$key] ?? '960 × 830' }} px · Max 5 MB</small>
                                    @if(isset($page['images'][$key]))
                                        <label class="ms-2"><input type="checkbox" name="reset_{{ $key }}" value="1"> Remove custom image</label>
                                    @endif
                                @elseif($key === 'company_title')
                                    <input class="form-control form-control-solid" id="lp-company_title" name="company_title"
                                        maxlength="50" required value="{{ old($key,$page[$key]) }}">
                                @elseif($key === 'company_note')
                                    <textarea class="form-control form-control-solid" id="lp-company_note" name="company_note"
                                        rows="2" maxlength="120" required>{{ old($key,$page[$key]) }}</textarea>
                                @elseif($key === 'animation')
                                    <select class="form-control form-control-solid" name="animation" id="lp-animation">
                                        @foreach(['car'=>'Year and moving car','gif'=>'Custom GIF','off'=>'Off'] as $value => $name)
                                            <option value="{{ $value }}" @selected(old('animation',$page['animation']) === $value)>{{ $name }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input class="form-control form-control-solid" id="lp-{{ $key }}" name="{{ $key }}"
                                        type="{{ ['email'=>'email','website'=>'url','phone'=>'tel','whatsapp'=>'tel'][$key] ?? 'text' }}"
                                        value="{{ old($key,$page[$key]) }}" @required($key !== 'website')>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
            <div class="d-flex flex-wrap gap-2 justify-content-end pb-4">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary px-4" type="submit">Save Changes</button>
            </div>
        </form>
    </div>
</div>
<script>
document.querySelectorAll('input[type=file][id^="lp-"]').forEach(input => {
    const image = document.getElementById('preview-' + input.name);
    const original = image.getAttribute('src');
    input.addEventListener('change', () => {
        if (image.src.startsWith('blob:')) URL.revokeObjectURL(image.src);
        const file = input.files[0];
        image.hidden = !file && !original;
        if (!image.hidden) image.src = file ? URL.createObjectURL(file) : original;
        if (image.nextElementSibling) image.nextElementSibling.hidden = !image.hidden;
    });
});
</script>
@endsection
